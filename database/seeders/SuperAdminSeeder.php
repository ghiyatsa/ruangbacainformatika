<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::query()->firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        $name = (string) config('app.super_admin.name');
        $email = Str::lower((string) config('app.super_admin.email'));
        $whatsapp = (string) config('app.super_admin.whatsapp');
        $address = (string) config('app.super_admin.address');

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->command?->warn('APP_SUPER_ADMIN_EMAIL kosong/tidak valid; seeder super admin dilewati.');

            return;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'auth_provider' => 'google',
                'is_approved' => true,
                'whatsapp' => filled($whatsapp) ? $whatsapp : null,
                'address' => filled($address) ? $address : null,
                'profile_completed_at' => now(),
            ]
        );

        $user->forceFill([
            'whatsapp_verified_at' => now(),
        ])->saveQuietly();

        $user->assignRole($role);
    }
}
