<?php

namespace Tests\Feature;

use App\Rules\AlphaSpaces;
use App\Rules\FullName;
use App\Rules\FullNameTitle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ValidationCustomTest extends TestCase
{
    public function test_validasi_nama_dengan_title()
    {     
        $rule = [
            'nama'=>new FullNameTitle
        ];

        $test1 =Validator::validate([
            'nama'=>'Prof. dr Muhaimin S.T,M a.k'
        ],$rule);

        $this->assertIsArray($test1);

        try{   
            Validator::validate([
                'nama'=>'john 1'
            ],$rule);
        }catch(ValidationException $e){
            
            $message = $e->errors()['nama'][0];

            $key = array_keys($e->errors())[0];
            
            $this->assertSame(__('validation.full_name_title',['attribute'=>$key]),$message);
        }
    }

    public function test_validasi_nama()
    {
        $rule = [
            'nama'=>new FullName
        ];

        $benar = Validator::validate([
            'nama'=>'john doe'
        ],$rule);

        $this->assertIsArray($benar);

        try{   
            Validator::validate([
                'nama'=>'john 1'
            ],$rule);
        }catch(ValidationException $e){
            
            $message = $e->errors()['nama'][0];

            $key = array_keys($e->errors())[0];
            
            $this->assertSame(__('validation.full_name',['attribute'=>$key]),$message);
        }
    }

    public function test_validasi_alpha_spaces()
    {
        $rule = [
            'judul'=>new AlphaSpaces
        ];

        $benar = Validator::validate([
            'judul'=>'lorem ipsum dolor sit amet'
        ],$rule);

        $this->assertIsArray($benar);

        try{   
            Validator::validate([
                'judul'=>'Asosiasi mranggentina 2'
            ],$rule);
        }catch(ValidationException $e){
            
            $message = $e->errors()['judul'][0];

            $key = array_keys($e->errors())[0];
            
            $this->assertSame(__('validation.alpha_spaces',['attribute'=>$key]),$message);
        }
    }
}
