<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ValidationRuleTest extends TestCase
{
    public function test_validasi_full_name(){

        $fullName = "John Doe";

        $this->assertEquals($fullName,$this->fullnameTest("John Doe"));
        $this->assertEquals('JohnDoe',$this->fullnameTest('JohnDoe'));

        $this->assertNull($this->fullnameTest(' John Doe'));
        $this->assertNull($this->fullnameTest(' John Doe '));
        $this->assertNull($this->fullnameTest('John4Doe'));
        $this->assertNull($this->fullnameTest('John Do4'));
        $this->assertNull($this->fullnameTest("Jo'/hn Do"));
        $this->assertNull($this->fullnameTest("     "));
        // $this->assertNull($this->fullnameTest("j o"));
        $this->assertNull($this->fullnameTest("j o "));

    }

    protected function fullnameTest(string $fullName){

        $pattern = '/^[A-Za-z]+(?: [A-Za-z]+)*$/';

        if(preg_match($pattern,$fullName)){
            return $fullName;
        }
    }
}
