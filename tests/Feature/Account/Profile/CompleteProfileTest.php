<?php

namespace Tests\Feature\Account\Profile;

use App\Models\Account;
use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CompleteProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_wajib_melengkapi_data_setelah_pendaftaran()
    {
        $this->seed();

        /** @var Account $john */
        $john = Account::factory()->uncomplete()->create([
            'name'=>'john'
        ]);

        $this->actingAs($john,'account');

        $this->getJson(route('account.dashboard'))->assertStatus(403);

    }

    public function test_relasi_antar_asosiasi_dan_account()
    {
        $this->seed();

        $john  = Account::factory()->create([
            'name'=>'john doe'
        ]);

        $iset = Asosiasi::factory()->create([
            'nama'=>'Iset',
            'tipe_asosiasi_id'=>'1'
        ]);

        $john->asosiasi()->attach($iset,[
            'validate_at'=>now()
        ]);

        $this->assertCount(1,$john->with('asosiasi:id,nama')->first()->asosiasi);
        $this->assertCount(1,$iset->with('account:id,name')->first()->account);
    }

    public function test_complete_profile()
    {
        $this->seed();

        /** @var Account $john */
        $john = Account::factory()->uncomplete()->create([
            'name'=>'john'
        ]);

        $this->actingAs($john,'account');

        $data = [
            'nama'=>'john',
            'alamat'=>'demak',
            'kontak'=>'081224335',
            'bidang_ilmu'=>'Teknik informatika',
            'member'=>true,
            'url_sinta'=>'http://ejournal.ubharajaya.ac.id',
            'nama_institusi'=>'STEI Bina cipta madani karawang',
            'jenis_institusi'=>'Universitas',
            'email_institusi'=>'email.institusi@institusi.com',
            'alamat_institusi'=>'komplek bizpark karawang',
            'kota_institusi'=>'karawang',
            'negara_institusi'=>'indonesia'
        ];

        $this->postJson(route('account.completing-profile'),$data)->assertStatus(204);

        unset($data['member']);
        unset($data['nama']);

        $this->assertDatabaseHas('account_detail',$data);

        $this->assertTrue($john->hasDetail());

        $this->assertTrue($john->detail()->exists());

    }
}
