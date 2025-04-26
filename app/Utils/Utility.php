<?php

namespace App\Utils;

class Utility{

    public function defaultFormLength()
    {
        return ['min:3','max:255'];
    }

    public function arrayReplaceKey($array,$oldKey,$newKey):array
    {
        if(!array_key_exists($oldKey,$array))
        {
            return $array;
        }

        $keys = array_keys($array);
        $index = array_search($oldKey, $keys);
        $keys[$index] = $newKey;
    
        return array_combine($keys, array_values($array));
    }

    public function imageThumbnail($image)
    {
        $imageTool = new ImageTool;

        return $imageTool->cropThumbnail($image);
    }

    public function imageResizeWidth($image,$size):bool|string
    {
        $imageTool = new ImageTool;

        return $imageTool->resizeWidth($image,$size);
    }

}