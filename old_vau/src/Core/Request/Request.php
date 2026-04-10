<?php

namespace NINACORE\Core\Request;
use NINACORE\Core\Support\Facades\Auth;

class Request extends \Illuminate\Http\Request
{
    public function userLogin()
    {
        return !Auth::guard('admin')->check() ? null : Auth::guard('admin')->user();
    }
    public function dim(){
        return \NINACORE\Models\SettingModel::select('options')->first()->options['dim'] ?? 0;
    }
    public function dimxuatkho(){
        return \NINACORE\Models\SettingModel::select('options')->first()->options['dim_xuatkho'] ?? 0;
    }
    public function tygia_macdinh(){
        return \NINACORE\Models\SettingModel::select('options')->first()->options['tygia_macdinh'] ?? 0;
    }
    public function hanthanhtoan(){
        return (int)((!empty(\NINACORE\Models\SettingModel::select('options')->first()->options['hanthanhtoan'])) ? \NINACORE\Models\SettingModel::select('options')->first()->options['hanthanhtoan'] : 7);
    }
}