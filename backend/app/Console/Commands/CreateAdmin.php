<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create the dashboard account, or reset its password';

    public function handle(): int
    {
        $email = Str::lower(text('Email', required: true, validate: ['email' => 'email|max:150']));
        $password = password('Password (8 characters or more)', required: true, validate: ['password' => 'min:8']);

        // The typed password is invisible, so a slip or a wrong keyboard language would lock the owner out.
        if (password('Repeat the password', required: true) !== $password) {
            $this->error('The two passwords do not match. Nothing was changed.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);

        $user->forceFill(['name' => $user->name ?? 'Admin', 'password' => $password, 'role' => 'admin'])->save();
        $this->info('Done. Sign in at '.route('login'));

        return self::SUCCESS;
    }
}
