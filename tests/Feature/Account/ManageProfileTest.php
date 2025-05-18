<?php

namespace Tests\Feature\Account;

use App\Models\Account;
use App\Models\AccountDetail;
use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManageProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_akun_bisa_update_profil()
    {
        $this->seed();

        
        $accountDetail = AccountDetail::create([
            'alamat'=>'surabaya',
            'kontak' => '0897897879',
            'bidang_ilmu' => 'Manajemen Informatika',
        ]);
        
        $account = Account::factory()->create([
            'account_id'=>$accountDetail->id
        ]);
        
        /** @var \Illuminate\Contracts\Auth\Authenticatable $account */
        $this->actingAs($account,'account');

        $data= [
            'nama'=>'John Doe',
            'alamat' => 'jakarta',
            'kontak' => '0897897879',
            'bidang_ilmu' => 'Manajemen Informatika',
            'url_sinta' => 'http://link.com',
            'nama_institusi' => 'STIE Bina cipta',
            'jenis_institusi' => 'Universitas',
            'email_institusi' => 'email@institusi.com',
            'alamat_institusi' => 'karawang',
            'kota_institusi' => 'karawang',
            'negara_institusi' => 'indonesia',
        ];
        
        $this->postJson(route('account.update-profile'),$data)->assertNoContent();
        
        $this->assertDatabaseHas('account_detail',['alamat'=>$data['alamat']]);

        $this->assertDatabaseCount('account_detail',1);
    }

    public function test_akun_update_avatar()
    {
        Storage::fake('assets');

        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable $account */
        $account = Account::factory()->create();

        $this->actingAs($account,'account');

        $image =[
            'image'=>UploadedFile::fake()->image('avatar.jpg',256,320)
        ];

        $response = $this->postJson(route('account.update-avatar'),$image);

        $this->assertDatabaseCount('pictures',1);
    }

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
