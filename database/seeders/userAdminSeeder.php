<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class userAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('users')->insert([
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'email' => 'admin@procure.com',
            'password' => Hash::make('qwer1234'),
            'job_title' => 'Admin',
            'company_name' => 'Procure Circular',
            'country' => 'UK',
            'city' => 'Lodon',
            'country_code' => '+44',
            'phone' => '1234567890',
            'role' => 'super_admin',
            'is_email_verify' => true,
            'is_active' => 1,
            'agreed_to_terms' => true,
            'agreed_to_marketing' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'first_name' => 'Nikhil',
            'last_name' => 'Jangid',
            'email' => 'Nikhil@yopmail.com',
            'password' => Hash::make('qwer1234'),
            'job_title' => 'Admin',
            'company_name' => 'Procure Circular',
            'country' => 'UK',
            'city' => 'Lodon',
            'country_code' => '+44',
            'phone' => '1234567890',
            'role' => 'both',
            'is_email_verify' => true,
            'is_active' => 1,
            'agreed_to_terms' => true,
            'agreed_to_marketing' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
