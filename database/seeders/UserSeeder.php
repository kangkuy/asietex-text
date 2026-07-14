<?php

namespace Database\Seeders;

use App\Models\User;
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
        $roles = ['Super Admin'];
        $user = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'roles' => '0'
            ]
        ];

        foreach ($user as $item) {
            $data       = new User();
            $data->name = $item['name'];
            $data->email = $item['email'];
            $data->password = Hash::make('1234');
            $data->save();

            $data->syncRoles($roles[$item['roles']]);
        }
    }
}
