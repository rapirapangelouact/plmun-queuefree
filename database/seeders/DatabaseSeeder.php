<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // The two offices
        $registrar = Service::create(['name' => 'Registrar', 'code' => 'R']);
        $cashier   = Service::create(['name' => 'Cashier',   'code' => 'C']);

        // Admin account
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@plmun.edu.ph',
            'password' => Hash::make('adminpassword'),
            'role'     => 'admin',
        ]);

        // Sample staff accounts
        User::create([
            'name'        => 'Registrar Staff',
            'email'       => 'registrar@plmun.edu.ph',
            'password'    => Hash::make('password'),
            'role'        => 'staff',
            'window_name' => 'Registrar Window 1',
            'service_id'  => $registrar->id,
        ]);

        User::create([
            'name'        => 'Cashier Staff',
            'email'       => 'cashier@plmun.edu.ph',
            'password'    => Hash::make('password'),
            'role'        => 'staff',
            'window_name' => 'Cashier Window 1',
            'service_id'  => $cashier->id,
        ]);
    }
}
