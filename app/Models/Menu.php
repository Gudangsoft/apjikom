<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Traits\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Menu extends Model implements ActivityRecordable
{
    use HasUlids,HasActivityRecord;
    
    protected $table = 'menu';

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    protected static $logEvents = ['created','updated','deleted'];

    /** Relationship */

    public function log():MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function children():HasMany
    {
        return $this->hasMany(Menu::class,'parent_id')->orderBy('sort_order');
    }

    /** Functions */

    public function logPath(): string
    {
        return storage_path('app/logs/'.$this->storagePath().'/laravel.log');
    }

    public function storagePage()
    {
        return 'menu'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function getMenuAsosiasi(Asosiasi $asosiasi)
    {
        $menu = $this->where('asosiasi_id',$asosiasi->id)
                        ->orderBy('sort_order')
                        ->get();
        
        return $this->buildTree($menu);
    }

    private function buildTree($items, $parentId = null)
    {
        return $items->filter(fn($i) => $i->parent_id === $parentId)
        ->map(function ($item) use ($items) {
            $item->children = $this->buildTree($items, $item->id);
            return $item;
        })->values();
    }

}
