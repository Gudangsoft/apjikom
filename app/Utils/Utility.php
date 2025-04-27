<?php

namespace App\Utils;

class Utility{

    public function defaultFormLength()
    {
        return ['min:3','max:255'];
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