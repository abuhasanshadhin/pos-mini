<?php

namespace App\Http\Controllers;

use App\Repositories\SaleRepository;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    private $saleRepo;

    public function __construct()
    {
        $this->saleRepo = new SaleRepository;
    }

    public function getSales(Request $request)
    {
        $arr = $this->saleRepo->Get($request);
        return response()->json($arr, 200);
    }

    public function addSale(Request $request)
    {
        $res = $this->saleRepo->Insert($request);
        return response()->json([
            'message' => $res->message,
            'sale' => $res->sale ?? null,
        ], $res->code);
    }
}
