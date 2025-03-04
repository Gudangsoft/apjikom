<?php

namespace App\Actions\Helper;

use Illuminate\Support\Facades\File;
use ReflectionClass;
use ReflectionMethod;

class ActionFinder{

    public function list(){
    
       $files = File::files(app_path('Actions/Executors'));

       $classes = [];

       foreach($files as $file){

            $data = $this->getFilenameFromFile($file->getRealPath());

            if(!is_null($data)){
                array_push($classes,$data);
            }
       }

       $actions = [];

       foreach($classes as $class){
            if($class && class_exists($class)){
                $reflection = new ReflectionClass($class);
                foreach($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method){
                    if(!str_starts_with($method->name,'__'))
                    {
                        array_push($actions,$reflection->getShortName().'@'.$method->getName());
                    }
                }
            }
       }

       return $actions;
    }

    protected function getFilenameFromFile($filePath){

        $contents = file_get_contents($filePath);
        
        preg_match('/namespace\s+([^;]+);/', $contents, $namespaceMatch);
        
        $namespace = $namespaceMatch[1] ?? '';
        
        preg_match('/class\s+(\w+)/', $contents, $classMatch);

        $className = $classMatch[1] ?? null;
        
        if ($className) {

            return $namespace ? "$namespace\\$className" : $className;
            
        }
        
        return null;
    }


}