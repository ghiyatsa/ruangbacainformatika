# Changelog

## [1.33.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.32.1...v1.33.0) (2026-12-17)


### Features

* **ui:** halaman maintenance mode seragam dengan error page lain ([f291400](https://github.com/ghiyatsa/ruangbacainformatika/commit/f2914004b7f6f3101223a15c93a1b9e39202a7ac))
* **ui:** syntax highlight dan tombol salin pada blok kode artikel ([97c0228](https://github.com/ghiyatsa/ruangbacainformatika/commit/97c022854837d84237a9c49ffbc2d2571483dcc1))


### Bug Fixes

* **ui:** perbaiki render artikel, sanitasi, dan halaman maintenance ([#122](https://github.com/ghiyatsa/ruangbacainformatika/issues/122)) ([76c8142](https://github.com/ghiyatsa/ruangbacainformatika/commit/76c8142b9c2b798fe6b6d04e1aa9fc488360063c))
* **ui:** perbaiki render artikel, sanitasi, dan payload daftar ([61366ef](https://github.com/ghiyatsa/ruangbacainformatika/commit/61366efae38ec8a8e83536d8a440963a54818583))

## [1.32.1](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.32.0...v1.32.1) (2026-09-19)


### Bug Fixes

* **distribution:** jangan timpa pengajuan disetujui lintas tipe + indeks statistik kiosk ([#121](https://github.com/ghiyatsa/ruangbacainformatika/issues/121)) ([07a2775](https://github.com/ghiyatsa/ruangbacainformatika/commit/07a277558470693f70645844f157af62cb9d6ee7))
* **distribution:** write book donations in one transaction without N+1 ([#119](https://github.com/ghiyatsa/ruangbacainformatika/issues/119)) ([56aa2d7](https://github.com/ghiyatsa/ruangbacainformatika/commit/56aa2d715e792803e7151d85d4a57e86885cc3fa))

## [1.32.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.31.0...v1.32.0) (2026-09-19)


### Features

* **kiosk:** idempotensi transaksi pinjam/kembali ([af69e45](https://github.com/ghiyatsa/ruangbacainformatika/commit/af69e459b4aad321dfbc6732f40f9cca1e46d5de))
* **kiosk:** idempotensi transaksi pinjam/kembali ([1aae0ab](https://github.com/ghiyatsa/ruangbacainformatika/commit/1aae0abb7b4ed236cb04c157000b553bdddf32e8))

## [1.31.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.30.0...v1.31.0) (2026-09-19)


### Features

* **books:** section rekomendasi buku dari penulis/penerbit sama ([0bfa0f8](https://github.com/ghiyatsa/ruangbacainformatika/commit/0bfa0f82607ac43b6f4e529285f6b17e1f1f307c))

## [1.30.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.29.0...v1.30.0) (2026-09-18)


### Features

* **kiosk:** pakai mesin pencarian global pada pencarian buku kiosk ([68fae0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/68fae0d06b955d95fcdde904e2a2b1ed81330599))


### Bug Fixes

* **config:** hapus link public/storage yang tidak terpakai ([26f2f8c](https://github.com/ghiyatsa/ruangbacainformatika/commit/26f2f8c9479d6e11a3eda5c3246b23d08c048a75))
* **search:** perbaiki panggilan driver koneksi yang tidak ada di interface ([88ddf7d](https://github.com/ghiyatsa/ruangbacainformatika/commit/88ddf7d1f7eebd2668c96821d21891fc5df7ec69))


### Performance Improvements

* **kiosk:** hilangkan query Book per-iterasi saat meminjam ([210ddcc](https://github.com/ghiyatsa/ruangbacainformatika/commit/210ddcc1b42c6782be5f5986a0a4480827c517ce))
* **search:** bangun kamus koreksi secara bertahap ([6ef94f6](https://github.com/ghiyatsa/ruangbacainformatika/commit/6ef94f6e03969da438c1518ab62de66f31fbedb9))

## [1.29.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.28.0...v1.29.0) (2026-09-18)


### Features

* **kiosk:** buku tamu cepat lewat scan Member Key anggota ([#108](https://github.com/ghiyatsa/ruangbacainformatika/issues/108)) ([b5de209](https://github.com/ghiyatsa/ruangbacainformatika/commit/b5de2099ceea102bc6fc848a01d8b9ea0ba95fac))

## [1.28.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.27.0...v1.28.0) (2026-09-18)


### Features

* **admin:** kelola api key kiosk dari panel pengaturan ([#106](https://github.com/ghiyatsa/ruangbacainformatika/issues/106)) ([b1289d4](https://github.com/ghiyatsa/ruangbacainformatika/commit/b1289d42196cb40f0a22e7490aec138b6c110c3b))

## [1.27.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.26.0...v1.27.0) (2026-09-18)


### Features

* **admin:** tampilkan keberhasilan sinkronisasi pada widget similaritas ([#102](https://github.com/ghiyatsa/ruangbacainformatika/issues/102)) ([0e9609c](https://github.com/ghiyatsa/ruangbacainformatika/commit/0e9609c61d0c61aab00796f45aca11084bc35f6a))


### Bug Fixes

* **a11y:** cegah fokus masuk ke panel menu mobile yang tertutup ([#104](https://github.com/ghiyatsa/ruangbacainformatika/issues/104)) ([0ac33b0](https://github.com/ghiyatsa/ruangbacainformatika/commit/0ac33b0ade99bfedd06b0f21cf796b37cdc7a1a1))

## [1.26.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.25.2...v1.26.0) (2026-09-17)


### Features

* **catalog:** pertajam pencarian buku dengan stopwords dan istilah wajib ([#101](https://github.com/ghiyatsa/ruangbacainformatika/issues/101)) ([7154074](https://github.com/ghiyatsa/ruangbacainformatika/commit/71540740d1f80b5cc747281b4234a1e51634df21))
* **dashboard:** tambah dasbor anggota dan kurangi beban widget admin ([#99](https://github.com/ghiyatsa/ruangbacainformatika/issues/99)) ([72e8d54](https://github.com/ghiyatsa/ruangbacainformatika/commit/72e8d546aa633f5741ae3155fc6a17715d3f86c9))
* **profile:** hapus akun dengan anonimisasi dan jaga riwayat sirkulasi ([#98](https://github.com/ghiyatsa/ruangbacainformatika/issues/98)) ([d31256b](https://github.com/ghiyatsa/ruangbacainformatika/commit/d31256b4334b2918f023bcea448ca5c82b6305a4))


### Bug Fixes

* **ui:** sembunyikan tombol mode gelap di header pada layar mobile ([#97](https://github.com/ghiyatsa/ruangbacainformatika/issues/97)) ([76462ec](https://github.com/ghiyatsa/ruangbacainformatika/commit/76462ec17f64df999e76cf6174ef9cc5c7272918))

## [1.25.2](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.25.1...v1.25.2) (2026-09-16)


### Bug Fixes

* **admin:** izinkan pengingat untuk pinjaman telat berapa pun lamanya ([#95](https://github.com/ghiyatsa/ruangbacainformatika/issues/95)) ([4fee8ce](https://github.com/ghiyatsa/ruangbacainformatika/commit/4fee8ce3fd3a81e00051e75b6b6246c9a135a0be))

## [1.25.1](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.25.0...v1.25.1) (2026-09-16)


### Bug Fixes

* **admin:** jadwalkan pengingat pada zona Asia/Jakarta dan bersihkan aksi integrasi ([#91](https://github.com/ghiyatsa/ruangbacainformatika/issues/91)) ([c94f503](https://github.com/ghiyatsa/ruangbacainformatika/commit/c94f50327000fcaa015c69e692ba1e0a6b384fd9))
* **profile:** batasi verifikasi whatsapp pada akun email kampus ([#93](https://github.com/ghiyatsa/ruangbacainformatika/issues/93)) ([5a76bd3](https://github.com/ghiyatsa/ruangbacainformatika/commit/5a76bd36ed284f78133edcb33fced94276455142))

## [1.25.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.24.0...v1.25.0) (2026-09-16)


### Features

* **kiosk:** API key bersama untuk klien Flutter ([00c0c60](https://github.com/ghiyatsa/ruangbacainformatika/commit/00c0c6010f459ff9a1eb428d4772ad7a53352734))
* **kiosk:** kunci API bersama untuk klien Flutter ([304898a](https://github.com/ghiyatsa/ruangbacainformatika/commit/304898ad024fdc9598139427ff7c7b524ce9dba2))

## [1.24.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.23.4...v1.24.0) (2026-09-16)


### Features

* **kiosk:** API JSON untuk klien Flutter ([47364c1](https://github.com/ghiyatsa/ruangbacainformatika/commit/47364c11b21d683893011d69b5685c5fc259b826))
* **kiosk:** tambah API JSON untuk klien Flutter ([40859eb](https://github.com/ghiyatsa/ruangbacainformatika/commit/40859eb6fa0b38a99a0d36fb6ee3820272eb5b6a))


### Bug Fixes

* **admin:** perjelas label persetujuan akun pada resource pengguna ([cddfe3a](https://github.com/ghiyatsa/ruangbacainformatika/commit/cddfe3aff9d425dcf73092abf9cd4952ece00c0d))
* **admin:** perjelas label persetujuan akun pada resource pengguna ([819b09c](https://github.com/ghiyatsa/ruangbacainformatika/commit/819b09c3a02ffd131a653a1429ab1734ccf4f64e))
* **kiosk:** gunakan relasi items() yang benar pada Loan ([305adb9](https://github.com/ghiyatsa/ruangbacainformatika/commit/305adb938dcd496c27bc4a70063083969604cd5c))

## [1.23.4](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.23.3...v1.23.4) (2026-09-16)


### Bug Fixes

* **kiosk:** jangan bocorkan email penuh pada pencarian anggota ([bdc017f](https://github.com/ghiyatsa/ruangbacainformatika/commit/bdc017f41de9e41cebfd91655af5446821e118ed))
* **kiosk:** jangan bocorkan email penuh pada pencarian anggota ([d03672e](https://github.com/ghiyatsa/ruangbacainformatika/commit/d03672e7643c17c86108328e236a16355f1b9afb))

## [1.23.3](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.23.2...v1.23.3) (2026-09-16)


### Bug Fixes

* **scheduler:** bersihkan jadwal rusak, perbaiki seeder & cache produksi ([8d18cb9](https://github.com/ghiyatsa/ruangbacainformatika/commit/8d18cb9d29b2bc8d94f73ccba87229a0be36d3a1))
* **scheduler:** hapus jadwal kiosk sync yang rusak & pisahkan seeder penting ([3f10ddf](https://github.com/ghiyatsa/ruangbacainformatika/commit/3f10ddf7d84a5b55a9ac9a8eca80d22525f9448e))

## [1.23.2](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.23.1...v1.23.2) (2026-09-16)


### Bug Fixes

* **seo:** og:image spesifik halaman & meta description sesuai data ([0253dab](https://github.com/ghiyatsa/ruangbacainformatika/commit/0253dabc9d0328e9eed864cf9f7a6347aa15fb24))
* **seo:** pakai og:image spesifik halaman & samakan meta description dengan data ([133ebbe](https://github.com/ghiyatsa/ruangbacainformatika/commit/133ebbeadb397bd6aa3b8f7edd397339a6d590b5))

## [1.23.1](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.23.0...v1.23.1) (2026-09-16)


### Bug Fixes

* **ui:** perbaiki referensi rename yang terlewat dan lengkapi terjemahan id ([1654d11](https://github.com/ghiyatsa/ruangbacainformatika/commit/1654d11f8f091bc1c897e6427de8cd71d38a52b4))

## [1.23.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.22.0...v1.23.0) (2026-09-16)


### Features

* **ui:** mobile nav drawer below header, single logo ([#70](https://github.com/ghiyatsa/ruangbacainformatika/issues/70)) ([eafd376](https://github.com/ghiyatsa/ruangbacainformatika/commit/eafd376d302b32acc6c3833a03b5e0eb1608cc24))
* **ui:** narrower mobile sidebar with consistent x padding ([#73](https://github.com/ghiyatsa/ruangbacainformatika/issues/73)) ([584d6ba](https://github.com/ghiyatsa/ruangbacainformatika/commit/584d6bae4281af1261d3f94e95ed5d2af9d92f94))


### Bug Fixes

* **books:** reset language placeholder instead of nulling it ([#76](https://github.com/ghiyatsa/ruangbacainformatika/issues/76)) ([8143e54](https://github.com/ghiyatsa/ruangbacainformatika/commit/8143e548a2475bfbef9f90094419154e2f61caf5))
* **books:** stop placeholder "-" leaking into book metadata ([c3c256e](https://github.com/ghiyatsa/ruangbacainformatika/commit/c3c256e7a780d06f02ab7831fdf0543df2e65a1c))
* **seo:** generate robots.txt from APP_URL via artisan command ([#63](https://github.com/ghiyatsa/ruangbacainformatika/issues/63)) ([d08cd6c](https://github.com/ghiyatsa/ruangbacainformatika/commit/d08cd6c049bdc545b0910cb8f9a21b4e24083b1e))
* **ui:** align hamburger button flush with page content edge ([#69](https://github.com/ghiyatsa/ruangbacainformatika/issues/69)) ([c0d6f64](https://github.com/ghiyatsa/ruangbacainformatika/commit/c0d6f6496fbf067f69167b67cf014deda05e8ff3))
* **ui:** make mobile sidebar open and close animation seamless ([#66](https://github.com/ghiyatsa/ruangbacainformatika/issues/66)) ([660191a](https://github.com/ghiyatsa/ruangbacainformatika/commit/660191a8a70bab3e729081fa1b23c456a48296af))
* **ui:** mobile nav backdrop had zero height ([#74](https://github.com/ghiyatsa/ruangbacainformatika/issues/74)) ([90e8b72](https://github.com/ghiyatsa/ruangbacainformatika/commit/90e8b7280bfbde4900d769646dfb145731a408f5))
* **ui:** real sidebar animation fix + service worker stale cache ([#68](https://github.com/ghiyatsa/ruangbacainformatika/issues/68)) ([485871f](https://github.com/ghiyatsa/ruangbacainformatika/commit/485871f8a899b44cb4d93e0920c3a2178224a1e7))
* **ui:** remove hamburger left offset, move dark mode toggle to header ([#67](https://github.com/ghiyatsa/ruangbacainformatika/issues/67)) ([a542bf2](https://github.com/ghiyatsa/ruangbacainformatika/commit/a542bf2e15a8c9ecac84c26ffb8cca3006131049))
* **ui:** sidebar collapsed to 0 height ([#72](https://github.com/ghiyatsa/ruangbacainformatika/issues/72)) ([906fb31](https://github.com/ghiyatsa/ruangbacainformatika/commit/906fb3187649ea9a38a9c45adda7edf90fffb444))
* **ui:** sidebar slides from left below header ([#71](https://github.com/ghiyatsa/ruangbacainformatika/issues/71)) ([264df00](https://github.com/ghiyatsa/ruangbacainformatika/commit/264df00004ea6c50160e2b4d5e7dfcd29ed48266))


### Performance Improvements

* **catalog:** cache homepage book page-1 and drop unused items count ([#65](https://github.com/ghiyatsa/ruangbacainformatika/issues/65)) ([439f55c](https://github.com/ghiyatsa/ruangbacainformatika/commit/439f55c961a5cf6a7dd269463a59491bb80080b4))

## [1.22.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.21.2...v1.22.0) (2026-09-14)


### Features

* **auth:** enable google one tap on all public pages ([#60](https://github.com/ghiyatsa/ruangbacainformatika/issues/60)) ([c55d976](https://github.com/ghiyatsa/ruangbacainformatika/commit/c55d97607e863817e9af81f5eb6c3bd79c12d618))
* **catalog:** support external book cover image URLs and importer mapping ([#56](https://github.com/ghiyatsa/ruangbacainformatika/issues/56)) ([00e0ac5](https://github.com/ghiyatsa/ruangbacainformatika/commit/00e0ac5a66dd8f48f7d33a8175d55022c294cf72))
* enable Inertia SSR (server-side rendering) ([4bea71e](https://github.com/ghiyatsa/ruangbacainformatika/commit/4bea71e4acac7517e3d92a28c5e253dc78643f96))
* enable persistent session with remember me on Google auth ([d24f159](https://github.com/ghiyatsa/ruangbacainformatika/commit/d24f159f0e802f4399d50f80bab40d891b21af7b))
* **whatsapp:** add dashboard widget to monitor fonnte gateway device status ([#57](https://github.com/ghiyatsa/ruangbacainformatika/issues/57)) ([e2bc3b9](https://github.com/ghiyatsa/ruangbacainformatika/commit/e2bc3b93b098af102f4f95eef20921d1f25c1647))
* **whatsapp:** add Fonnte gateway status widget to admin dashboard ([#58](https://github.com/ghiyatsa/ruangbacainformatika/issues/58)) ([4ccb232](https://github.com/ghiyatsa/ruangbacainformatika/commit/4ccb232d56c0fc0a3507c98724cdebe88f374026))


### Bug Fixes

* return authors & categories as array in BookCatalogResource ([c527810](https://github.com/ghiyatsa/ruangbacainformatika/commit/c52781059f88d0bd5e3607b5b25bfc7be71c22eb))
* **ui:** align mobile sheet header height with main header ([#61](https://github.com/ghiyatsa/ruangbacainformatika/issues/61)) ([ab437c0](https://github.com/ghiyatsa/ruangbacainformatika/commit/ab437c039c69c56f62f5d8ec06cdaa7ce6187f30))
* **ui:** dark mode mobile + search position ([#62](https://github.com/ghiyatsa/ruangbacainformatika/issues/62)) ([c33370a](https://github.com/ghiyatsa/ruangbacainformatika/commit/c33370a309455f2d517ba2b8667c9b8e4a33cf26))

## [1.21.2](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.21.1...v1.21.2) (2026-09-09)


### Bug Fixes

* add aria-labels to icon-only buttons and skip-to-content link ([#52](https://github.com/ghiyatsa/ruangbacainformatika/issues/52)) ([1b5935e](https://github.com/ghiyatsa/ruangbacainformatika/commit/1b5935e73060bc2d0f685109689b70aefaea0602))
* eliminate remaining any types in ssr, DesktopNav, and BlogPostCard ([#50](https://github.com/ghiyatsa/ruangbacainformatika/issues/50)) ([8b22f80](https://github.com/ghiyatsa/ruangbacainformatika/commit/8b22f8066a424a09da587265b7f6ba4fbe04a007))
* remove usePage&lt;any&gt; and add colorPalette to shared site type ([#48](https://github.com/ghiyatsa/ruangbacainformatika/issues/48)) ([f7903d5](https://github.com/ghiyatsa/ruangbacainformatika/commit/f7903d5d17a79b5dca2d869b02c449f2c36416f6))


### Performance Improvements

* add decoding=async to lazy images and memoize BookListItem ([#51](https://github.com/ghiyatsa/ruangbacainformatika/issues/51)) ([fc4987b](https://github.com/ghiyatsa/ruangbacainformatika/commit/fc4987bff5d19b4de377d95a6ccfc57f31c4327a))

## [1.21.1](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.21.0...v1.21.1) (2026-09-09)


### Bug Fixes

* breadcrumb last item truncates to fit available width ([#46](https://github.com/ghiyatsa/ruangbacainformatika/issues/46)) ([3f28c47](https://github.com/ghiyatsa/ruangbacainformatika/commit/3f28c47385872b6082b643c635e19a99fc08352e))

## [1.21.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.20.0...v1.21.0) (2026-09-09)


### Features

* kiosk refactoring, central logo qr overlay, and receipt layout refinements ([#43](https://github.com/ghiyatsa/ruangbacainformatika/issues/43)) ([aa9bd52](https://github.com/ghiyatsa/ruangbacainformatika/commit/aa9bd5259c9a2b00f1c4d41a6495ccd6f83cc2eb))


### Bug Fixes

* resolve frontend eslint checks and update documentation ([#44](https://github.com/ghiyatsa/ruangbacainformatika/issues/44)) ([90ba945](https://github.com/ghiyatsa/ruangbacainformatika/commit/90ba94529fa36290f46584bc9504b21ae5cf13c5))
* responsive breadcrumbs — visible on mobile, collapse middle items ([a1767b0](https://github.com/ghiyatsa/ruangbacainformatika/commit/a1767b0c90e3366bc2b5a1d6b357349aaf72e21c))

## [1.20.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.19.0...v1.20.0) (2026-08-26)


### Features

* **admin:** add registration claims and whatsapp log viewers ([ef299e2](https://github.com/ghiyatsa/ruangbacainformatika/commit/ef299e2ee3a056cc60445ab0ad513d4141a39709))
* **ui:** add notifications page and polish public experience ([405b779](https://github.com/ghiyatsa/ruangbacainformatika/commit/405b7798d346da63ab1caafaa4e439d7f4f0fe13))


### Bug Fixes

* **auth:** guard member key and expire whatsapp skip flag ([30dfe04](https://github.com/ghiyatsa/ruangbacainformatika/commit/30dfe04db7f26310b4c7d98046d24584dca8f30c))
* **loan:** enforce return token uniqueness and simplify qr errors ([8829555](https://github.com/ghiyatsa/ruangbacainformatika/commit/8829555ccb6654de053f03fb5d056e9c13262a90))

## [1.19.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.18.0...v1.19.0) (2026-08-26)


### Features

* **admin:** add registration claims and whatsapp log viewers ([ef299e2](https://github.com/ghiyatsa/ruangbacainformatika/commit/ef299e2ee3a056cc60445ab0ad513d4141a39709))
* **ui:** add notifications page and polish public experience ([405b779](https://github.com/ghiyatsa/ruangbacainformatika/commit/405b7798d346da63ab1caafaa4e439d7f4f0fe13))


### Bug Fixes

* **auth:** fix google auth and blog homepage tests with phpstan errors ([a740d7f](https://github.com/ghiyatsa/ruangbacainformatika/commit/a740d7fad82b86db56289fb04bd1bde7fb181f98))
* **auth:** guard member key and expire whatsapp skip flag ([30dfe04](https://github.com/ghiyatsa/ruangbacainformatika/commit/30dfe04db7f26310b4c7d98046d24584dca8f30c))
* **catalog:** optimize database queries, sitemap caching, and asset bundling ([b946e3b](https://github.com/ghiyatsa/ruangbacainformatika/commit/b946e3b37a39948a4b391deab2dc5bff2cc23c43))
* **loan:** enforce return token uniqueness and simplify qr errors ([8829555](https://github.com/ghiyatsa/ruangbacainformatika/commit/8829555ccb6654de053f03fb5d056e9c13262a90))
* **similarity:** wire delete observer, invalidate check cache on sync, remove dead code ([dd5981e](https://github.com/ghiyatsa/ruangbacainformatika/commit/dd5981e0d1058d497ab9da0389cf8072befd252d))

## [1.19.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.18.0...v1.19.0) (2026-08-26)


### Bug Fixes

* **similarity:** wire delete observer, invalidate check cache on sync, remove dead code ([dd5981e](https://github.com/ghiyatsa/ruangbacainformatika/commit/dd5981e0d1058d497ab9da0389cf8072befd252d))


### Documentation

* refresh handover notes, similarity integration, and ops commands ([524b882](https://github.com/ghiyatsa/ruangbacainformatika/commit/524b88216efd354ebfa6585e01362eecaed824b4))

## [1.18.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.17.0...v1.18.0) (2026-08-04)


### Features

* **similarity:** wire up Turnstile siteverify ([#38](https://github.com/ghiyatsa/ruangbacainformatika/issues/38)) ([3fcfc42](https://github.com/ghiyatsa/ruangbacainformatika/commit/3fcfc422b577ac14806443ddc02cdc4f67afec92))

## [1.17.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.16.0...v1.17.0) (2026-08-04)


### Features

* **similarity:** wire up Turnstile siteverify ([#37](https://github.com/ghiyatsa/ruangbacainformatika/issues/37)) ([65c4716](https://github.com/ghiyatsa/ruangbacainformatika/commit/65c47161c663fc1e2b0b2f650248dc50c922aabf))

## [1.16.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.15.0...v1.16.0) (2026-08-02)


### Features

* **admin:** list scheduled tasks with next run and run actions ([#35](https://github.com/ghiyatsa/ruangbacainformatika/issues/35)) ([3c6d9c1](https://github.com/ghiyatsa/ruangbacainformatika/commit/3c6d9c108747fe95c713bbea45e49684ad806692))

## [1.15.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.14.0...v1.15.0) (2026-08-02)


### Features

* **admin:** add cron and queue monitor pages to sistem group ([#33](https://github.com/ghiyatsa/ruangbacainformatika/issues/33)) ([5d68c8b](https://github.com/ghiyatsa/ruangbacainformatika/commit/5d68c8bb83307efb763a3fb54199d1ce6d856541))

## [1.14.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.13.1...v1.14.0) (2026-08-02)


### Features

* **admin:** polish admin panel, search, whatsapp, reminders, and similarity sync ([d9ebe9c](https://github.com/ghiyatsa/ruangbacainformatika/commit/d9ebe9c9e2ca7eab3794aa2a45be6534df0bcfa4))
* **loan:** add manual return reminder actions on loans table and overdue widget ([#31](https://github.com/ghiyatsa/ruangbacainformatika/issues/31)) ([d1de9c0](https://github.com/ghiyatsa/ruangbacainformatika/commit/d1de9c08a7a26999628fb5c8d215a749beedcf71))

## [1.13.1](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.13.0...v1.13.1) (2026-08-01)


### Bug Fixes

* **catalog:** only normalize metadata casts on set ([#28](https://github.com/ghiyatsa/ruangbacainformatika/issues/28)) ([259a1b8](https://github.com/ghiyatsa/ruangbacainformatika/commit/259a1b8ae57c27a1d0613ef0e79c9f74f0fe90b9))

## [1.13.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.12.2...v1.13.0) (2026-08-01)


### Features

* **catalog:** metadata completeness, standardization, and dashboard polish ([#25](https://github.com/ghiyatsa/ruangbacainformatika/issues/25)) ([54de4ef](https://github.com/ghiyatsa/ruangbacainformatika/commit/54de4ef9711c68b483df234d9dd274a41edc273e))

## [1.12.2](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.12.1...v1.12.2) (2026-07-08)


### Bug Fixes

* **ui:** optimize global search query matching, autocomplete suggestions and display ([#23](https://github.com/ghiyatsa/ruangbacainformatika/issues/23)) ([bded533](https://github.com/ghiyatsa/ruangbacainformatika/commit/bded5332fc0a1812f52461b8bd602746924bc7bd))

## [1.12.1](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.12.0...v1.12.1) (2026-07-07)


### Bug Fixes

* **ui:** trust all proxies to resolve absolute URL scheme correctly ([278fc6e](https://github.com/ghiyatsa/ruangbacainformatika/commit/278fc6e0c45f0ed9680dc862bb384ff6107b3e44))

## [1.12.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.11.1...v1.12.0) (2026-07-07)


### Features

* restore member key settings page and fix Filament user role update ([5097e6f](https://github.com/ghiyatsa/ruangbacainformatika/commit/5097e6f0c9cb09d17b3c64dd1850988eb82fbc2b))


### Bug Fixes

* **ui:** resolve eslint errors and warnings on settings and search ([32d0f95](https://github.com/ghiyatsa/ruangbacainformatika/commit/32d0f950599779909e5ed673a58fc0716d3fd12d))

## [1.11.1](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.11.0...v1.11.1) (2026-07-05)


### Bug Fixes

* optimize similarity sync timeout and chunk size for HF space ([4eacef8](https://github.com/ghiyatsa/ruangbacainformatika/commit/4eacef85582417237ade7c53d4d8fc8c83ae0a8c))

## [1.11.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.10.0...v1.11.0) (2026-07-04)


### Features

* **auth:** implement dedicated login page with google identity services ([282fdaa](https://github.com/ghiyatsa/ruangbacainformatika/commit/282fdaa8984a2f3ffae8e971b664092240818b14))
* **similarity:** implement polymorphic sync for Skripsi and Laporan KP & resolve welcome page SEO issues ([ff22eab](https://github.com/ghiyatsa/ruangbacainformatika/commit/ff22eabc4b78d09ea62192f6f3913739cbdf2c0a))

## [1.10.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.9.0...v1.10.0) (2026-07-04)


### Features

* **ui,catalog:** revise similarity page UI, fix robots.txt crawl, and align book catalog mobile filters skeleton ([2325aef](https://github.com/ghiyatsa/ruangbacainformatika/commit/2325aef2c6ad2be883f416f207fc3404b926eabd))


### Bug Fixes

* **eslint:** resolve react hook rules & padding stylistic errors in detail pages ([7426730](https://github.com/ghiyatsa/ruangbacainformatika/commit/7426730054fd69d091ee691421d2773a4860232e))

## [1.9.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.8.0...v1.9.0) (2026-06-26)


### Features

* **pwa,blog:** implement PWA support & fix blog OG image thumbnail mapping ([4809fa9](https://github.com/ghiyatsa/ruangbacainformatika/commit/4809fa91ab17e669890f4d34b1bdc438586df784))


### Bug Fixes

* **ui:** increase z-index and remove border from preview watermark badge ([56dba0f](https://github.com/ghiyatsa/ruangbacainformatika/commit/56dba0f2ca491b2b4f7ec426b3c46b4281e3773a))

## [1.8.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.7.0...v1.8.0) (2026-06-22)


### Features

* **ui:** implement global search and UI optimizations ([#14](https://github.com/ghiyatsa/ruangbacainformatika/issues/14)) ([b14153e](https://github.com/ghiyatsa/ruangbacainformatika/commit/b14153e8816060d331ddb898f0e8b904781ceb07))

## [1.7.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.6.0...v1.7.0) (2026-06-20)


### Features

* **settings:** add per post comment toggle and dashboard review alerts ([d193556](https://github.com/ghiyatsa/ruangbacainformatika/commit/d193556d62c23f603734e3e39f03c8d26ed6a68b))
* **ui:** display full-width empty state card on blog index ([36a321c](https://github.com/ghiyatsa/ruangbacainformatika/commit/36a321c20dd9b939ed5d7a73476e5e1b8818dc21))
* **ui:** implement deferred loading and skeletons for blog list and detail ([aa92925](https://github.com/ghiyatsa/ruangbacainformatika/commit/aa92925b7950a0c4e8910008cd375c665957653c))

## [1.6.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.5.0...v1.6.0) (2026-06-19)


### Features

* **catalog:** support bookmarks and align layout for detail pages ([f7ec282](https://github.com/ghiyatsa/ruangbacainformatika/commit/f7ec282fb935740bb9a39f2a75d9b6e228639f11))
* **ui:** implement responsive blog feature with tags and categories ([d8ec756](https://github.com/ghiyatsa/ruangbacainformatika/commit/d8ec7561258ebe21cb5c1cd1eda49fad9572f682))


### Bug Fixes

* **ui:** pass fragment to Deferred fallback to prevent runtime exception ([4e09c4b](https://github.com/ghiyatsa/ruangbacainformatika/commit/4e09c4b83e8236197b9776e23fc36280ac90b327))
* **ui:** restore notice skeleton and align catalog breadcrumbs with details ([425f9d2](https://github.com/ghiyatsa/ruangbacainformatika/commit/425f9d253bf9d637e40091896f32f8df6ece4b32))

## [1.5.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.4.0...v1.5.0) (2026-06-19)


### Features

* **ui:** add skeleton loading for global content notice and notifications dropdown ([dcfa42f](https://github.com/ghiyatsa/ruangbacainformatika/commit/dcfa42f45f5da6148a0dd7f23763f1793bdbd992))


### Bug Fixes

* **admin:** drop unused columns from posts table ([351c888](https://github.com/ghiyatsa/ruangbacainformatika/commit/351c888e702a7b6435584efc596c68dd4aaab5cf))

## [1.4.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.3.0...v1.4.0) (2026-06-17)


### Features

* **blog:** implement approval workflow and resources for dashboard and admin panels ([5e5981c](https://github.com/ghiyatsa/ruangbacainformatika/commit/5e5981c5670b2fd8f3cadc1eacc7d26cb9c756c9))
* implement blog system, refine book form layout, and update book identifier constraints ([23f65b6](https://github.com/ghiyatsa/ruangbacainformatika/commit/23f65b605496817d96fbededc7a06ac03bc2f93f))
* **panel:** create dashboard panel for members ([41e8d5a](https://github.com/ghiyatsa/ruangbacainformatika/commit/41e8d5a250aa226a5a5ac70a12a7ee8f2da05d51))
* **seo:** add google search console verification and dynamic sitemap ([305efed](https://github.com/ghiyatsa/ruangbacainformatika/commit/305efed6111e446810e3f073710eb450b0680bdb))


### Bug Fixes

* **catalog:** fix pagination skeleton bug and adjust transition to auto infinite scroll ([e2e0247](https://github.com/ghiyatsa/ruangbacainformatika/commit/e2e0247039251eb4f3cef464e898701beb75f338))
* **catalog:** remove backdrop blur from dialog overlay to prevent mobile lag ([46c9fcd](https://github.com/ghiyatsa/ruangbacainformatika/commit/46c9fcd3f99a676cbf9069e6bdf0d535a1b0fb90))
* **catalog:** resolve duplicate cover and enable expand cover on mobile ([b48d9db](https://github.com/ghiyatsa/ruangbacainformatika/commit/b48d9dbfdc9c5bb466aac17b9fb8165b0117620b))


### Performance Improvements

* **catalog:** code-split filters for academic-works and internship-reports ([99e6925](https://github.com/ghiyatsa/ruangbacainformatika/commit/99e6925a851bc383a1490353b0d46f05cfcf5634))
* **catalog:** implement viewport-based lazy loading for home page sections ([ef488ff](https://github.com/ghiyatsa/ruangbacainformatika/commit/ef488ff5e0485ada579b24bf45898155695deeda))

## [1.3.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.2.0...v1.3.0) (2026-06-13)


### Features

* add ActivityLogService and SimilarityFullSyncDispatcher with corresponding tests and Filament integration settings page ([329e0d2](https://github.com/ghiyatsa/ruangbacainformatika/commit/329e0d21f4771540c50ef0164d0d0da116bd2b44))
* add BookForm schema for Filament resource with sections for metadata, publication, media, and relations ([522ab0b](https://github.com/ghiyatsa/ruangbacainformatika/commit/522ab0b594b020c178b0aa5375f9a3b0df321954))
* add brand logo component and configure application icons and manifest ([36fdc0e](https://github.com/ghiyatsa/ruangbacainformatika/commit/36fdc0e0e07c918991f9b3eb48946b1744ee5d77))
* add bulk synchronization service and command for Similarity API integration ([dd62e5e](https://github.com/ghiyatsa/ruangbacainformatika/commit/dd62e5e5046a5947f25c3fb57115a26009c5a3a9))
* add full-text indexes to skripsis, theses, and internship_reports tables ([0e39ab9](https://github.com/ghiyatsa/ruangbacainformatika/commit/0e39ab90e6acff3bf6134dc81f48504f3310c9cd))
* add loan draft and loan draft item factories, migrations, and QR scanner component ([ced8550](https://github.com/ghiyatsa/ruangbacainformatika/commit/ced85505dba2ce67b9e230ac4467f2b9b85ed398))
* add network scope to kiosk devices and implement app settings seeder ([4ef73c7](https://github.com/ghiyatsa/ruangbacainformatika/commit/4ef73c7ebfbb5edbef7ac5bbf0bccfcbd5c038b7))
* add open graph social sharing image to public assets ([2c5c8df](https://github.com/ghiyatsa/ruangbacainformatika/commit/2c5c8df0a5bd5011bd33f865e033e10a7ac5cafb))
* add OpenGraphImage support class for dynamic social media card generation ([ef24c15](https://github.com/ghiyatsa/ruangbacainformatika/commit/ef24c1532372187e13091bbeef4e3e8e3b859562))
* add similarity sync dispatch service and Filament integration settings page ([6dc2b07](https://github.com/ghiyatsa/ruangbacainformatika/commit/6dc2b07cf41f8d36e7561e478010f77a47090eb7))
* add SimilarityApiService for API integration and implement CI workflow for automated testing ([828eee9](https://github.com/ghiyatsa/ruangbacainformatika/commit/828eee97d7ebf3403d3a53b5bcfb5b862fb3c37e))
* add SuperAdminSeeder to initialize super admin user and role ([c53c715](https://github.com/ghiyatsa/ruangbacainformatika/commit/c53c7152f80b71dbb4ea437fceb08b2cf82303f3))
* add view count to catalog reports and implement bookmark functionality ([beb9ea7](https://github.com/ghiyatsa/ruangbacainformatika/commit/beb9ea773bb3071984da83ade02cabac9d2d2501))
* add welcome feature components, kbd UI, and layout utilities to enhance home page catalog and branding ([1e88fea](https://github.com/ghiyatsa/ruangbacainformatika/commit/1e88fea6d5d2209ada230fba15f1b4e83c3e5a63))
* **catalog:** add issn column to book importer ([7b473d8](https://github.com/ghiyatsa/ruangbacainformatika/commit/7b473d81cb27e0e6819373bdc832a30b7322e36f))
* **catalog:** add most borrowed books and popular category shelves to landing page ([9776d54](https://github.com/ghiyatsa/ruangbacainformatika/commit/9776d543109d9a35cf508e06b31a206acfe8c529))
* **catalog:** add searchable filters and skeleton to resource catalog ([1382480](https://github.com/ghiyatsa/ruangbacainformatika/commit/138248050a6e7dd6d065a2ea289ff314f6e5bd95))
* configure AppServiceProvider and initialize Pest test environment ([74c7eea](https://github.com/ghiyatsa/ruangbacainformatika/commit/74c7eead3bf9ad3eea8140143a71afef14e2f033))
* configure filesystem disks and define public book storage symlink targets ([807ac57](https://github.com/ghiyatsa/ruangbacainformatika/commit/807ac571db96ef51813b03794055c4d16908ef62))
* configure Railway deployment settings and update Nixpacks build environment requirements ([3ef1b27](https://github.com/ghiyatsa/ruangbacainformatika/commit/3ef1b274b199b61a59f6de8e4d414cf142e60ad7))
* create base application layout with dark mode support and Open Graph meta tags ([c56ffc1](https://github.com/ghiyatsa/ruangbacainformatika/commit/c56ffc12af0a04bdc32ef6d74a98a782e8fcd8e2))
* create BookResource to standardize book model API responses ([f2bcdf8](https://github.com/ghiyatsa/ruangbacainformatika/commit/f2bcdf8a02493d5b1d3125cf4e5470940322ef4d))
* create PublicInfoCard and PublicPageSection components for layout ([b936c0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/b936c0d43a218169a252a48b9186906a5095cf28))
* implement animated Hero section and SimilarityController for welcome page ([ab8b7d5](https://github.com/ghiyatsa/ruangbacainformatika/commit/ab8b7d52548fab698db62115e37cbb06fa30ee9e))
* implement authorization policies for core application models ([5138a2a](https://github.com/ghiyatsa/ruangbacainformatika/commit/5138a2ac10f109a6a0477d5351797f31c4909cd7))
* implement automated email reminders for loans due tomorrow ([b65e686](https://github.com/ghiyatsa/ruangbacainformatika/commit/b65e686989ab125ca0b4c863abd7c264db2d4e1a))
* implement base access control policies for application models ([9587b78](https://github.com/ghiyatsa/ruangbacainformatika/commit/9587b784ac374138b054f8c33cb39e71810f56ff))
* implement base model access policies for application entities ([a2624ad](https://github.com/ghiyatsa/ruangbacainformatika/commit/a2624ad1af1aa2ca03b1f21c371bd2a19c7e43a6))
* implement book detail page component with availability status and metadata display ([7125d85](https://github.com/ghiyatsa/ruangbacainformatika/commit/7125d858d2f51a7908984ed8cdaf02d30427bbcd))
* implement book detail page component with availability status and metadata display ([c993029](https://github.com/ghiyatsa/ruangbacainformatika/commit/c993029a46c28f4766a3e6974a8ff3a2a7680875))
* implement book image processing service, data import functionality, and structured Filament forms and tables ([72eec52](https://github.com/ghiyatsa/ruangbacainformatika/commit/72eec52d179c91a41b8aaac78a01a7781c39ad8b))
* implement book import functionality with ISBN normalization and support for related data models. ([a2ad81c](https://github.com/ghiyatsa/ruangbacainformatika/commit/a2ad81c783536cda4c114788d9aa603e213fc47d))
* implement catalog pages for books and skripsi including filtering, search, and detail views ([a5366af](https://github.com/ghiyatsa/ruangbacainformatika/commit/a5366af964e4a094ac766863acacc2eb346be32b))
* implement catalog reports and contact messaging systems with Filament admin resources and UI components ([fdf97c5](https://github.com/ghiyatsa/ruangbacainformatika/commit/fdf97c5f1a2e35d26c502d1c06845b7b7cd6f63e))
* implement catalog system with enhanced book display, search, and filtration components ([f3d6608](https://github.com/ghiyatsa/ruangbacainformatika/commit/f3d66088813bc36c6c89e68faeba3480ecef5a7c))
* implement comprehensive authorization policies for core system models ([f443b02](https://github.com/ghiyatsa/ruangbacainformatika/commit/f443b0268e0b6471c505289c2dcef97739c8d4c5))
* implement comprehensive catalog features, WhatsApp notification system, and React-based UI architecture with optimized build configuration. ([2537724](https://github.com/ghiyatsa/ruangbacainformatika/commit/2537724b755685a963a435adb6646134d0740d4d))
* implement comprehensive Filament dashboard widgets and resource structures for library operations ([aef5b65](https://github.com/ghiyatsa/ruangbacainformatika/commit/aef5b6549d29be224961b0f038fb6dd69ec24fc6))
* implement comprehensive kiosk flow, authentication system, and developer documentation skills ([3c620a1](https://github.com/ghiyatsa/ruangbacainformatika/commit/3c620a1f1384e731a6afe64d0b4be607e620001b))
* implement comprehensive kiosk system, library circulation features, and WhatsApp-based authentication with user profile management ([d00c4a9](https://github.com/ghiyatsa/ruangbacainformatika/commit/d00c4a98c1fbef71042655c5d76090a1d59cd276))
* implement comprehensive landing page, catalog views, and layout architecture ([fb5f000](https://github.com/ghiyatsa/ruangbacainformatika/commit/fb5f000d3e60faf5238f6d44dd067f637665178a))
* implement comprehensive security headers and modernize frontend catalog components ([600b213](https://github.com/ghiyatsa/ruangbacainformatika/commit/600b213bf319ae5a0ddb0a527185621852a29502))
* implement comprehensive user authentication, profile management, and modular Filament resource administration system ([aaa44fe](https://github.com/ghiyatsa/ruangbacainformatika/commit/aaa44fee9a888b3ee8c0d2275ca8fb517e283fba))
* implement core book browsing, loan management, and user authentication features with associated UI components and Filament resources. ([d1481f9](https://github.com/ghiyatsa/ruangbacainformatika/commit/d1481f9311a5ff0a210813d408c3a7bd4764d384))
* implement core feature set including auth flows, catalog UI, kiosk functionality, and admin panel testing suite ([33ce62a](https://github.com/ghiyatsa/ruangbacainformatika/commit/33ce62a239a0ca7e5bf7e46e652f151958ea8d15))
* implement core library catalog features, user settings, and application layout components ([33fe9e9](https://github.com/ghiyatsa/ruangbacainformatika/commit/33fe9e952d5251dad0bc194350d14654bc01e19a))
* implement core resource library UI components, skeletons, and layout architecture ([7d8d1bf](https://github.com/ghiyatsa/ruangbacainformatika/commit/7d8d1bf769d40299a15b346de873fd2da05aefb8))
* implement core resource management modules, similarity synchronization, and refined frontend UI components ([d6b41a2](https://github.com/ghiyatsa/ruangbacainformatika/commit/d6b41a2617d54c302dcbb1460e68434719974b10))
* implement dynamic Open Graph image generation and add loan activity chart widget ([1c35823](https://github.com/ghiyatsa/ruangbacainformatika/commit/1c35823055ab6e307c4a82d64a2d7fb4e18e284e))
* implement dynamic Open Graph image generation for site and catalog pages ([566a894](https://github.com/ghiyatsa/ruangbacainformatika/commit/566a8949b368f25460b7d26910d3671e1e7fa131))
* implement dynamic OpenGraph image generation service with associated tests and assets ([2141891](https://github.com/ghiyatsa/ruangbacainformatika/commit/21418916927353ad577980cee84d6056baa522bd))
* implement Filament tables for categories, authors, and publishers, and configure filesystem disk for book cover storage. ([425c592](https://github.com/ghiyatsa/ruangbacainformatika/commit/425c5921d5208ddb158a26a56dcae6cea1579eab))
* implement full-stack frontend catalog, search, and user settings features ([c47c2e3](https://github.com/ghiyatsa/ruangbacainformatika/commit/c47c2e383132c10f37955ae40e1b509eb0741447))
* implement full-stack kiosk circulation system with return draft management and library services ([81b5bee](https://github.com/ghiyatsa/ruangbacainformatika/commit/81b5bee1c64f5042a90e70f970fda01d19272a6f))
* implement full-stack kiosk system, catalog features, user settings dashboard, and similarity search module ([36ed9d4](https://github.com/ghiyatsa/ruangbacainformatika/commit/36ed9d4a4563877a1835a0962babec784e370e97))
* implement full-stack library management system with Filament resources, Inertia.js frontend, and automated testing ([1fe9cb0](https://github.com/ghiyatsa/ruangbacainformatika/commit/1fe9cb010ce52c3c67d6b6a71ed7509e06913834))
* implement full-stack WhatsApp notification system and reorganize Filament resource schemas and tables ([a91e047](https://github.com/ghiyatsa/ruangbacainformatika/commit/a91e0479c24bbe24e9f45f528a13901c20103f33))
* implement Google One Tap sign-in and standard OAuth authentication flow ([4373769](https://github.com/ghiyatsa/ruangbacainformatika/commit/43737690a5019cd7382ed3fb0f624f99546ed041))
* implement granular model authorization policies and add VelocityScroll UI component ([94bd58e](https://github.com/ghiyatsa/ruangbacainformatika/commit/94bd58e0031c45c641ae27598eee0aff218cee2a))
* implement home page catalog view with ISSN, borrowability, and book availability logic. ([6606b2d](https://github.com/ghiyatsa/ruangbacainformatika/commit/6606b2dd7cc4fb70d3f7dc0643c92c53ba425d31))
* implement home page dashboard with catalog stats, deferred category loading, and site-wide notifications ([474cff1](https://github.com/ghiyatsa/ruangbacainformatika/commit/474cff1b1cf7b6168cebf046105629ad8ec883e9))
* implement integration settings page and similarity check controller with caching and validation logic ([5cc3423](https://github.com/ghiyatsa/ruangbacainformatika/commit/5cc34231cbc227226b12c5ad86f48432fdb00d1f))
* implement internship report management system and add overdue loan tracking widget ([a129894](https://github.com/ghiyatsa/ruangbacainformatika/commit/a1298943ef7cf2c97cd0a25f53367e57a2753b02))
* implement kiosk device management, catalog filtering, and multi-factor authentication systems ([5574a0f](https://github.com/ghiyatsa/ruangbacainformatika/commit/5574a0f849580cf6bc37a33346cec4e88eb6af89))
* implement kiosk interface for book borrowing and returning functionality ([71dc7f8](https://github.com/ghiyatsa/ruangbacainformatika/commit/71dc7f89caf5c25165dd35b3a1284a4c76e0ba35))
* implement kiosk interface, general settings cluster, and categorized book browsing with filtering. ([2c5b44e](https://github.com/ghiyatsa/ruangbacainformatika/commit/2c5b44ef29ca2af3ac27997524a6ace9fa479259))
* implement kiosk loan management system, email verification OTP flow, and shared Inertia request middleware ([ba66599](https://github.com/ghiyatsa/ruangbacainformatika/commit/ba66599278fb36009b745ff1f3cb6e9c1da51465))
* implement kiosk loan service, PIN access management, and automated return reminder system with comprehensive feature tests ([7c14b1b](https://github.com/ghiyatsa/ruangbacainformatika/commit/7c14b1b93235bb38dce87058b7a096bdefdfd6d7))
* implement kiosk PIN management, resource policies, models, and administrative scaffolding ([1df2e60](https://github.com/ghiyatsa/ruangbacainformatika/commit/1df2e602e267f5f021e2ee73b7541298fa2b1286))
* implement kiosk verification, member key renaming, and book page adjustments ([#5](https://github.com/ghiyatsa/ruangbacainformatika/issues/5)) ([5e94a85](https://github.com/ghiyatsa/ruangbacainformatika/commit/5e94a85b370f1ebd841562717f843aa523ca3eb8))
* implement library kiosk system including member registration, book search, and visitor logging functionality ([48df23a](https://github.com/ghiyatsa/ruangbacainformatika/commit/48df23a81945a93ee7c910f2ff1422acfd861d29))
* implement modular catalog system and similarity synchronization infrastructure ([e7d363e](https://github.com/ghiyatsa/ruangbacainformatika/commit/e7d363ef60ae24606f37e408dc7b19dbd92d25a4))
* implement modular Filament table and form schemas for user management ([7b9d32c](https://github.com/ghiyatsa/ruangbacainformatika/commit/7b9d32cf72e18f08b01e9e7168850a468d2729e4))
* implement OpenGraphImage generator service and controller for dynamic social preview images ([c2155c6](https://github.com/ghiyatsa/ruangbacainformatika/commit/c2155c6581254d50967ca8a0fb8c02496728c638))
* implement profile management system with validation and verification workflows ([814d6f8](https://github.com/ghiyatsa/ruangbacainformatika/commit/814d6f878c6b3426201ee0048c195ddaede6ae85))
* implement profile onboarding flow and add Google authentication feature tests ([a1b9fa2](https://github.com/ghiyatsa/ruangbacainformatika/commit/a1b9fa252ad95922653e853306f81dff254d686a))
* implement queued email notifications for loan receipts and OTP verification, and update build scripts for PHP environment compatibility ([6f2ff9d](https://github.com/ghiyatsa/ruangbacainformatika/commit/6f2ff9dcb2737b9a8de356f88fc8d309e092f348))
* implement resource access authorization policies for all core system models ([f518d4a](https://github.com/ghiyatsa/ruangbacainformatika/commit/f518d4a20a68e35560a0aebedcda8349323b9edd))
* implement resource policies and add admin panel feature tests ([a11caf5](https://github.com/ghiyatsa/ruangbacainformatika/commit/a11caf513d732e70177830858e870ee44cf611b3))
* implement resource policies and add ShieldSeeder for role-based access control ([ca4883b](https://github.com/ghiyatsa/ruangbacainformatika/commit/ca4883bb439e0b6524bbabf9505e106106105d8b))
* implement similarity sync management system and add various Filament admin widgets ([f1b610c](https://github.com/ghiyatsa/ruangbacainformatika/commit/f1b610c77d61176389f3fc8b59592125e41b5d9b))
* implement similarity sync service with queue management and extend user profile validation ([60e859e](https://github.com/ghiyatsa/ruangbacainformatika/commit/60e859e0c5c476d4f3e427b294b61e18973dfd0e))
* implement skripsi catalog and search functionality with new UI components ([43ef9aa](https://github.com/ghiyatsa/ruangbacainformatika/commit/43ef9aa40e0d04d4fab89356e900618498cecb8a))
* implement Skripsi resource management and catalog browse features with new UI components and settings pages ([93170d4](https://github.com/ghiyatsa/ruangbacainformatika/commit/93170d423db0dfc6e140ba233898b128484db6b4))
* implement static pages, activity logging, and site configuration with updated seeders and frontend components ([f32d404](https://github.com/ghiyatsa/ruangbacainformatika/commit/f32d404b31fe20ca784b3514e3f486a98975e150))
* implement static pages, book management utilities, and interactive team profile page ([09e839d](https://github.com/ghiyatsa/ruangbacainformatika/commit/09e839d840da829ad6099c23f63090e3a32198de))
* implement SuperAdminSeeder and update deployment commands to seed initial admin user ([13e1d3f](https://github.com/ghiyatsa/ruangbacainformatika/commit/13e1d3f4fbda791dd740f235d8cfdc95990e3b3e))
* implement thesis resource management, catalog pages, and developer skill documentation ([c9b9426](https://github.com/ghiyatsa/ruangbacainformatika/commit/c9b9426af1ac4cda56501f5f31267a8577f803f6))
* implement UI components, skeleton loaders, and appearance hook for layout and theme management ([92d422a](https://github.com/ghiyatsa/ruangbacainformatika/commit/92d422a94dfe683fc201d95e71885a0409c126fb))
* improve accessibility and performance by enhancing catalog pagination, optimizing resource detail rendering, and introducing OG image support. ([72ce27b](https://github.com/ghiyatsa/ruangbacainformatika/commit/72ce27b6f9706f79e3f4b8dd75f9932af320785b))
* initialize application providers and configure custom middleware, routing, and security defaults ([c470e18](https://github.com/ghiyatsa/ruangbacainformatika/commit/c470e186abe7aee24bacadb5a629a48105e0a8ab))
* initialize default filesystem configuration with local, public, and s3 disks ([d71809b](https://github.com/ghiyatsa/ruangbacainformatika/commit/d71809b2de07ed13c6494b4cd672d28d10738dfc))
* initialize project structure with Filament resources, React-based frontend scaffolding, and development workflows. ([3bda3ff](https://github.com/ghiyatsa/ruangbacainformatika/commit/3bda3ff85b6388b320184e742fc24dafbb3b8777))
* integrate Resend for email services and implement custom user registration logic with feature tests ([8de5dc0](https://github.com/ghiyatsa/ruangbacainformatika/commit/8de5dc0074b91424780bf7c76403d954512ac737))
* **kiosk:** implement operating hours, idle timeouts, and member qr verificationFeature/git automation ([#3](https://github.com/ghiyatsa/ruangbacainformatika/issues/3)) ([6b46b6f](https://github.com/ghiyatsa/ruangbacainformatika/commit/6b46b6fb017567a45b96655d2477efd7dc255762))
* **kiosk:** implement operating hours, session timeouts, and member qr verification ([c4c9821](https://github.com/ghiyatsa/ruangbacainformatika/commit/c4c9821bad92f4ed5dbb896c7ccd5cf78a3b3e28))
* **kiosk:** require member key verification and align session timeouts with operating hours ([7bfe0eb](https://github.com/ghiyatsa/ruangbacainformatika/commit/7bfe0eb8524d728cd17759294f246e5c4ccaefbf))
* scaffold application layout, loan request system, and detail pages with notice component support ([8e96c44](https://github.com/ghiyatsa/ruangbacainformatika/commit/8e96c44899f121fb2c7a2b41f33ff63ebf879461))
* scaffold core frontend UI components, page layouts, and resource detail features ([275d905](https://github.com/ghiyatsa/ruangbacainformatika/commit/275d9056ffeeaaa1a5696f9717da3c6781c9140d))
* scaffold core library features including catalog management, similarity engine, loan processing, and Filament admin infrastructure ([925b543](https://github.com/ghiyatsa/ruangbacainformatika/commit/925b543da1a6a451b9af2b3ad06103bb3149f31c))
* update tooltip position in Skripsi and Thesis cards to top ([b936c0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/b936c0d43a218169a252a48b9186906a5095cf28))


### Bug Fixes

* add railpack.json with required PHP extensions (intl, zip, exif) ([321e9bd](https://github.com/ghiyatsa/ruangbacainformatika/commit/321e9bdddcd87fdc514c1ee8fbabe7ac4f321569))
* **catalog:** resolve homepage query compatibility with sqlite ([e5d8d33](https://github.com/ghiyatsa/ruangbacainformatika/commit/e5d8d3393fb51b89ac6f6e78b661ca32d416f40f))
* ensure tsconfig.json ends with a newline ([b936c0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/b936c0d43a218169a252a48b9186906a5095cf28))
* format view count in Skripsi and Thesis detail pages ([b936c0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/b936c0d43a218169a252a48b9186906a5095cf28))
* make borrowing restriction scope compatible with sqlite ([efa47ad](https://github.com/ghiyatsa/ruangbacainformatika/commit/efa47adbe25e804f8e41527676bf528092937b83))
* resolve undefined method getDriverName static analysis warning ([e7fa1fa](https://github.com/ghiyatsa/ruangbacainformatika/commit/e7fa1fa40d762453b487c4b4d7ec6505fccec337))
* **ui:** adjust global dialog and backdrop z-index layering ([e221341](https://github.com/ghiyatsa/ruangbacainformatika/commit/e22134185bf87f205d90a7703fea016f9aa45d70))
* update TypeScript configuration to ignore deprecations for version 5.0 and refactor imports in authentication components ([a559f6f](https://github.com/ghiyatsa/ruangbacainformatika/commit/a559f6f9b67d0ac38379c1fe6c97b9c53e8fb3f0))

## [1.2.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.1.0...v1.2.0) (2026-06-12)


### Features

* implement kiosk verification, member key renaming, and book page adjustments ([#5](https://github.com/ghiyatsa/ruangbacainformatika/issues/5)) ([5e94a85](https://github.com/ghiyatsa/ruangbacainformatika/commit/5e94a85b370f1ebd841562717f843aa523ca3eb8))
* **kiosk:** require member key verification and align session timeouts with operating hours ([7bfe0eb](https://github.com/ghiyatsa/ruangbacainformatika/commit/7bfe0eb8524d728cd17759294f246e5c4ccaefbf))

## [1.2.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.1.0...v1.2.0) (2026-06-12)


### Features

* implement kiosk verification, member key renaming, and book page adjustments ([#5](https://github.com/ghiyatsa/ruangbacainformatika/issues/5)) ([5e94a85](https://github.com/ghiyatsa/ruangbacainformatika/commit/5e94a85b370f1ebd841562717f843aa523ca3eb8))

## [1.1.0](https://github.com/ghiyatsa/ruangbacainformatika/compare/v1.0.0...v1.1.0) (2026-06-12)


### Features

* **kiosk:** implement operating hours, idle timeouts, and member qr verificationFeature/git automation ([#3](https://github.com/ghiyatsa/ruangbacainformatika/issues/3)) ([6b46b6f](https://github.com/ghiyatsa/ruangbacainformatika/commit/6b46b6fb017567a45b96655d2477efd7dc255762))

## 1.0.0 (2026-06-06)


### Features

* add ActivityLogService and SimilarityFullSyncDispatcher with corresponding tests and Filament integration settings page ([329e0d2](https://github.com/ghiyatsa/ruangbacainformatika/commit/329e0d21f4771540c50ef0164d0d0da116bd2b44))
* add BookForm schema for Filament resource with sections for metadata, publication, media, and relations ([522ab0b](https://github.com/ghiyatsa/ruangbacainformatika/commit/522ab0b594b020c178b0aa5375f9a3b0df321954))
* add brand logo component and configure application icons and manifest ([36fdc0e](https://github.com/ghiyatsa/ruangbacainformatika/commit/36fdc0e0e07c918991f9b3eb48946b1744ee5d77))
* add bulk synchronization service and command for Similarity API integration ([dd62e5e](https://github.com/ghiyatsa/ruangbacainformatika/commit/dd62e5e5046a5947f25c3fb57115a26009c5a3a9))
* add full-text indexes to skripsis, theses, and internship_reports tables ([0e39ab9](https://github.com/ghiyatsa/ruangbacainformatika/commit/0e39ab90e6acff3bf6134dc81f48504f3310c9cd))
* add loan draft and loan draft item factories, migrations, and QR scanner component ([ced8550](https://github.com/ghiyatsa/ruangbacainformatika/commit/ced85505dba2ce67b9e230ac4467f2b9b85ed398))
* add network scope to kiosk devices and implement app settings seeder ([4ef73c7](https://github.com/ghiyatsa/ruangbacainformatika/commit/4ef73c7ebfbb5edbef7ac5bbf0bccfcbd5c038b7))
* add open graph social sharing image to public assets ([2c5c8df](https://github.com/ghiyatsa/ruangbacainformatika/commit/2c5c8df0a5bd5011bd33f865e033e10a7ac5cafb))
* add OpenGraphImage support class for dynamic social media card generation ([ef24c15](https://github.com/ghiyatsa/ruangbacainformatika/commit/ef24c1532372187e13091bbeef4e3e8e3b859562))
* add similarity sync dispatch service and Filament integration settings page ([6dc2b07](https://github.com/ghiyatsa/ruangbacainformatika/commit/6dc2b07cf41f8d36e7561e478010f77a47090eb7))
* add SimilarityApiService for API integration and implement CI workflow for automated testing ([828eee9](https://github.com/ghiyatsa/ruangbacainformatika/commit/828eee97d7ebf3403d3a53b5bcfb5b862fb3c37e))
* add SuperAdminSeeder to initialize super admin user and role ([c53c715](https://github.com/ghiyatsa/ruangbacainformatika/commit/c53c7152f80b71dbb4ea437fceb08b2cf82303f3))
* add view count to catalog reports and implement bookmark functionality ([beb9ea7](https://github.com/ghiyatsa/ruangbacainformatika/commit/beb9ea773bb3071984da83ade02cabac9d2d2501))
* add welcome feature components, kbd UI, and layout utilities to enhance home page catalog and branding ([1e88fea](https://github.com/ghiyatsa/ruangbacainformatika/commit/1e88fea6d5d2209ada230fba15f1b4e83c3e5a63))
* configure AppServiceProvider and initialize Pest test environment ([74c7eea](https://github.com/ghiyatsa/ruangbacainformatika/commit/74c7eead3bf9ad3eea8140143a71afef14e2f033))
* configure filesystem disks and define public book storage symlink targets ([807ac57](https://github.com/ghiyatsa/ruangbacainformatika/commit/807ac571db96ef51813b03794055c4d16908ef62))
* configure Railway deployment settings and update Nixpacks build environment requirements ([3ef1b27](https://github.com/ghiyatsa/ruangbacainformatika/commit/3ef1b274b199b61a59f6de8e4d414cf142e60ad7))
* create base application layout with dark mode support and Open Graph meta tags ([c56ffc1](https://github.com/ghiyatsa/ruangbacainformatika/commit/c56ffc12af0a04bdc32ef6d74a98a782e8fcd8e2))
* create BookResource to standardize book model API responses ([f2bcdf8](https://github.com/ghiyatsa/ruangbacainformatika/commit/f2bcdf8a02493d5b1d3125cf4e5470940322ef4d))
* create PublicInfoCard and PublicPageSection components for layout ([b936c0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/b936c0d43a218169a252a48b9186906a5095cf28))
* implement animated Hero section and SimilarityController for welcome page ([ab8b7d5](https://github.com/ghiyatsa/ruangbacainformatika/commit/ab8b7d52548fab698db62115e37cbb06fa30ee9e))
* implement authorization policies for core application models ([5138a2a](https://github.com/ghiyatsa/ruangbacainformatika/commit/5138a2ac10f109a6a0477d5351797f31c4909cd7))
* implement automated email reminders for loans due tomorrow ([b65e686](https://github.com/ghiyatsa/ruangbacainformatika/commit/b65e686989ab125ca0b4c863abd7c264db2d4e1a))
* implement base access control policies for application models ([9587b78](https://github.com/ghiyatsa/ruangbacainformatika/commit/9587b784ac374138b054f8c33cb39e71810f56ff))
* implement base model access policies for application entities ([a2624ad](https://github.com/ghiyatsa/ruangbacainformatika/commit/a2624ad1af1aa2ca03b1f21c371bd2a19c7e43a6))
* implement book detail page component with availability status and metadata display ([7125d85](https://github.com/ghiyatsa/ruangbacainformatika/commit/7125d858d2f51a7908984ed8cdaf02d30427bbcd))
* implement book detail page component with availability status and metadata display ([c993029](https://github.com/ghiyatsa/ruangbacainformatika/commit/c993029a46c28f4766a3e6974a8ff3a2a7680875))
* implement book image processing service, data import functionality, and structured Filament forms and tables ([72eec52](https://github.com/ghiyatsa/ruangbacainformatika/commit/72eec52d179c91a41b8aaac78a01a7781c39ad8b))
* implement book import functionality with ISBN normalization and support for related data models. ([a2ad81c](https://github.com/ghiyatsa/ruangbacainformatika/commit/a2ad81c783536cda4c114788d9aa603e213fc47d))
* implement catalog pages for books and skripsi including filtering, search, and detail views ([a5366af](https://github.com/ghiyatsa/ruangbacainformatika/commit/a5366af964e4a094ac766863acacc2eb346be32b))
* implement catalog reports and contact messaging systems with Filament admin resources and UI components ([fdf97c5](https://github.com/ghiyatsa/ruangbacainformatika/commit/fdf97c5f1a2e35d26c502d1c06845b7b7cd6f63e))
* implement catalog system with enhanced book display, search, and filtration components ([f3d6608](https://github.com/ghiyatsa/ruangbacainformatika/commit/f3d66088813bc36c6c89e68faeba3480ecef5a7c))
* implement comprehensive authorization policies for core system models ([f443b02](https://github.com/ghiyatsa/ruangbacainformatika/commit/f443b0268e0b6471c505289c2dcef97739c8d4c5))
* implement comprehensive catalog features, WhatsApp notification system, and React-based UI architecture with optimized build configuration. ([2537724](https://github.com/ghiyatsa/ruangbacainformatika/commit/2537724b755685a963a435adb6646134d0740d4d))
* implement comprehensive Filament dashboard widgets and resource structures for library operations ([aef5b65](https://github.com/ghiyatsa/ruangbacainformatika/commit/aef5b6549d29be224961b0f038fb6dd69ec24fc6))
* implement comprehensive kiosk flow, authentication system, and developer documentation skills ([3c620a1](https://github.com/ghiyatsa/ruangbacainformatika/commit/3c620a1f1384e731a6afe64d0b4be607e620001b))
* implement comprehensive kiosk system, library circulation features, and WhatsApp-based authentication with user profile management ([d00c4a9](https://github.com/ghiyatsa/ruangbacainformatika/commit/d00c4a98c1fbef71042655c5d76090a1d59cd276))
* implement comprehensive landing page, catalog views, and layout architecture ([fb5f000](https://github.com/ghiyatsa/ruangbacainformatika/commit/fb5f000d3e60faf5238f6d44dd067f637665178a))
* implement comprehensive security headers and modernize frontend catalog components ([600b213](https://github.com/ghiyatsa/ruangbacainformatika/commit/600b213bf319ae5a0ddb0a527185621852a29502))
* implement comprehensive user authentication, profile management, and modular Filament resource administration system ([aaa44fe](https://github.com/ghiyatsa/ruangbacainformatika/commit/aaa44fee9a888b3ee8c0d2275ca8fb517e283fba))
* implement core book browsing, loan management, and user authentication features with associated UI components and Filament resources. ([d1481f9](https://github.com/ghiyatsa/ruangbacainformatika/commit/d1481f9311a5ff0a210813d408c3a7bd4764d384))
* implement core feature set including auth flows, catalog UI, kiosk functionality, and admin panel testing suite ([33ce62a](https://github.com/ghiyatsa/ruangbacainformatika/commit/33ce62a239a0ca7e5bf7e46e652f151958ea8d15))
* implement core library catalog features, user settings, and application layout components ([33fe9e9](https://github.com/ghiyatsa/ruangbacainformatika/commit/33fe9e952d5251dad0bc194350d14654bc01e19a))
* implement core resource library UI components, skeletons, and layout architecture ([7d8d1bf](https://github.com/ghiyatsa/ruangbacainformatika/commit/7d8d1bf769d40299a15b346de873fd2da05aefb8))
* implement core resource management modules, similarity synchronization, and refined frontend UI components ([d6b41a2](https://github.com/ghiyatsa/ruangbacainformatika/commit/d6b41a2617d54c302dcbb1460e68434719974b10))
* implement dynamic Open Graph image generation and add loan activity chart widget ([1c35823](https://github.com/ghiyatsa/ruangbacainformatika/commit/1c35823055ab6e307c4a82d64a2d7fb4e18e284e))
* implement dynamic Open Graph image generation for site and catalog pages ([566a894](https://github.com/ghiyatsa/ruangbacainformatika/commit/566a8949b368f25460b7d26910d3671e1e7fa131))
* implement dynamic OpenGraph image generation service with associated tests and assets ([2141891](https://github.com/ghiyatsa/ruangbacainformatika/commit/21418916927353ad577980cee84d6056baa522bd))
* implement Filament tables for categories, authors, and publishers, and configure filesystem disk for book cover storage. ([425c592](https://github.com/ghiyatsa/ruangbacainformatika/commit/425c5921d5208ddb158a26a56dcae6cea1579eab))
* implement full-stack frontend catalog, search, and user settings features ([c47c2e3](https://github.com/ghiyatsa/ruangbacainformatika/commit/c47c2e383132c10f37955ae40e1b509eb0741447))
* implement full-stack kiosk circulation system with return draft management and library services ([81b5bee](https://github.com/ghiyatsa/ruangbacainformatika/commit/81b5bee1c64f5042a90e70f970fda01d19272a6f))
* implement full-stack kiosk system, catalog features, user settings dashboard, and similarity search module ([36ed9d4](https://github.com/ghiyatsa/ruangbacainformatika/commit/36ed9d4a4563877a1835a0962babec784e370e97))
* implement full-stack library management system with Filament resources, Inertia.js frontend, and automated testing ([1fe9cb0](https://github.com/ghiyatsa/ruangbacainformatika/commit/1fe9cb010ce52c3c67d6b6a71ed7509e06913834))
* implement full-stack WhatsApp notification system and reorganize Filament resource schemas and tables ([a91e047](https://github.com/ghiyatsa/ruangbacainformatika/commit/a91e0479c24bbe24e9f45f528a13901c20103f33))
* implement Google One Tap sign-in and standard OAuth authentication flow ([4373769](https://github.com/ghiyatsa/ruangbacainformatika/commit/43737690a5019cd7382ed3fb0f624f99546ed041))
* implement granular model authorization policies and add VelocityScroll UI component ([94bd58e](https://github.com/ghiyatsa/ruangbacainformatika/commit/94bd58e0031c45c641ae27598eee0aff218cee2a))
* implement home page catalog view with ISSN, borrowability, and book availability logic. ([6606b2d](https://github.com/ghiyatsa/ruangbacainformatika/commit/6606b2dd7cc4fb70d3f7dc0643c92c53ba425d31))
* implement home page dashboard with catalog stats, deferred category loading, and site-wide notifications ([474cff1](https://github.com/ghiyatsa/ruangbacainformatika/commit/474cff1b1cf7b6168cebf046105629ad8ec883e9))
* implement integration settings page and similarity check controller with caching and validation logic ([5cc3423](https://github.com/ghiyatsa/ruangbacainformatika/commit/5cc34231cbc227226b12c5ad86f48432fdb00d1f))
* implement internship report management system and add overdue loan tracking widget ([a129894](https://github.com/ghiyatsa/ruangbacainformatika/commit/a1298943ef7cf2c97cd0a25f53367e57a2753b02))
* implement kiosk device management, catalog filtering, and multi-factor authentication systems ([5574a0f](https://github.com/ghiyatsa/ruangbacainformatika/commit/5574a0f849580cf6bc37a33346cec4e88eb6af89))
* implement kiosk interface for book borrowing and returning functionality ([71dc7f8](https://github.com/ghiyatsa/ruangbacainformatika/commit/71dc7f89caf5c25165dd35b3a1284a4c76e0ba35))
* implement kiosk interface, general settings cluster, and categorized book browsing with filtering. ([2c5b44e](https://github.com/ghiyatsa/ruangbacainformatika/commit/2c5b44ef29ca2af3ac27997524a6ace9fa479259))
* implement kiosk loan management system, email verification OTP flow, and shared Inertia request middleware ([ba66599](https://github.com/ghiyatsa/ruangbacainformatika/commit/ba66599278fb36009b745ff1f3cb6e9c1da51465))
* implement kiosk loan service, PIN access management, and automated return reminder system with comprehensive feature tests ([7c14b1b](https://github.com/ghiyatsa/ruangbacainformatika/commit/7c14b1b93235bb38dce87058b7a096bdefdfd6d7))
* implement kiosk PIN management, resource policies, models, and administrative scaffolding ([1df2e60](https://github.com/ghiyatsa/ruangbacainformatika/commit/1df2e602e267f5f021e2ee73b7541298fa2b1286))
* implement library kiosk system including member registration, book search, and visitor logging functionality ([48df23a](https://github.com/ghiyatsa/ruangbacainformatika/commit/48df23a81945a93ee7c910f2ff1422acfd861d29))
* implement modular catalog system and similarity synchronization infrastructure ([e7d363e](https://github.com/ghiyatsa/ruangbacainformatika/commit/e7d363ef60ae24606f37e408dc7b19dbd92d25a4))
* implement modular Filament table and form schemas for user management ([7b9d32c](https://github.com/ghiyatsa/ruangbacainformatika/commit/7b9d32cf72e18f08b01e9e7168850a468d2729e4))
* implement OpenGraphImage generator service and controller for dynamic social preview images ([c2155c6](https://github.com/ghiyatsa/ruangbacainformatika/commit/c2155c6581254d50967ca8a0fb8c02496728c638))
* implement profile management system with validation and verification workflows ([814d6f8](https://github.com/ghiyatsa/ruangbacainformatika/commit/814d6f878c6b3426201ee0048c195ddaede6ae85))
* implement profile onboarding flow and add Google authentication feature tests ([a1b9fa2](https://github.com/ghiyatsa/ruangbacainformatika/commit/a1b9fa252ad95922653e853306f81dff254d686a))
* implement queued email notifications for loan receipts and OTP verification, and update build scripts for PHP environment compatibility ([6f2ff9d](https://github.com/ghiyatsa/ruangbacainformatika/commit/6f2ff9dcb2737b9a8de356f88fc8d309e092f348))
* implement resource access authorization policies for all core system models ([f518d4a](https://github.com/ghiyatsa/ruangbacainformatika/commit/f518d4a20a68e35560a0aebedcda8349323b9edd))
* implement resource policies and add admin panel feature tests ([a11caf5](https://github.com/ghiyatsa/ruangbacainformatika/commit/a11caf513d732e70177830858e870ee44cf611b3))
* implement resource policies and add ShieldSeeder for role-based access control ([ca4883b](https://github.com/ghiyatsa/ruangbacainformatika/commit/ca4883bb439e0b6524bbabf9505e106106105d8b))
* implement similarity sync management system and add various Filament admin widgets ([f1b610c](https://github.com/ghiyatsa/ruangbacainformatika/commit/f1b610c77d61176389f3fc8b59592125e41b5d9b))
* implement similarity sync service with queue management and extend user profile validation ([60e859e](https://github.com/ghiyatsa/ruangbacainformatika/commit/60e859e0c5c476d4f3e427b294b61e18973dfd0e))
* implement skripsi catalog and search functionality with new UI components ([43ef9aa](https://github.com/ghiyatsa/ruangbacainformatika/commit/43ef9aa40e0d04d4fab89356e900618498cecb8a))
* implement Skripsi resource management and catalog browse features with new UI components and settings pages ([93170d4](https://github.com/ghiyatsa/ruangbacainformatika/commit/93170d423db0dfc6e140ba233898b128484db6b4))
* implement static pages, activity logging, and site configuration with updated seeders and frontend components ([f32d404](https://github.com/ghiyatsa/ruangbacainformatika/commit/f32d404b31fe20ca784b3514e3f486a98975e150))
* implement static pages, book management utilities, and interactive team profile page ([09e839d](https://github.com/ghiyatsa/ruangbacainformatika/commit/09e839d840da829ad6099c23f63090e3a32198de))
* implement SuperAdminSeeder and update deployment commands to seed initial admin user ([13e1d3f](https://github.com/ghiyatsa/ruangbacainformatika/commit/13e1d3f4fbda791dd740f235d8cfdc95990e3b3e))
* implement thesis resource management, catalog pages, and developer skill documentation ([c9b9426](https://github.com/ghiyatsa/ruangbacainformatika/commit/c9b9426af1ac4cda56501f5f31267a8577f803f6))
* implement UI components, skeleton loaders, and appearance hook for layout and theme management ([92d422a](https://github.com/ghiyatsa/ruangbacainformatika/commit/92d422a94dfe683fc201d95e71885a0409c126fb))
* improve accessibility and performance by enhancing catalog pagination, optimizing resource detail rendering, and introducing OG image support. ([72ce27b](https://github.com/ghiyatsa/ruangbacainformatika/commit/72ce27b6f9706f79e3f4b8dd75f9932af320785b))
* initialize application providers and configure custom middleware, routing, and security defaults ([c470e18](https://github.com/ghiyatsa/ruangbacainformatika/commit/c470e186abe7aee24bacadb5a629a48105e0a8ab))
* initialize default filesystem configuration with local, public, and s3 disks ([d71809b](https://github.com/ghiyatsa/ruangbacainformatika/commit/d71809b2de07ed13c6494b4cd672d28d10738dfc))
* initialize project structure with Filament resources, React-based frontend scaffolding, and development workflows. ([3bda3ff](https://github.com/ghiyatsa/ruangbacainformatika/commit/3bda3ff85b6388b320184e742fc24dafbb3b8777))
* integrate Resend for email services and implement custom user registration logic with feature tests ([8de5dc0](https://github.com/ghiyatsa/ruangbacainformatika/commit/8de5dc0074b91424780bf7c76403d954512ac737))
* scaffold application layout, loan request system, and detail pages with notice component support ([8e96c44](https://github.com/ghiyatsa/ruangbacainformatika/commit/8e96c44899f121fb2c7a2b41f33ff63ebf879461))
* scaffold core frontend UI components, page layouts, and resource detail features ([275d905](https://github.com/ghiyatsa/ruangbacainformatika/commit/275d9056ffeeaaa1a5696f9717da3c6781c9140d))
* scaffold core library features including catalog management, similarity engine, loan processing, and Filament admin infrastructure ([925b543](https://github.com/ghiyatsa/ruangbacainformatika/commit/925b543da1a6a451b9af2b3ad06103bb3149f31c))
* update tooltip position in Skripsi and Thesis cards to top ([b936c0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/b936c0d43a218169a252a48b9186906a5095cf28))


### Bug Fixes

* add railpack.json with required PHP extensions (intl, zip, exif) ([321e9bd](https://github.com/ghiyatsa/ruangbacainformatika/commit/321e9bdddcd87fdc514c1ee8fbabe7ac4f321569))
* ensure tsconfig.json ends with a newline ([b936c0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/b936c0d43a218169a252a48b9186906a5095cf28))
* format view count in Skripsi and Thesis detail pages ([b936c0d](https://github.com/ghiyatsa/ruangbacainformatika/commit/b936c0d43a218169a252a48b9186906a5095cf28))
* make borrowing restriction scope compatible with sqlite ([efa47ad](https://github.com/ghiyatsa/ruangbacainformatika/commit/efa47adbe25e804f8e41527676bf528092937b83))
* resolve undefined method getDriverName static analysis warning ([e7fa1fa](https://github.com/ghiyatsa/ruangbacainformatika/commit/e7fa1fa40d762453b487c4b4d7ec6505fccec337))
* update TypeScript configuration to ignore deprecations for version 5.0 and refactor imports in authentication components ([a559f6f](https://github.com/ghiyatsa/ruangbacainformatika/commit/a559f6f9b67d0ac38379c1fe6c97b9c53e8fb3f0))

## Changelog
