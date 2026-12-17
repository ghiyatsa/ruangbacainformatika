<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\PostCommentResource;
use App\Http\Resources\PostListResource;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\Services\Post\PostQueryService;
use App\Support\PageMeta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Tiptap\Editor;
use Tiptap\Extensions\StarterKit;
use Tiptap\Nodes\Image;

class PostController extends Controller
{
    public function __construct(
        protected PostQueryService $postQueryService,
        protected PageMeta $pageMeta,
    ) {}

    public function index(Request $request): Response
    {
        $filters = $this->postQueryService->filtersFromRequest($request);

        return Inertia::render('posts/index', [
            'filters' => $filters,
            'activeFilterLabels' => $this->postQueryService->activeFilterLabels($filters),
            'categories' => Inertia::defer(fn () => $this->postQueryService->categories()),
            'tags' => Inertia::defer(fn () => $this->postQueryService->tags()),
            'posts' => Inertia::defer(function () use ($filters) {
                $posts = $this->postQueryService->paginatePosts($filters);
                $paginated = $posts->toArray();
                $paginated['data'] = PostListResource::collection($posts->getCollection())->resolve();

                return $paginated;
            }),
            'popularPosts' => Inertia::defer(fn () => PostListResource::collection($this->postQueryService->popularPosts())->resolve()),
        ])->withViewData([
            'meta' => $this->pageMeta->forPostIndex(),
        ]);
    }

    public function show(Request $request, Post $post): Response
    {
        abort_unless($post->status === Post::STATUS_APPROVED, 404);

        if (! $request->prefetch() && ! $request->hasHeader('X-Inertia-Partial-Component')) {
            $post->increment('view_count');
        }

        $post->loadMissing([
            'user:id,name,avatar_url',
            'reviewedBy:id,name',
            'categories:id,name,slug',
            'tags:id,name,slug',
        ])->loadCount('comments');

        $postResource = new PostResource($post);

        $commentsPage = request()->integer('comments_page', 1);

        return Inertia::render('posts/show', [
            'isPreview' => false,
            'post' => [
                'data' => array_merge(
                    $postResource->resolve(),
                    [
                        'commentsCount' => $post->comments_count,
                        'comments' => Inertia::defer(function () use ($post, $commentsPage) {
                            $commentsVersion = (int) Cache::get("post_comments_version_{$post->id}", 0);

                            return Cache::remember("post_comments_{$post->id}_v{$commentsVersion}_page_{$commentsPage}", now()->addMinutes(10), function () use ($post, $commentsPage) {
                                $commentsQuery = $post->comments()
                                    ->whereNull('parent_id')
                                    ->with(['user', 'replies.user', 'replies.replyToComment.user'])
                                    ->latest()
                                    ->paginate(10, ['*'], 'comments_page', $commentsPage);

                                $paginated = $commentsQuery->toArray();
                                $paginated['data'] = PostCommentResource::collection($commentsQuery->getCollection())->resolve();

                                return $paginated;
                            });
                        })->merge()->append('data'),
                    ]
                ),
            ],
            'relatedPosts' => Inertia::defer(fn () => PostListResource::collection($this->postQueryService->relatedPosts($post))->resolve()),
            'popularPosts' => Inertia::defer(fn () => PostListResource::collection($this->postQueryService->popularPosts())->resolve()),
            'categories' => Inertia::defer(fn () => $this->postQueryService->categories()),
            'tags' => Inertia::defer(fn () => $this->postQueryService->tags()),
        ])->withViewData([
            'meta' => $this->pageMeta->forPost($post),
        ]);
    }

