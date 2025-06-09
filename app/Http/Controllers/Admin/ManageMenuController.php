<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use App\Models\Menu as MenuModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageMenuController extends AdminRoot
{
    public function create()
    {
        return view('admin.menu-builder')->with('menu',$this->menu());
    }

    public function index(Asosiasi $asosiasi)
    {
        $menus = MenuModel::where('asosiasi_id',$asosiasi->id)
                            ->orderBy('sort_order')
                            ->get();

        $nested = $this->buildTree($menus);

        return response()->json(['menus'=>$menus,'nested' => $nested]);    
    }

    private function buildTree($items, $parentId = null)
    {
        return $items->filter(fn($i) => $i->parent_id === $parentId)
        ->map(function ($item) use ($items) {
            $item->children = $this->buildTree($items, $item->id);
            return $item;
        })->values();
    }

    public function store(Asosiasi $asosiasi,Request $request)
    {
        $data = $request->validate([
            'title'=>['required'],
            'link'=>['sometimes','url'],
            'parent_id'=>['nullable','exists:menu,id']
        ]);

        $add = MenuModel::create([
            'asosiasi_id'=>$asosiasi->id,
            ...$data
        ]);

        return response()->noContent($add->exists()?201:200);
    }

    public function reorder(Asosiasi $asosiasi, Request $request)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|string|exists:menu,id',
            'order.*.parent_id' => 'nullable|string|exists:menu,id',
            'order.*.sort_order' => 'required|integer',
            'order.*.title' => 'required|string', // Validate title as required
        ]);

        dump($validated);
    
        try {
            DB::beginTransaction();
    
            // Add asosiasi_id and timestamps to each item
            $data = collect($validated['order'])->map(function ($item) use ($asosiasi) {
                return array_merge($item, [
                    'asosiasi_id' => $asosiasi->id,
                    'updated_at' => now(),
                    // Optional: if you want to update created_at on insert only, leave it
                    // 'created_at' => now(),
                ]);
            })->toArray();
    
            // Use upsert (insert or update) based on id
            MenuModel::upsert(
                $data,
                ['id'],                 // unique by id
                ['parent_id', 'sort_order', 'title', 'updated_at']  // fields to update on conflict
            );
    
            DB::commit();
    
            return response()->json(['message' => 'Menu order updated successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
    
            return response()->json(['message' => 'Failed to update menu order.', 'error' => $e->getMessage()], 500);
        }
    }
    
}
