<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoleUser;
class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        RoleUser::create([
            'id_role' => '1',
            'id_usr' => '1',
            'created_at' => now('Asia/Jakarta'),
        ]);

        RoleUser::create([
            'id_role' => '2',
            'id_usr' => '2',
            'created_at' => now('Asia/Jakarta'),
        ]);
    }
}
