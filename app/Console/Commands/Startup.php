<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class Startup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:startup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Konfigurasi aplikasi';

    /**
     * Execute the console command.
     */
    public function handle(DatabaseSeeder $seeder,User $user,Role $role)
    {
        $seeder->call(RoleSeeder::class);
        $seeder->call(PermissionSeeder::class);

        $user->create([
            "name"=>"Superuser",
            "username"=>"superuser",
            "role_id"=>$role->typeRole('superuser')->id,
            "password"=>Hash::make('superuser')
        ]);

        File::copyDirectory(storage_path('app/init'),storage_path('app/assets'));
    }
}
