<?php

namespace App\Http\Controllers\Admin\Config;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfigurationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminConfiguration extends Controller
{
    public function store(ConfigurationRequest $config)
    {
        /** @var App\Models\User $user */
        $user= Auth::user();

        $data = $config->validated();

        if(!$this->allowConfig($data['key']))return response()->json(['message'=>__('config not allowed')],202);

        $saveConfig = $user->saveConfiguration($data);

        return response()->noContent($saveConfig?201:200);
    }

    public function show(string $config)
    {
        $data = Validator::make(
            ['key'=>$config],
            ['key'=>Arr::only((new ConfigurationRequest())->rules(),'key')]
        )->validated('key');

        if(!$this->allowConfig($data['key']))return response()->json(['message'=>__('config not allowed')],202);

        /** @var App\Models\User $user */

        $user = Auth::user();

        $configuration = $user->getConfiguration($data['key']);
    
        return response()->json(['message'=>$configuration?->value]);
    }

    public function destroy(string $config)
    {
        $data = Validator::make(
            ['key'=>$config],
            ['key'=>Arr::only((new ConfigurationRequest())->rules(),'key')]
        )->validated('key');

        if(!$this->allowConfig($data['key']))return response()->json(['message'=>__('config not allowed')],202);

        /** @var App\Models\User $user */
        
        $user = Auth::user();

        return response()->noContent($user->removeConfiguration($data['key'])?204:200);
        
    }

    protected function allowConfig($key)
    {
        return in_array($key,config('web.user_configuration'));
    }
}
