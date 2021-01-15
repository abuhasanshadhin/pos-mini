<?php
namespace App\Repositories;

use App\Models\User;
use Exception;
use stdClass;

class UserRepository
{
    public function Get($req)
    {
        return User::latest()->get();
    }

    public function GetById($id)
    {
        return User::find($id);
    }

    public function Insert($req)
    {
        $res = new stdClass();

        try {
            $inputs = $req->all();

            if (isset($inputs['password'])) {
                $inputs['password'] = bcrypt($inputs['password']);
            }

            User::create($inputs);

            $res->code = 200;
            $res->message = "User info saved successfully";
        } catch(Exception $ex) {
            $res->code = 500;
            $res->message = $ex->getMessage();
        }

        return $res;
    }

    public function Update($req)
    {
        $res = new stdClass();

        try {
            $item = User::find($req->id);
            $inputs = $req->all();

            if (isset($inputs['password'])) {
                $inputs['password'] = bcrypt($inputs['password']);
            } else {
                unset($inputs['password']);
            }

            $item->update($inputs);

            $res->code = 200;
            $res->message = "User info updated successfully";
        } catch(Exception $ex) {
            $res->code = 500;
            $res->message = $ex->getMessage();
        }

        return $res;
    }

    public function Delete($req)
    {
        $res = new stdClass();

        try {
            $item = $this->GetById($req->id);
            $item->delete();

            $res->code = 200;
            $res->message = "Category info deleted successfully";
        } catch(Exception $ex) {
            $res->code = 500;
            $res->message = $ex->getMessage();
        }

        return $res;
    }
}
