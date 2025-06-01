<?php

namespace Tests\Feature\Account\Picture;

use App\Models\Account;
use App\Models\Peserta;
use App\Models\Sempro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadProofPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_upload_bukti_pembayaran()
    {
        $this->withoutExceptionHandling();

        $this->seed();

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        
        $disk = Storage::fake('assets');
                
        $data =[
            'payment_detail'=>'default',
            'image'=>UploadedFile::fake()->image('payment.png',100,100)
        ];
        
        /** @var \Illuminate\Contracts\Auth\Authenticatable $account **/ 
        $account = Account::factory()->create();

        $this->actingAs($account,'account');
        
        $sempro= Sempro::factory()->create();

        Peserta::factory()->create([
            'account_id'=>$account->id,
            'sempro_id'=>$sempro->id,
        ]);

        $response = $this->postJson(route('account.sempro-payment-proof',[$sempro->id]),$data);

        $response->assertStatus(201);
    
    }

    public function test_account_upload_bukti_pembayaran_jika_sudah_verified()
    {
        $this->seed();

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        
        $disk = Storage::fake('assets');
                
        $data =[
            'payment_detail'=>'default',
            'image'=>UploadedFile::fake()->image('payment.png',100,100)
        ];

        /** @var \Illuminate\Contracts\Auth\Authenticatable $account **/ 
        $account = Account::factory()->create();

        $this->actingAs($account,'account');

        $sempro= Sempro::factory()->create();

        Peserta::factory()->verified()->create([
            'account_id'=>$account->id,
            'sempro_id'=>$sempro->id,
        ]);

        $response = $this->postJson(route('account.sempro-payment-proof',[$sempro->id]),$data);

        $response->assertStatus(204);
    }
}
