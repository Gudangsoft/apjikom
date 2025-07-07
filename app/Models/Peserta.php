<?php

namespace App\Models;

use App\Enum\ActivityMember;
use App\Enum\LogAction;
use App\Enum\PesertaStatus;
use App\Facades\Utils;
use App\Traits\HasPicture;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Peserta extends Model
{
    use HasUlids,HasFactory,HasPicture;

    protected $table = 'peserta';

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
        'approve_by',
        'absensi'
    ];

    /** Relationship */

    public function sempro():BelongsTo
    {
        return $this->belongsTo(Sempro::class);
    }
    public function account():BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function absensiPeserta():BelongsTo
    {
        return $this->belongsTo(PesertaAbsensi::class,'account_id','account_id')
                ->whereColumn('peserta_absensi.sempro_id', 'peserta.sempro_id');
    }

    public function absenList():HasMany
    {
        return $this->hasMany(PesertaAbsensi::class,'account_id','account_id');
    }

    /** Scope query */

    public function scopePaymentPaid($query)
    {
        return $query->whereNotNull('payment_validate_at');
    }

    public function scopePaymentPending($query)
    {
        return $query->whereNull('payment_validate_at');
    }

    public function scopeManageByAdmin($query,$user,$request)
    {
        if($user->super())
        {
            if($request->filled('asosiasi_id'))
            {
                $query->whereHas('sempro',function($q)use($request){
                    $q->where('asosiasi_id',$request->validated('asosiasi_id'));
                });
            }
        }else
        {
            $allowed = $user->asosiasi->pluck('id')->toArray();

            $query->whereHas('sempro',function($q)use($request,$allowed){
                
                if($request->filled('asosiasi_id'))
                {
                    if(in_array($request->validated('asosiasi_id'),$allowed))
                    {
                        $q->where('asosiasi_id',$request->validated('asosiasi_id'));
                    }else
                    {
                        $q->whereRaw('0=1');
                    }
                    
                }else
                {
                    $q->whereIn('asosiasi_id',$allowed);

                }
            });
        }
    }

    public function scopeSearch($query,$key)
    {
        return $query->whereHas('account',function($q)use($key){
            $q->where('name','like','%'.$key.'%');
        });
    }

    public function scopePesertaStatus($query,$status)
    {
      return match($status)
        {
            PesertaStatus::WAITING_PAYMENT->value=>$query->whereNull('payment_at'),
            PesertaStatus::PAYMENT_VERIFICATION->value=>$query->whereNotNull('payment_at')
                                                                ->whereNull('payment_validate_at'),
            PesertaStatus::VERIFIED->value=>$query->whereNotNull('payment_validate_at')
                                                    ->whereNotNull('approve_by'),
            default=>$query
        };
    }

    /** functions */

    public function verify(Sempro $sempro,Account $account)
    {
        $update = $this->update([
            'payment_validate_at'=>now(),
            'approve_by'=>Auth::user()->id
        ]);

        if($update)
        {
            $context = ['approve_by'=>Auth::user()->id];

            $sempro->logWriteContext(ActivityMember::JOIN_SEMPRO->value,$context,$account);

            $sempro->memberActivity()
                    ->create([
                        'action'=>ActivityMember::JOIN_SEMPRO->value,
                        'account_id'=>$account->id,
                        'context'=>json_encode($context)
                    ]);
        }

        return $update;
    }

    public function updateProofPayment($data,Sempro $sempro)
    {
        $savedDocument = $this->updatePicture($data['image'],'sempro.payment',['preview']);

        if(!$savedDocument->exists)return null;

        $preview = Utils::imagePreview($data['image']->getRealPath(),600);

        $savedPreview = Utils::saveGraphicToAsset($preview,$this->storagePath(),Image::setPreview($data['image']->hashName()));

        $dataUpdate = [
            'payment_document'=>$savedDocument->url,
            'payment_at'=>now()
        ];

        if(isset($data['payment_detail']))
        {
            $dataUpdate['payment_detail']=$data['payment_detail'];
        }

        $savedData = $this->update($dataUpdate);

        if($savedData)
        {
            $sempro->logWrite(LogAction::PROOF_PAYMENT_SEMPRO->value,Auth::user());
        }

        return $savedData && $savedPreview ? $savedDocument->url :null;

    }

    public function storagePath()
    {
        return 'peserta'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function statusKepesertaan()
    {
        if(is_null($this->payment_at))
        {
            return PesertaStatus::WAITING_PAYMENT;
        }
        
        if($this->payment_at && $this->payment_validate_at && $this->approve_by)
        {
            return PesertaStatus::VERIFIED;
        }

        if($this->payment_at)
        {
            return PesertaStatus::PAYMENT_VERIFICATION;
        }
    }

}
