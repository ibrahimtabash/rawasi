<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('rawasi:admin {email : Email of an existing user} {--revoke : Remove admin access instead}')]
#[Description('Grant (or revoke) Rawasi dashboard access for a user')]
class MakeAdmin extends Command
{
    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No user found with that email. Register the account first.');

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => ! $this->option('revoke')])->save();

        $this->info($this->option('revoke')
            ? "Admin access revoked for {$user->email}."
            : "{$user->email} is now a dashboard admin.");

        return self::SUCCESS;
    }
}
