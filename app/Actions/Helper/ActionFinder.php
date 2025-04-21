<?php

namespace App\Actions\Helper;

use App\Models\ActionPermission;
use Exception;
use Illuminate\Support\Arr;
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

    public function to(array $path,array $arguments=[])
    {
        
        $destination = class_basename($path[0]).'@'.$path[1];

        if(request()->user()->hasRole('superuser'))
        {
            return $this->gotoAction($path,$arguments);
        }
        
        $permission = $this->getPermission();

        $allow = in_array($destination,$permission['allow']);

        $denied = in_array($destination,$permission['denied']);

        if($denied || (!$allow && !$denied))
        {
            return throw new Exception("no");
        }

        return $this->gotoAction($path,$arguments);

    }
    protected function gotoAction(array $path,$arguments= [])
    {
        $class = app($path[0]);

        return call_user_func_array([$class,$path[1]],$arguments);
    }

    protected function getPermission()
    {
        $user = request()->user();

        $permission = ActionPermission::where(function($query)use($user){
            $query->whereHas('group',function($q){
                $q->where('name','role');
            })->where('permission_type',$user->role_id);
        })->orWhere(function($query)use($user){
            $query->whereHas('group',function($q){
                $q->where('name','user');
            })->where('permission_type',$user->id);
        })->get();

        $allow = $permission->filter(fn($data)=>$data->grant)
                    ->map(function($e){
                        return json_decode($e['value']);
                    });

        $denied = $permission->filter(fn($data)=>!$data->grant)
                    ->map(function($e){
                        return json_decode($e['value']);
                    });

        return [
            'allow'=>Arr::flatten($allow),
            'denied'=>Arr::flatten($denied)
        ];

    }

}