<?php

namespace App\Http\Controllers;

use App\Repositories\SettingRepository;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private $settingRepo;

    public function __construct()
    {
        $this->settingRepo = new SettingRepository;
    }

    public function getSettings(Request $request)
    {
        $settings = $this->settingRepo->Get($request);
        return response()->json(['settings' => $settings], 200);
    }

    public function updateSettings(Request $request)
    {
        $res = $this->settingRepo->Update($request);
        return response()->json(['message' => $res->message], $res->code);
    }
}
