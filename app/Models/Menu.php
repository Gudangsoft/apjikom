<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{

    use HasUlids;
    
    protected $table = 'menu';

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function children()
    {
        return $this->hasMany(Menu::class,'parent_id')->orderBy('sort_order');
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
