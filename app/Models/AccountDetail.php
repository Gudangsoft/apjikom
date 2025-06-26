<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Enum\LogAction;
use App\Facades\Utils;
use App\Traits\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

class AccountDetail extends Model implements ActivityRecordable
{
    use HasUlids,HasActivityRecord;

    protected $table = 'account_detail';

    protected $guarded = [];

    protected $hidden = [
        'id',
        'created_at',
        'updated_at'
    ];

    protected static $logEvents = ['updated'];

    protected static function booted():void
    {
        static::creating(function($data){
            $data->kode = Utils::codeGenerator('ACC');
        });

        static::updated(function($model){

            /** @var App\Models\Account $account */
            $account = Auth::user();

            $account->logWriteContext(LogAction::UPDATE_DETAIL_ACCOUNT->value,$model->customDirty($model->getDirty()),$account);
        });
    }

    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    /** Function */

    public function logPath():string
    {
        $path = "account_detail".DIRECTORY_SEPARATOR.$this->id;

        return storage_path('app/logs/'.$path.'/laravel.log');
    }

    public function storagePath():string
    {
        return 'account_detail'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function completingProfile(array $data)
    {
       return $this->updateOrCreate($data);
    }
}
