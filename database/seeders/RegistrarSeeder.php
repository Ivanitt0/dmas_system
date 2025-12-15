<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Registrar;
use Illuminate\Support\Facades\Hash;

class RegistrarSeeder extends Seeder
{
    public function run()
    {
        // Create default registrar user
        Registrar::create([
            'name' => 'Leo Gabriel Villanueva',
            'email' => 'leogab12@psu.edu.ph',
            'role' => 'Faculty',
            'program' => 'IT',
            'password' => Hash::make('leogab123'), // always hash passwords
        ]);
    }
}
