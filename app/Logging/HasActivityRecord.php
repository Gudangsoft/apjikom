<?php

namespace App\Logging;

use App\Contracts\HasActivityRecordInterface;
use App\Exceptions\DevException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 *  - must implements HasActivityRecordInterface
 *  - must have protected static array $logEvents
 * 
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
        if(!in_array(HasActivityRecordInterface::class,$implementation))
        {
            throw new DevException(__CLASS__.__METHOD__);
        }
    }

    protected static function getActivityEvents()
    {
        return property_exists(static::class,'logEvents') ? static::$logEvents : [];
    }

}