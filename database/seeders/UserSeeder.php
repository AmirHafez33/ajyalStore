<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'amir Fouda',
            'email'=>'amir@mail.com',
            'password'=>Hash::make('password'),
            'phone'=>'01212148871',
        ]);
        
        DB::table('users')->insert([
            'name'=>'Fouda',
            'email'=>'Fouda@mail.com',
            'password'=>Hash::make('password'),
            'phone'=>'01212148872',
        ]);
    }
}
