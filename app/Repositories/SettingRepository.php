<?php
namespace App\Repositories;

use App\Models\Setting;
use Exception;
use stdClass;

class SettingRepository
{
    public function Get()
    {
        return Setting::first();
    }

    public function Update($req)
    {
        $res = new stdClass();

        try {
            $item = Setting::first();
            $inputs = $req->all();
            $item->update($inputs);

            $res->code = 200;
            $res->message = "Settings updated successfully";
        } catch(Exception $ex) {
            $res->code = 500;
            $res->message = $ex->getMessage();
        }

        return $res;
    }
}
