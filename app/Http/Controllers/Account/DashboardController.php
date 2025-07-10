<?php

namespace App\Http\Controllers\Account;

use App\Http\Requests\FilterRequest;
use App\Models\Asosiasi;
use App\Models\MemberActivity;
use App\Models\Sempro;
use Illuminate\Http\Request;

class DashboardController extends AccountRoot
{
    public function create(FilterRequest $request)
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $activities */
        $activities = MemberActivity::with(['subject','account'=>fn($q)=>$q->select(['id','name','avatar'])])
                                ->latest()
                                ->paginate(10);

        $activities->getCollection()->transform(function($data){
            if($data->subject instanceof Asosiasi)
            {
                $data->activity = [
                    'action'=>$data->action,
                    'type'=>'asosiasi',
                    'name'=>$data->subject->nama,
                    'logo'=>$data->subject->logo,
                    'at'=>$data->created_at->diffForHumans()
                ];
            }

            if($data->subject instanceof Sempro)
            {
                $data->activity = [
                    'action'=>$data->action,
                    'type'=>'sempro',
                    'judul'=>$data->subject->judul,
                    'brosur'=>$data->subject->brosur,
                    'member'=>$data->subject->member,
                    'non_member'=>$data->subject->non_member,
                    'tgl_buka'=>$data->subject->openDate,
                    'tgl_selesai'=>$data->subject->closeDate,
                    'at'=>$data->created_at->diffForHumans()
                ];
            }
            return $data;
        });

        /** Collect data */

        $newUser=false;

        if($request->session()->exists('newUser'))
        {
            $newUser=true;
            $request->session()->forget('newUser');
        }

        $collections=[
            'activities'=>$activities,
            'newUser'=>$newUser
        ];

        return view('account.dashboard',compact('collections'))->with('menu',$this->menu());
    }
}
