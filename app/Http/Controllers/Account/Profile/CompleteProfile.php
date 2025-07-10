<?php

namespace App\Http\Controllers\Account\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompleteAccountRequest;
use App\Models\AccountDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompleteProfile extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompleteAccountRequest $request,AccountDetail $accountdetail)
    {
        /** @var App\Models\Account $account */
        $account = Auth::user();

        if($response =$this->redirectIfAlreadyHasDetail()) return $response;

        $data = $request->validated();

        $updateName = $account->update(['name'=>$data['nama']]);

        if(!$updateName) return response()->noContent(200);
        
        unset($data['nama']);
        unset($data['profesi']);

        $updateDetail = $accountdetail->completingProfile($data);

        /** New user popup */

        $request->session()->put('newUser',true);

        $account->update(['account_id'=>$updateDetail->id]);

        return response()->noContent($updateDetail->exists?204:200);
    }

    public function create()
    {
        if ($response =$this->redirectIfAlreadyHasDetail()) return $response;

        return view('account.profile.complete-profile');
    }

    protected function redirectIfAlreadyHasDetail()
    {
        /** @var App\Models\Account */
        $account = Auth::user();
        
        if($account->hasDetail())
        {
            if(request()->wantsJson())
            {
                return response()->noContent(200);
            }

            return redirect(route('account.dashboard'));
        }
    }
}
