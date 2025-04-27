<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DevException extends Exception
{
    /**
     * Report the exception.
     */
    public function report(): void
    {
        logger()->error($this->getMessage());
    }

    /**
     * Render the exception as an HTTP response.
     */
    public function render(Request $request)
    {
        return response()->json([
            'message'=>'Anda telah menemukan bug app, laporkan ke administrator anda akan mendapatkan hadiah'
        ],$this->getCode()?:400);
    }
}
