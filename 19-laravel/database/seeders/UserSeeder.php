<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        # ORM Eloquent (Recomended)
        $user = new User();
        $user->document = 751123120;
        $user->fullname = 'Jhon Wick';
        $user->gender = 'Male';
        $user->birthdate = '1984-10-11';
        $user->phone = '3101231200';
        $user->email = 'johnw@gmail.com';
        $user->password = bcrypt('admin');
        $user->role = 'Administrator';
        $user->save();

        # Array
        DB::table('users')->insert([
            "document" => 7511231201,
            "fullname" => 'Lara Croft',
            "gender" => 'Female',
            "birthdate" => '1988-08-05',
            "phone" => '3101231211',
            "email" => 'larac@gmail.com',
            "password" => bcrypt('12345'),
            "created_at" => now(),
            "updated_at" => now(),
        ]);
    }
}