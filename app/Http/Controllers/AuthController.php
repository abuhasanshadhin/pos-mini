<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Repositories\UserRepository;

class AuthController extends Controller
{
    private $userRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository;
    }

    public function login(Request $request)
    {
        $res = $this->userRepo->UserLogin($request);

        $resData = ['message' => $res->message];
        if (isset($res->token)) $resData['token'] = $res->token;
        if (isset($res->user)) $resData['user'] = $res->user;

        return response()->json($resData, $res->code);
    }

    public function getCurrentUser()
    {
        $id = app('currentUserId');
        $user = User::find($id);
        return response()->json(['user' => $user], 200);
    }
}
