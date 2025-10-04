<?php

namespace Database\Seeders;

use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            'name'=>'admin',
            'email'=>'admin@admin.com',
            'password'=>Hash::make('1234'),
        ]);
        $user->assignRole('admin');
        $user->notify(new WelcomeUser($user->name));
        User::factory(5)->create();
    }
}
