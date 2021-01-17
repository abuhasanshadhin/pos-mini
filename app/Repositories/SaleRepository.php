<?php
namespace App\Repositories;

use App\Models\Sale;
use App\Models\SaleDetails;
use App\Utils;
use Exception;
use Illuminate\Support\Facades\DB;
use stdClass;

class SaleRepository
{
    use Utils;

    public function Get($req)
    {
        $sales = Sale::with('saleDetails');

        if ($req->has('from_date') && $req->filled('from_date')) {
            $sales = $sales->whereDate('created_at', '>=', $req->from_date);
        }
        if ($req->has('to_date') && $req->filled('to_date')) {
            $sales = $sales->whereDate('created_at', '<=', $req->to_date);
        }

        if ($req->has('created_by') && $req->filled('created_by')) {
            $sales = $sales->where('created_by', $req->created_by);
        }

        $total_subtotal = $sales->sum('subtotal');
        $total_discount = $sales->sum('discount_amount');
        $total_tax = $sales->sum('tax_amount');
        $total_grand_total = $sales->sum('grand_total');

        $sales = $sales->latest()->get()->map(function ($sale) {
            $sale->created_short_date = date('d-m-Y H:i', strtotime($sale->created_at));
            $sale->created_date = date('D d M, Y h:i:s A', strtotime($sale->created_at));
            $sale->total_item = $sale->saleDetails()->count();
            $sale->total_qty = $sale->saleDetails()->sum('quantity');
            $sale->sold_by = $sale->createdBy()->select('name')->first();
            return $sale;
        });

        return [
            'sales' => $sales,
            'subtotal' => $total_subtotal,
            'total_discount' => $total_discount,
            'total_tax' => $total_tax,
            'total_grand_total' => $total_grand_total,
        ];
    }

    public function GetById($id)
    {
        return Sale::find($id);
    }

    public function Insert($req)
    {
        $res = new stdClass();

        DB::beginTransaction();

        try {
            $saleData = $req->except('cart');
            $saleData['invoice_number'] = $this->generateCode('Sale', 'INV');
            $saleData['created_by'] = app('currentUserId');

            $sale = Sale::create($saleData);

            $cartData = $req->only('cart');

            foreach ($cartData['cart'] as $item) {
                $item['sale_id'] = $sale->id;
                $item['quantity'] = $item['product_qty'];

                unset($item['product_qty']);

                SaleDetails::create($item);
            }

            DB::commit();

            $currentSale = Sale::with('saleDetails', 'createdBy')->find($sale->id);
            $currentSale->created_date = date('D d M, Y h:i:s A', strtotime($currentSale->created_at));

            $res->sale = $currentSale;
            $res->code = 200;
            $res->message = "Sale info saved successfully";
        } catch (Exception $ex) {
            DB::rollback();

            $res->code = 500;
            $res->message = $ex->getMessage();
        }

        return $res;
    }
}
