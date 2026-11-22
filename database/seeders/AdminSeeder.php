<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@ucc.edu.jm',
        ]);

        // Only create the administrator if the account does not exist.
        if (!$admin->exists) {

            $password = env('ADMIN_PASSWORD');

            if (empty($password)) {
                throw new RuntimeException(
                    'ADMIN_PASSWORD must be configured in the .env file before creating an administrator.'
                );
            }

            $admin->name = 'Portal Administrator';
            $admin->password = Hash::make($password);
            $admin->is_admin = true;

            $admin->save();
        }
    }
}
