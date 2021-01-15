<?php

namespace App\Http\Controllers;

use App\Repositories\UserRepository;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private $userRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository;
    }

    public function getUsers(Request $request)
    {
        $users = $this->userRepo->Get($request);
        return response()->json(['users' => $users], 200);
    }

    public function addUser(Request $request)
    {
        $res = $this->userRepo->Insert($request);
        return response()->json(['message' => $res->message], $res->code);
    }

    public function updateUser(Request $request)
    {
        $res = $this->userRepo->Update($request);
        return response()->json(['message' => $res->message], $res->code);
    }

    public function deleteUser(Request $request)
    {
        $res = $this->userRepo->Delete($request);
        return response()->json(['message' => $res->message], $res->code);
    }
}
