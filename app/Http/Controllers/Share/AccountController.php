<?php

namespace App\Http\Controllers\Share;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchRequest;
use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(SearchRequest $request)
    {
        $data = Account::query()
                ->roleAccount()
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->latest()
                ->paginate($request->limitPage());

        return response()->json($data);

    }
}
