<?php

namespace App\Actions;

use Exception;

class Executor{

    protected $found = false;

    public function __construct()
    {
        $this->cekPermision();
    }

    protected function cekPermision(){

        // if(!$this->found){

        //     return throw new Exception("no");
            
        // }
    }

}