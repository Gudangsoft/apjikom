<?php

namespace App\Http\Controllers\Admin\Member;

use App\Http\Controllers\Controller;
use App\Models\MemberNotification;
use Illuminate\Http\Request;

class NotificationMember extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request,MemberNotification $notification)
    {
        $data = $notification->manageByAdmin();

        return response()->json(['message'=>$data]);
    }
}
