<?php

namespace App\Models;

trait HasActionablePermission {

    public function getId()
    {
        return $this->id;
    }

}