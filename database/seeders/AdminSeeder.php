<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'bedrees0202@gmail.com'],
            [
                'name'         => 'Bedrees Admin',
                'phone_number' => '08137601713',
                'email'        => 'bedrees0202@gmail.com',
                'address'      => 'No. A3 Filin Ball Market',
                'next_of_kin'  => 'N/A',
                'password'     => Hash::make('Admin@Bedrees2024'),
                'is_admin'     => true,
                'status'       => 'active',
            ]
        );

        $this->command->info('Admin user created: bedrees0202@gmail.com / Admin@Bedrees2024');
        $this->command->warn('⚠️  IMPORTANT: Change the admin password after first login!');
    }
}
