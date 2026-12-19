<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Role::create([
            'role' => 'Super Admin',
            'created_at' => now('Asia/Jakarta'),
        ]);

        Role::create([
            'role' => 'Admin',
            'created_at' => now('Asia/Jakarta'),
        ]);

        Role::create([
            'role' => 'Prodi',
            'created_at' => now('Asia/Jakarta'),
        ]);

        Role::create([
            'role' => 'LPPM',
            'created_at' => now('Asia/Jakarta'),
        ]);

        Role::create([
            'role' => 'Dosen',
            'created_at' => now('Asia/Jakarta'),
        ]);
    }
}
