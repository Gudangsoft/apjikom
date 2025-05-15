<?php

namespace App\Http\Controllers\Account\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AccountRegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UpdatePasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $data = Validator::make($request->input(),
            Arr::only(AccountRegisterRequest::baseRules(),['password'])
        )->validated('password');

        /** @var App\Models\Account $account */

        $account = Auth::user();

        return response()->noContent($account->updatePassword($data['password']) ? 204 : 200);
    }
}
