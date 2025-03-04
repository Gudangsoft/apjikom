<?php

namespace Tests\Unit;

use Illuminate\Support\Arr;
use PHPUnit\Framework\TestCase;

class ActionTest extends TestCase
{
    public function test_validasi_array()
    {
        $database = ['a', 'c'];

        $kosong = [];

        $this->assertCount(0,$this->bersihkan($database,$kosong));

        $nestedSatuLevel = ['a',['c'=>'a'],'c'];

        $this->assertSame($database,$this->bersihkan($database,$nestedSatuLevel));

        $nestedInfinity = ['a',['a','c','b','c'=>'a']];

        $this->assertSame($database,$this->bersihkan($database,$nestedInfinity));

        $nestedTapiAdaYangSama = ['a',['c']];

        $this->assertSame($database,$this->bersihkan($database,$nestedTapiAdaYangSama));

        $nestedAdaYangSamaTapiDiValuenya = ['a',['v'=>'c']];

        $this->assertSame($database,$this->bersihkan($database,$nestedAdaYangSamaTapiDiValuenya));

        $nestedTapiKeynyaSama = ['a',['c'=>'x']];

        $this->assertCount(1,$this->bersihkan($database,$nestedTapiKeynyaSama));

        /**
         * Kesimpulannya
         * 
         * dari tes ini bahwa hanya mengambil valuenya yang sama,
         * kalo flat berarti langsung di tes valuenya,kalo multidimensional
         * di cek valuenya saja tanpa keynya yang dites
         * 
         */
    }

    public function test_validasi_di_aplikasi()
    {
        $database = [
            'AdminAction@createAdminUser',
            'AdminAction@updateAdminUser',
            'AdminAction@deleteAdminUser',
            'AdminAction@listAdminUser'
        ];

        $lowercase = [strtolower('AdminAction@createAdminUser')];

        $this->assertCount(0,$this->bersihkan($database,$lowercase));

        $jsonData = json_encode([
            'AdminAction@createAdminUser',
            ['hola'=>'AdminAction@updateAdminUser']
        ]);

        $this->assertCount(2,$this->bersihkan($database,json_decode($jsonData,true)));
    }

    protected function bersihkan($original,$dataKotor){
        return array_intersect($original,Arr::flatten($dataKotor));
    }

    protected function cleaning($original,$dirty){
        return array_intersect($original,$this->flattenArray($dirty));
    }

    protected function flattenArray(array $array): array {
        $result = [];
        array_walk_recursive($array, function($item) use (&$result) {
            $result[] = $item;
        });
        return $result;
    }
}
