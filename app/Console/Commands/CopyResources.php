<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use FilesystemIterator;
use Illuminate\Support\Facades\File;


class CopyResources extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'copy';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy Resources init to asset';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $copy = $this->copyFolder(
            storage_path('app/init'),
            storage_path('app/assets')
        );

        $this->info($copy);

        return 0;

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
