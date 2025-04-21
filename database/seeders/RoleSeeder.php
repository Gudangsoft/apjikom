<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('roles')->insert([
        //     ['name'=>'superuser',],
        //     ['name'=>'admin',],
        //     ['name'=>'peserta',]
        // ]);

        Role::create([
            'name'=>'superuser'
        ]);
        Role::create([
            'name'=>'administrator'
        ]);
        Role::create([
            'name'=>'account'
        ]);
    }
}
