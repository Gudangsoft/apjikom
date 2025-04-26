<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipeAsosiasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tipe_asosiasi')->insert([
            ['id'=>(string)Str::ulid(),'nama'=>'Asosiasi - Sebagai anggota konsorsium'],
            ['id'=>(string)Str::ulid(),'nama'=>'Khusus -  Pembuatan halaman khusus seminar / profile web'],
        ]);
    }
}
