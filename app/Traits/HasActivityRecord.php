<?php

namespace App\Traits;

use App\Contracts\ActivityRecordable;
use App\Exceptions\DevException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 *  - must implements App\Contracts\ActivityRecordable
 *  - must have protected static array $logEvents
 *  - must have logPath()
 */

 /**
 * @property static $logEvents
 */

trait HasActivityRecord {

    protected static function boot()
    {
        parent::boot();
        
        foreach(static::getActivityEvents() as $event)
        {
            static::$event(function($data)use($event){
                
                static::isLogable(class_implements($data));
                
                $actor = [
                    'action'=>$event,
                    'actor_id'=>Auth::user()?->id ?? 'system',
                    'actor_type'=>Auth::user() ? get_class(Auth::user()) : 'system'
                ];
                
                static::recordDatabase($data,$actor);
                
                static::recordFile($data,$actor);
                
            });
        }
    }

    public static function logCustom($model,$actor,$action,$context=null)
    {
        $data = [
            'action'=>$action,
            'actor_id'=>$actor?->id,
            'actor_type'=>get_class($actor)
        ];

        if($context)
        {
            $data['context']=json_encode($context);
        }
        
        $model->log()->create($data);
        
    }

    protected static function channelsName($data)
    {
        $channel = 'activity.'.$data['id'];

        config([
                'logging.channels.'.$channel=>[
                'driver'=>'daily',
                'path'=>$data->logPath(),
                'days'=>0,
                'replace_placeholders'=>true
            ]
        ]);

        return $channel;
    }

    protected static function recordFile($data,$actor)
    {
        if(!config('settings.activity_log'))return;

        $content = $data->getDirty();

        Log::channel(static::channelsName($data))->info($actor['action'],[compact('content'),compact('actor')]);
    }

    protected static function recordDatabase($data,$actor)
    {
        $data->log()->create($actor);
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