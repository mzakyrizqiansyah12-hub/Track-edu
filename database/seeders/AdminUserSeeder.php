<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::FirstOrCreate(
            [
                'email' => 'admin@edutrack.com'
            ],
            [
                'name'=> 'admin EduTrack',                
                'password'=> Hash::make('12345678'),
                'role'=> 'admin',
                'email_verified_at'=>now()
            ]
            );
    }
}
