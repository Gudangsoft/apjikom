<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use FilesystemIterator;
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
    protected $signature = 'startup {key?}';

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
        $seeder->call(DatabaseSeeder::class);

        $user->create([
            "name"=>"Superuser",
            "username"=>"superuser",
            "role_id"=>$role->typeRole('superuser')->id,
            "password"=>Hash::make('superuser')
        ]);

        if($this->argument('key')!=='dev')
        {
            $this->copyFolder(
                storage_path('app/init'),
                storage_path('app/assets')
            );
        }

    }

    function copyFolder($source, $destination)
    {
        if (!File::exists($source)) {
            return "Source folder does not exist!";
        }
        
        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0777, true, true);
        }
        
        $iterator = new FilesystemIterator($source, FilesystemIterator::SKIP_DOTS);
        
        foreach ($iterator as $file) {
            $targetPath = str_replace($source, $destination, $file->getPathname());
            
            if ($file->isDir()) {
                File::ensureDirectoryExists($targetPath);
                File::copyDirectory($file->getPathname(), $targetPath);
            } else {
                // Skip hidden files (starting with ".")
                if ($file->getFilename()[0] !== '.') {
                    File::copy($file->getPathname(), $targetPath);
                }
            }
        }
        
        return "Files copied successfully!";
    }
}
