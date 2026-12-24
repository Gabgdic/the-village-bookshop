<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use InvalidArgumentException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('admin.name');
        $email = config('admin.email');
        $password = config('admin.password');

        if (! \is_string($name) || trim($name) === '' || \strlen($name) > 255) {
            throw new InvalidArgumentException('ADMIN_NAME must contain between 1 and 255 characters.');
        }

        if (! \is_string($email) || \filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Set ADMIN_EMAIL to a valid email address before seeding.');
        }

        if (! \is_string($password) || \strlen($password) < 12) {
            throw new InvalidArgumentException('Set ADMIN_PASSWORD to a value at least 12 characters long before seeding.');
        }

        $email = Str::lower(trim($email));
        $user = User::firstOrNew(['email' => $email]);

        $user->forceFill([
            'name' => trim($name),
            'email' => $email,
            'password' => $password,
            'email_verified_at' => now(),
            'role' => User::ROLE_ADMIN,
        ])->save();
    }
}
