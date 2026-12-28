
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$email || !$password) {
            throw new RuntimeException(
                'ADMIN_EMAIL and ADMIN_PASSWORD must be configured.'
            );
        }

        User::where('role', 'admin')
            ->where('email', '!=', $email)
            ->update(['role' => 'customer']);

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Haya',
                'phone' => null,
                'password' => Hash::make($password),
                'role' => 'admin'
            ]
        );
    }
}
