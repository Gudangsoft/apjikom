<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConfigurationRequest;
use App\Models\Asosiasi;
use App\Models\WebConfiguration;
use Illuminate\Http\Request;

class ManageWebConfiguration extends Controller
{
    protected $user;

    public function store(ConfigurationRequest $request)
    {
        $this->user = $request->user();

        $data = $request->validated();

        if(!$this->allowConfig($data['key']))return response()->json(['message'=>__('config not allowed')],202);

        if($data['key']=='main_asosiasi')        
        {
           return $this->setMainAsoasiasi($data);
        }
    }

    public function show(WebConfiguration $config)
    {
        
        if(!$this->allowConfig($config->key))return response()->json(['message'=>__('config not allowed')],202);

        return response()->json($config);
    }

    public function destroy(WebConfiguration $config)
    {
        if(!$this->allowConfig($config->key))return response()->json(['message'=>__('config not allowed')],202);

        $delete = $config->delete();

        return response()->noContent($delete?204:200);

    }

    protected function setMainAsoasiasi($config)
    {
        $asosiasi = Asosiasi::find($config['value']);

        if(!$asosiasi)
        {
            return response()->json(['message','asosiasi not found'],202);
        }

        $saveConfig = $this->user->savewebconfiguration($config,$asosiasi);

        return response()->noContent($saveConfig?201:200);
        
    }

    protected function allowConfig($key)
    {
        return in_array($key,config('web.configuration.super'));
    }
}
