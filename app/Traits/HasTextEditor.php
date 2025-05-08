<?php

namespace App\Traits;

use App\Models\Image;
use Illuminate\Support\Facades\Auth;

trait HasTextEditor{

    public function checkImageDeskripsi(array $links)
    {
        $images = $this->image()->select(['id','path'])->where('category','deskripsi')->get();
        
        if($images->count())
        {
            $path = $images->pluck('path')->toArray();

            $foundMissing =$this->findMissingImage($links,$path);
                    
            if($foundMissing)
            {
                $id = $images->filter(function($data)use($foundMissing){
                        return in_array($data['path'],$foundMissing);
                })->pluck('id')->toArray();

                $this->image()->whereIn('id',$id)->delete();

                Image::disk()->delete($foundMissing);
            } 

            $foundMatch = $this->findMatchImage($links,$path);

            if(!$foundMatch)
            {
                $this->deleteImageIfExists();
            }            
        }
    }

    protected function findMatchImage(array $links,array $images)
    {
        $lists = array_map(fn($image) => "/assets/".$image,$images);

        $matches = array_filter($links, function($link) use ($lists) {
            $path = parse_url($link, PHP_URL_PATH);
            return in_array($path, $lists);
        });

        if ($matches) {
            $matchedPaths = array_map(fn($link) => parse_url($link, PHP_URL_PATH), $matches);
            
            return array_map(fn($path) => preg_replace('/^\/assets\//', '', $path), $matchedPaths);
        }

    }

    public function deleteImageIfExists()
    {
        $images = $this->image()->select(['id','path'])->where('category','deskripsi')->get();
        
        if($images->count())
        {
            $id = $images->pluck('id')->toArray();

            $this->image()->whereIn('id',$id)->delete();

            $images->map(function($data){
                Image::disk()->delete($data['path']);
            });
        }
    }

    protected function findMissingImage(array $links,array $images):array
    {
        $lists = array_map(fn($image) => "/assets/".$image,$images);
        
        $matches = array_filter($links, function($link) use ($lists) {
            $path = parse_url($link, PHP_URL_PATH);
            return in_array($path, $lists);
        });
        
        if ($matches) {
            $matchedPaths = array_map(fn($link) => parse_url($link, PHP_URL_PATH), $matches);
            $notMatched = array_diff($lists, $matchedPaths);
            
            return array_map(fn($path) => preg_replace('/^\/assets\//', '', $path), $notMatched);
        }
        
        return [];   
    }

    public function savedImageEditor($path,?string $category=null)
    {
        $data = [
            'path'=>$path,
        ];

        if($category)
        {
            $data['category']=$category;
        }

        $this->image()->create($data);

        return $this;
    }
}