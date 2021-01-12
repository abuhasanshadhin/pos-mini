<?php
namespace App\Repositories;

use App\Models\Product;
use App\Utils;
use Exception;
use stdClass;

class ProductRepository
{
    use Utils;

    public function Get($req)
    {
        return Product::leftJoin('categories', 'products.category_id', '=', 'categories.id')
        ->select('products.*', 'categories.name as category_name')->latest()->get();
    }

    public function GetById($id)
    {
        return Product::find($id);
    }

    public function Insert($req)
    {
        $res = new stdClass();

        try {
            $inputs = $req->all();

            if ($req->hasFile('image')) {
                $inputs['image'] = $this->fileUpload($req, 'image', 'uploads/product');
            }

            Product::create($inputs);

            $res->code = 200;
            $res->message = "Product info saved successfully";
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
            $item = Product::find($req->id);
            $inputs = $req->all();

            if ($req->hasFile('image')) {
                if (!empty($item->image) && file_exists('public/' . $item->image)) {
                    unlink('public/' . $item->image);
                }
                $inputs['image'] = $this->fileUpload($req, 'image', 'uploads/product');
            }

            $item->update($inputs);

            $res->code = 200;
            $res->message = "Product info updated successfully";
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
            $res->message = "Product info deleted successfully";
        } catch(Exception $ex) {
            $res->code = 500;
            $res->message = $ex->getMessage();
        }

        return $res;
    }
}
