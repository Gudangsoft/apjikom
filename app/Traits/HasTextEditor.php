<?php

namespace App\Traits;

use App\Models\Image;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasTextEditor{

    /** Configure if make dynamic */

    public $categoryImage=Image::TEXTEDITOR;

    protected $editorStorage;

    protected $editorPrefixStorage='assets';

    public function imageDeskripsi():MorphMany
    {
        return $this->morphMany(Image::class,'imageable');
    }

    public function setEditorStorage()
    {
        $this->editorStorage=Image::disk();
    }

    /** -------------------------- */

    public function checkImageDeskripsi(array $links)
    {
        $images = $this->imageDeskripsi()->select(['id','path'])->where('category',$this->categoryImage)->get();

        $this->setEditorStorage();
        
        if($images->count())
        {
            $path = $images->pluck('path')->toArray();

            $foundMissing =$this->findMissingImage($links,$path);
                    
            if($foundMissing)
            {
                $id = $images->filter(function($data)use($foundMissing){
                        return in_array($data['path'],$foundMissing);
                })->pluck('id')->toArray();

                $this->imageDeskripsi()->whereIn('id',$id)->delete();

                $this->editorStorage->delete($foundMissing);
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
        $lists = array_map(fn($image) => DIRECTORY_SEPARATOR.$this->editorPrefixStorage.DIRECTORY_SEPARATOR.$image,$images);

        $matches = array_filter($links, function($link) use ($lists) {
            $path = parse_url($link, PHP_URL_PATH);
            return in_array($path, $lists);
        });

        if ($matches) {
            $matchedPaths = array_map(fn($link) => parse_url($link, PHP_URL_PATH), $matches);
            
            return array_map(fn($path) => preg_replace('/^\/'.preg_quote($this->editorPrefixStorage, '/').'\//','', $path), $matchedPaths);
        }

    }

    public function deleteImageIfExists()
    {
        $this->setEditorStorage();

        $images = $this->imageDeskripsi()->select(['id','path'])->where('category',$this->categoryImage)->get();
        
        if($images->count())
        {
            $id = $images->pluck('id')->toArray();

            $this->imageDeskripsi()->whereIn('id',$id)->delete();

            $images->map(function($data){
                $this->editorStorage->delete($data['path']);
            });
        }
    }

    protected function findMissingImage(array $links,array $images):array
    {
        $lists = array_map(fn($image) => DIRECTORY_SEPARATOR.$this->editorPrefixStorage.DIRECTORY_SEPARATOR.$image,$images);
        
        $matches = array_filter($links, function($link) use ($lists) {
            $path = parse_url($link, PHP_URL_PATH);
            return in_array($path, $lists);
        });
        
        if ($matches) {
            $matchedPaths = array_map(fn($link) => parse_url($link, PHP_URL_PATH), $matches);
            $notMatched = array_diff($lists, $matchedPaths);
            
            return array_map(fn($path) => preg_replace('/^\/'.preg_quote($this->editorPrefixStorage, '/').'\//','', $path), $notMatched);
        }
        
        return [];   
    }

    public function savedImageEditor($path)
    {
        $data = [
            'path'=>$path,
            'category'=>$this->categoryImage
        ];

        $this->imageDeskripsi()->create($data);

        return $this;
    }
}