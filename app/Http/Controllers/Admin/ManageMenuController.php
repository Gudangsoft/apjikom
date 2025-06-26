<?php

namespace App\Http\Controllers\Admin;

use App\Enum\LogAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\Asosiasi;
use App\Models\Menu as MenuModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ManageMenuController extends AdminRoot
{

    public function create(Asosiasi $asosiasi,Request $request)
    {

        $asosiasi->hasAdmin($request->user());

        return view('admin.menu-builder')->with('menu',$this->menu())->with('asosiasi',$asosiasi);
    }

    public function index(Asosiasi $asosiasi,Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        $menu = MenuModel::where('asosiasi_id',$asosiasi->id)
                            ->orderBy('sort_order')
                            ->get();

        $nested = $this->buildTree($menu);

        $flatten = $this->flattenTree($nested);

        return response()->json(['menus'=>$flatten,'nested' => $nested]);    
    }

    private function flattenTree($tree)
    {
        $flat = [];
    
        foreach ($tree as $item) {
            // Clone to avoid modifying the original nested structure
            $copy = clone $item;
    
            // Remove children to keep flat structure
            unset($copy->children);
    
            $flat[] = $copy;
    
            if (!empty($item->children)) {
                $children = $this->flattenTree($item->children);
                $flat = array_merge($flat, $children);
            }
        }
    
        return $flat;
    }
    


    private function buildTree($items, $parentId = null)
    {
        return $items->filter(fn($i) => $i->parent_id === $parentId)
        ->map(function ($item) use ($items) {
            $item->children = $this->buildTree($items, $item->id);
            return $item;
        })->values();
    }

    public function store(Asosiasi $asosiasi,MenuRequest $request)
    {
        $data = $request->validated();

        $asosiasi->hasAdmin($request->user());

        $add = MenuModel::create([
            'asosiasi_id'=>$asosiasi->id,
            ...$data
        ]);

        return response()->noContent($add->exists()?201:200);
    }

    public function update(Asosiasi $asosiasi,MenuModel $menu,MenuRequest $request)
    {
        $data = $request->validated();

        $asosiasi->hasAdmin($request->user());

        $update = $menu->update($data);

        return response()->noContent($update?204:200);
    }

    public function destroy(Asosiasi $asosiasi,MenuModel $menu,Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        $delete = $menu->delete();

        return response()->noContent($delete?204:200);
    }

    public function reorder(Asosiasi $asosiasi, Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        $validated = $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|string|exists:menu,id',
            'order.*.parent_id' => 'nullable|string|exists:menu,id',
            'order.*.sort_order' => 'required|integer',
            'order.*.title' => 'required|string',
        ]);
    
        try {
            DB::beginTransaction();
    
            // Add asosiasi_id and timestamps to each item
            $data = collect($validated['order'])->map(function ($item) use ($asosiasi) {
                return array_merge($item, [
                    'asosiasi_id' => $asosiasi->id,
                    'updated_at' => now(),
                ]);
            })->toArray();

            // Use upsert (insert or update) based on id
            MenuModel::upsert(
                $data,
                ['id'],                 // unique by id
                ['sort_order','updated_at']  // fields to update on conflict
            );

            $asosiasi->logWrite(LogAction::CHANGE_MENU->value,Auth::user());
    
            DB::commit();
    
            return response()->noContent();
        } catch (\Exception $e) {
            DB::rollBack();

            Log::alert($e->getMessage());
    
            return response()->noContent(200);
        }
    }
    
}
