<?php

namespace App\Console\Commands;

use App\Actions\Helper\ActionFinder;
use Illuminate\Console\Command;

class ActionList extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'action:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List Action yang tersedia';

    /**
     * Execute the console command.
     */
    public function handle(ActionFinder $finder)
    {
        print_r($finder->list());
    }


    

    
}
