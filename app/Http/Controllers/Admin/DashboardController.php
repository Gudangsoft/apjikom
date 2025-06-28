<?php

namespace App\Http\Controllers\Admin;

use App\Enum\SemproJenis;
use App\Models\Account;
use App\Models\ActivityRecord;
use App\Models\Asosiasi;
use App\Models\MemberAsosiasi;
use App\Models\Peserta;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends AdminRoot
{
    public function create(Request $request)
    {
        $memberCount = MemberAsosiasi::activeMember()->count();
        $seminarProsidingCount = Sempro::active()->where('jenis',SemproJenis::PROSIDING->value)->count();
        $seminarSeminarCount = Sempro::active()->where('jenis',SemproJenis::SEMINAR->value)->count();
        $paidPayment = Peserta::paymentPaid()
                        ->selectRaw('COUNT(*) as count, SUM(amount) as sum')
                        ->first();
        $pendingPayment = Peserta::paymentPending()
                        ->selectRaw('COUNT(*) as count,SUM(amount) as sum')
                        ->first();

        /** @var \Illuminate\Pagination\LengthAwarePaginator $activities */
        $activities = ActivityRecord::dashboardAdmin()
                        ->latest()
                        ->paginate(100);

        $activities->load(['subject','actor']);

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

            if($data->subject instanceof User || $data->subject instanceof Account)
            {
                $data->activity = [
                    'action'=>$data->action,
                    'type'=>'initiator',
                    'name'=>$data->subject->name,
                    'avatar'=>$data->subject->avatar,
                    'at'=>$data->created_at->diffForHUmans()
                ];
            }

            /** Actor */

            $data->initiator = [
                'name'=>$data->actor->name,
                'avatar'=>$data->actor->avatar,
            ];

            return $data;
        });

        $resume = [
            'counter'=>[
                'member'=>$memberCount,
                'sempro'=>[
                    'seminar'=>$seminarSeminarCount,
                    'prosiding'=>$seminarProsidingCount,
                ],
                'payment_paid'=>['count'=>$paidPayment->count,'sum'=>$paidPayment->sum],
                'payment_pending'=>['count'=>$pendingPayment->count,'sum'=>$pendingPayment->sum]
            ],
            'activities'=>$activities
        ];

        return view('admin.dashboard',compact('resume'))->with('menu',$this->menu());
    }
}
