<?php
namespace App\Repositories;

use stdClass;
use Exception;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Hash;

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

            if (isset($inputs['password']) && !empty($inputs['password'])) {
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

            if (isset($inputs['password']) && !empty($inputs['password'])) {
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


    public function UserLogin($req)
    {
        $res = new stdClass();

        try {

            $user = User::where('username', $req->username)->first();

            if (($user != null) && Hash::check($req->password, $user->password)) {

                $iat = time(); // time of token issued at
                $nbf = $iat + 10; //not before in seconds
                $exp = $iat + 86400; // expire time of token in seconds
                $key = config('app.tokenKey');

                $token = [
                    "iat" => $iat,
                    "nbf" => $nbf,
                    "exp" => $exp,
                    "user_id" => $user->id,
                    "user_role" => $user->role,
                ];

                $encodedToken = JWT::encode($token, $key);

                $res->token = $encodedToken;
                $res->user = $user;

                $res->code = 200;
                $res->message = 'Successfully logged in!';

                return $res;
            }

            $res->code = 422;
            $res->message = 'Username or Password was incorrect';

        } catch(Exception $ex) {
            $res->code = 500;
            $res->message = $ex->getMessage();
        }

        return $res;
    }
}
