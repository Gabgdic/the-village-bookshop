<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeUserAdmin extends Command
{
    protected $signature = 'users:make-admin {email : Email address of the existing user}';

    protected $description = 'Grant admin access to an existing user';

    public function handle(): int
    {
        $email = Str::lower($this->argument('email'));
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("No user found with email [{$email}].");

            return self::FAILURE;
        }

        if (! $user->isAdmin()) {
            $user->forceFill(['role' => User::ROLE_ADMIN])->save();
        }

        $this->info("{$user->email} now has admin access.");

        return self::SUCCESS;
    }
}
