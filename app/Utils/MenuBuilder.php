<?php

namespace App\Utils;

class MenuBuilder{

    protected $lists=[];

    public function getList(){

        return $this->lists;

    }

    public function simpleMenu(string $url,string $text){
        
        array_push($this->lists,['url'=>$url,'text'=>$text]);

        return $this;

    }

    public function iconMenu(string $icon,string $url,string $text){

        array_push($this->lists,['icon'=>$icon,'url'=>$url,'text'=>$text]);

        return $this;
    }

    public function iconDropdownMenu(string $icon,string $title,callable $callback)
    {
        $dropdown = new self;

        $callback($dropdown);

        $this->lists[]=[
            'type'=>'dropdown_menu',
            'title'=>$title,
            'icon'=>$icon,
            'lists'=>$dropdown->getList()
        ];

        return $this;
    }

    public function simpleDropdownMenu(string $title,callable $callback)
    {
        $dropdown = new self;

        $callback($dropdown);

        $this->lists[]=[
            'type'=>'dropdown',
            'title'=>$title,
            'lists'=>$dropdown->getList()
        ];

        return $this;
    }

    public function createMenu()
    {
        return $this;
    }

    public function type(array $item,$type)
    {
        return array_key_exists('type',$item) && $item['type']==$type;
    }
}