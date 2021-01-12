<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private $productRepo;

    public function __construct()
    {
        $this->productRepo = new ProductRepository;
    }

    public function getProducts(Request $request)
    {
        $products = $this->productRepo->Get($request);
        return response()->json(['products' => $products], 200);
    }

    public function addProduct(Request $request)
    {
        $res = $this->productRepo->Insert($request);
        return response()->json(['message' => $res->message], $res->code);
    }

    public function updateProduct(Request $request)
    {
        $res = $this->productRepo->Update($request);
        return response()->json(['message' => $res->message], $res->code);
    }

    public function deleteProduct(Request $request)
    {
        $res = $this->productRepo->Delete($request);
        return response()->json(['message' => $res->message], $res->code);
    }
}
