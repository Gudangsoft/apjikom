<?php

namespace Tests\Feature\Account;

use App\Models\Account;
use App\Models\AccountDetail;
use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ManageProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_akun_lihat_profil()
    {
        $this->markTestSkipped();

        $this->seed();

        $data = [
            'alamat'=>'demak',
            'kontak'=>'081224335',
            'bidang_ilmu'=>'Teknik informatika',
            'url_sinta'=>'http://ejournal.ubharajaya.ac.id',
            'nama_institusi'=>'STEI Bina cipta madani karawang',
            'jenis_institusi'=>'Universitas',
            'email_institusi'=>'email.institusi@institusi.com',
            'alamat_institusi'=>'komplek bizpark karawang',
            'kota_institusi'=>'karawang',
            'negara_institusi'=>'indonesia'
        ];

        $asosiasi1 = Asosiasi::factory()->create();

        $asosiasi2 = Asosiasi::factory()->create();

        $detail = AccountDetail::create($data);

        /** @var App\Models\Account $john **/ 
        $john = Account::factory()->create([
            'account_id'=>$detail->id
        ]);

        $john->asosiasi()->attach([$asosiasi1->id,$asosiasi2->id]);

        /** @var \Illuminate\Contracts\Auth\Authenticatable $john **/ 
        $this->actingAs($john);

        $this->getJson(route('account.profile'))->dump();
        
    }
}
