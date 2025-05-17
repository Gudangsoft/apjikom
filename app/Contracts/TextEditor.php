<?php
namespace App\Contracts;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface TextEditor{
    public function storagePath();
    public function imageDeskripsi():MorphMany;
    public function checkImageDeskripsi(array $links);
    public function deleteImageIfExists();
    public function savedImageEditor($path);
    public function setEditorStorage();
}