<?php

namespace Tests\Feature;

use App\Rules\StaticData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StaticDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_rule_dari_static_data()
    {
        $this->withoutExceptionHandling();

        $disk = Storage::fake('assets');

        $filename = 'label.json';

        $disk->put($filename,"{\"data\":[\"a\"]}");

        $valid =Validator::make([
            'key'=>'a'
        ],
        ['key'=>['required',new StaticData('label')]]
        );

        $this->assertCount(1,$valid->validated());

    }

    public function test_tambah_data_di_file()
    {
        $this->markTestSkipped('terlalu kompleks');

        $disk = Storage::fake('assets');

        $filename = 'label.json';

        $file = $disk->put($filename,"{\"data\":[]}");

        $newLabel = 'Akuntansi';

        if($disk->exists($filename))
        {
            $json = file_get_contents($disk->path($filename));

            $data = json_decode($json,true);

            if(isset($data['data']))
            {
                if(!in_array($newLabel,$data['data']))
                {
                    $data['data']=$newLabel;

                    $jsonExport = json_encode($data,JSON_PRETTY_PRINT);

                    $disk->put($filename,$jsonExport);
                }
            }
        }  
    }

    public function test_hapus_data()
    {
        $this->markTestSkipped('terlalu kompleks');

        $disk = Storage::fake('assets');

        $filename = 'label.json';

        $file = $disk->put($filename,"{\"data\":[\"Akuntansi\"]}");

        $removeLabel = 'Akuntansi';

        if($disk->exists($filename))
        {
            $json = file_get_contents($disk->path($filename));

            $data = json_decode($json,true);

            if(isset($data['data']))
            {
                $labelKey = array_search($removeLabel,$data['data']);

                if($labelKey!==false)
                {
                    unset($data['data'][$labelKey]);

                    $data['data']=array_values($data['data']);

                    $jsonExport = json_encode($data,JSON_PRETTY_PRINT);

                    $disk->put($filename,$jsonExport);
                }
            }
        }
    }
}