    public function preview(Request $request, Post $post)
    {
        $previewData = Cache::get('post_preview_'.$post->preview_token);

        if ($previewData) {
            $post->title = is_array($previewData['title'] ?? null)
                ? json_encode($previewData['title'])
                : ($previewData['title'] ?? $post->title);

            if (isset($previewData['slug'])) {
                $post->slug = is_array($previewData['slug']) ? json_encode($previewData['slug']) : $previewData['slug'];
            }

            if (isset($previewData['summary'])) {
                $summary = $previewData['summary'];
                $post->summary = is_array($summary) ? json_encode($summary) : $summary;
            }

            if (isset($previewData['content'])) {
                $content = $previewData['content'];
                if (is_array($content)) {
                    if (isset($content['type']) && $content['type'] === 'doc') {
                        try {
                            $content = (new Editor([
                                'extensions' => [
                                    new StarterKit,
                                    new Image,
                                ],
                            ]))->setContent($content)->getHTML();
                        } catch (\Exception $e) {
                            $content = json_encode($content);
                        }
                    } else {
                        $resolved = $content['html'] ?? $content['content'] ?? null;
                        if ($resolved !== null && ! is_array($resolved)) {
                            $content = $resolved;
                        } else {
                            $content = json_encode($content);
                        }
                    }
                }

                // Scan content for livewire preview URLs or uploaded files, and copy them to previews folder if temporary
                if (is_string($content) && preg_match_all('/src="([^"]+)"/', $content, $matches)) {
                    foreach ($matches[1] as $rawImgUrl) {
                        $imgUrl = html_entity_decode($rawImgUrl);
                        // Extract filename from livewire preview route or raw query param
                        $filename = null;
                        if (str_contains($imgUrl, 'preview-file/')) {
                            $filename = basename(parse_url($imgUrl, PHP_URL_PATH));
                        } elseif (str_contains($imgUrl, 'livewire-file-preview')) {
                            // Sometimes it is query param
                            $parsed = parse_url($imgUrl);
                            parse_str($parsed['query'] ?? '', $query);
                            if (isset($query['file'])) {
                                $filename = basename($query['file']);
                            }
                        }

                        if ($filename) {
                            // Search in Livewire temporary directory
                            $tempDisk = Storage::disk('local');
                            $files = $tempDisk->allFiles('livewire-tmp');
                            foreach ($files as $file) {
                                if (str_contains($file, $filename)) {
                                    $previewPath = 'posts/previews/'.$filename;
                                    Storage::disk('public')->put(
                                        $previewPath,
                                        $tempDisk->get($file)
                                    );
                                    // Replace both raw encoded and decoded url
                                    $content = str_replace($rawImgUrl, Storage::disk('public')->url($previewPath), $content);
                                    $content = str_replace($imgUrl, Storage::disk('public')->url($previewPath), $content);
                                    break;
                                }
                            }
                        }
                    }
                }

                $post->content = (string) $content;
            }

            if (isset($previewData['cover_image'])) {
                $cover = $previewData['cover_image'];
                if (is_array($cover)) {
                    $resolved = Arr::first($cover) ?? $post->cover_image;
                    if (is_array($resolved)) {
                        $resolved = json_encode($resolved);
                    }
                    $cover = $resolved;
                }
                $post->cover_image = (string) $cover;
            }

            $post->allow_comments = (bool) ($previewData['allow_comments'] ?? $post->allow_comments);

            if (isset($previewData['categories'])) {
                $categories = PostCategory::whereIn('id', (array) $previewData['categories'])->get();
                $post->setRelation('categories', $categories);
            }

            if (isset($previewData['tags'])) {
                $tagValues = array_filter((array) $previewData['tags'], fn ($value): bool => filled($value));

                $tags = PostTag::query()
                    ->where(function (Builder $query) use ($tagValues): void {
                        $query->whereIn('id', array_filter($tagValues, fn ($value): bool => is_numeric($value)));

                        $names = array_filter($tagValues, fn ($value): bool => ! is_numeric($value));

                        if ($names !== []) {
                            $query->orWhereIn('name', $names);
                        }
                    })
                    ->get();

                $post->setRelation('tags', $tags);
            }
        }

        $post->loadMissing([
            'user:id,name,avatar_url',
            'reviewedBy:id,name',
            'categories:id,name,slug',
            'tags:id,name,slug',
        ])->loadCount('comments');

        $postResource = new PostResource($post);

        $commentsPage = request()->integer('comments_page', 1);

        return Inertia::render('posts/show', [
            'isPreview' => true,
            'post' => [
                'data' => array_merge(
                    $postResource->resolve(),
                    [
                        'commentsCount' => $post->comments_count,
                        'comments' => Inertia::defer(function () use ($post, $commentsPage) {
                            $commentsQuery = $post->comments()
                                ->whereNull('parent_id')
                                ->with(['user', 'replies.user', 'replies.replyToComment.user'])
                                ->latest()
                                ->paginate(10, ['*'], 'comments_page', $commentsPage);

                            $paginated = $commentsQuery->toArray();
                            $paginated['data'] = PostCommentResource::collection($commentsQuery->getCollection())->resolve();

                            return $paginated;
                        })->merge()->append('data'),
                    ]
                ),
            ],
            'relatedPosts' => PostListResource::collection($this->postQueryService->relatedPosts($post))->resolve(),
            'popularPosts' => PostListResource::collection($this->postQueryService->popularPosts())->resolve(),
            'categories' => $this->postQueryService->categories(),
            'tags' => $this->postQueryService->tags(),
        ])->withViewData([
            'meta' => $this->pageMeta->forPost($post),
        ]);
    }
}
