<?php

namespace App\Http\Controllers;

use App\Repositories\CategoryRepository;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private $categoryRepo;

    public function __construct()
    {
        $this->categoryRepo = new CategoryRepository;
    }

    public function getCategorys(Request $request)
    {
        $categorys = $this->categoryRepo->Get($request);
        return response()->json(['categorys' => $categorys], 200);
    }

    public function addCategory(Request $request)
    {
        $res = $this->categoryRepo->Insert($request);
        return response()->json(['message' => $res->message], $res->code);
    }

    public function updateCategory(Request $request)
    {
        $res = $this->categoryRepo->Update($request);
        return response()->json(['message' => $res->message], $res->code);
    }

    public function deleteCategory(Request $request)
    {
        $res = $this->categoryRepo->Delete($request);
        return response()->json(['message' => $res->message], $res->code);
    }
}
