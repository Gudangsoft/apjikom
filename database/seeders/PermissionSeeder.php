<?php

namespace Database\Seeders;

use App\Models\GroupPermission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('group_permissions')->insert([
        //     ['name'=>'role'],
        //     ['name'=>'user']
        // ]);

        GroupPermission::create([
            'name'=>'role'
        ]);
        GroupPermission::create([
            'name'=>'user'
        ]);
    }
}
