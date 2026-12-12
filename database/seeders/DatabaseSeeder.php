<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@gadgetbalance.test'],
            [
                'name' => 'Admin Gadget Balance',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'nurse@gadgetbalance.test'],
            [
                'name' => 'Perawat Uji Coba',
                'password' => Hash::make('password'),
                'role' => 'nurse',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'farmasi@gadgetbalance.test'],
            [
                'name' => 'Petugas Farmasi',
                'password' => Hash::make('password'),
                'role' => 'pharmacy',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'ars@gadgetbalance.test'],
            [
                'name' => 'Petugas ARS',
                'password' => Hash::make('password'),
                'role' => 'ars',
            ]
        );

        $parent = User::query()->updateOrCreate(
            ['email' => 'parent@gadgetbalance.test'],
            [
                'name' => 'Orang Tua Uji Coba',
                'password' => Hash::make('password'),
                'role' => 'parent',
            ]
        );

        Patient::query()->updateOrCreate(
            ['patient_code' => 'GB-001'],
            [
                'pseudonym' => 'Anak A',
                'age' => 4,
                'parent_id' => $parent->id,
            ]
        );
    }
}
