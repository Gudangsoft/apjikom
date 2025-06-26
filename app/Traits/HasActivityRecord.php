<?php

namespace App\Traits;

use App\Contracts\ActivityRecordable;
use Illuminate\Contracts\Auth\Authenticatable;
use App\Exceptions\DevException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 *  - must implements App\Contracts\ActivityRecordable
 *  - must have protected static array $logEvents
 *  - must have logPath()
 *  - must have log():MorphMany
 */

 /**
 * @property static $logEvents
 */

trait HasActivityRecord {

    public static function bootHasActivityRecord()
    {
        foreach(static::getActivityEvents() as $event)
        {
            static::$event(function($model)use($event){

                static::isLogable(class_implements($model));

                $model->logWrite($event,Auth::user());

            });
        }
    }

    public function logWrite(string $action,?Authenticatable $user=null)
    {
        $actionActor = [
            'action'=>$action,
            'actor_type'=>$user? get_class($user) : 'system',
            'actor_id'=>$user? $user->id : 'system',
        ];

        $this->logToDatabase(...$actionActor);

        $this->logToFile(...$actionActor);
    }

    public function logWriteContext(string $action,array $context,?Authenticatable $user=null)
    {
        $actionActor = [
            'action'=>$action,
            'actor_type'=>$user? get_class($user) : 'system',
            'actor_id'=>$user? $user->id : 'system',
            'context'=>$context
        ];

        $this->logToDatabase(...$actionActor);

        $this->logToFile(...$actionActor);
    }

    protected function channelsName()
    {
        $channel = 'activity.'.$this->id;

        config([
            'logging.channels.'.$channel=>[
                'driver'=>'daily',
                'path'=>$this->logPath(),
                'days'=>0,
                'replace_placeholders'=>true
                ]
            ]);

        return $channel;
    }

    public function logToFile(string $action,string $actor_type,string $actor_id,?array $context=null)
    {
        if(!config('settings.activity_log'))return;
        
        $content = $this->getDirty();
        
        $actor = [
            'action'=>$action,
            'actor_type'=>$actor_type,
            'actor_id'=>$actor_id
        ];
        
        $data = [
            compact('actor')
        ];
        
        if($content)
        {
            array_push($data,['content'=>$content]);
        }
        
        if($context)
        {
            array_push($data,['context'=>$context]);
        }
        
        Log::channel($this->channelsName())->info($action,$data);
    }

    public function logToDatabase(string $action,string $actor_type,string $actor_id,?array $context=null)
    {
        $data = [
            'action'=>$action,
            'actor_type'=>$actor_type,
            'actor_id'=>$actor_id
        ];

        $content = array_keys($this->getDirty());

        if($content)
        {
            $data['context']=json_encode(['content'=>$content]);
        }

        if($context)
        {
            $contexts = $context;

            if($content)
            {
                $contexts['content']=$content;
            }

            $data['context']=json_encode($contexts);
        }

        $this->log()->create($data);
    }

    public function customDirty($data)
    {
        return ['content'=>array_keys($data)];
    }

    protected static function isLogable($implementation)
    {
        if(!in_array(ActivityRecordable::class,$implementation))
        {
            throw new DevException(__CLASS__.__METHOD__);
        }
    }

    protected static function getActivityEvents()
    {
        return property_exists(static::class,'logEvents') ? static::$logEvents : [];
    }

}