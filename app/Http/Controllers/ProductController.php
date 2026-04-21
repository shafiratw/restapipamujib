<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Product;
class ProductController extends Controller
{
    //menambahkan data ke database
    public function store(Request $request){
        //validasi inputan
        $validator = Validator::make($request->all(),[
            'product_name' => 'required|max:50',
            'product_type' => 'required|in:snack,drink,fruit,drug,groceries,cigarette,make-up,cigarette',
            'product_price' => 'required|numeric',
            'expired_at' => 'required|date'
        ]);
        // kalau inputan tidak sesuai
        if($validator->fails()) {
            //respon sistem kalau salah
            return response()->json($validator->messages())->setStatusCode(422);
        }
        $payload = $validator->validate();
        //masukan inputan data yang benar
        Product::create([
            'product_name' => $payload['product_name'],
            'product_type' => $payload['product_type'],
            'product_price' => $payload['product_price'],
            'expired_at' => $payload['expired_at'],
        ]);
        //respon sistem kalau benar
        return response()->json([
            'msg' => 'Udah bener coyyy'
        ],201);
    }

    function showAll(){
        //panggil semua data product dari tabel
        $products = product::all();

        //kirim respon ke sistem
        return response()->json([
        'msg' => 'Data Produk keseluruhan',
        'data' => $products
    ],200);

    }

    function showById($id){
        //mencari data product berdasarkan ID product
        $product = product::where('id',$id)->first();

        //kondisi jika data id ada
        if($product) {

        //respon jika data ada
        return response()->json([
            'msg' => 'Data produk dengan ID: '.$id,
            'data' => $product
        ],200);

        }
        //respon ketika data tidak ditemukan
        return response()->json([
            'msg' => 'Data produk dengan ID: '.$id.' tidak ditemukan',
        ],404);


    }

public function showByName($product_name)
{
    // cari data berdasarkan nama yang mirip
    $product = Product::where('product_name', 'LIKE', '%' . $product_name . '%')->get();

    // apabila data produk ada
    if ($product->count() > 0) {
        return response()->json([
            'msg' => 'Data produk dengan nama yang mirip: ' . $product_name,
            'data' => $product
        ], 200);
    }

    // respon ketika data tidak ada
    return response()->json([
        'msg' => 'Data produk dengan nama yang mirip: ' . $product_name . ' tidak ditemukan',
    ], 404);
}

public function update(Request $request,$id) {
    //validasi inputan
    $validator = Validator::make($request->all(), [
       'product_name' => 'required|max:50',
            'product_type' => 'required|in:snack,drink,fruit,drug,groceries,cigarette,make-up,cigarette',
            'product_price' => 'required|numeric',
            'expired_at' => 'required|date' 
    ]);
        if($validator->fails()) {
            //respon sistem kalau salah
            return response()->json($validator->messages())->setStatusCode(422);
        }
        $payload = $validator->validate();
        //masukan inputan data yang benar
        Product::where('id',$id)->update([
            'product_name' => $payload['product_name'],
            'product_type' => $payload['product_type'],
            'product_price' => $payload['product_price'],
            'expired_at' => $payload['expired_at'],
        ]);
        //respon sistem kalau benar
        return response()->json([
            'msg' => 'Data produk berhasil di ubah'
        ],201);
    }

    public function delete($id) {
        $product = product::where('id',$id)->get(); 
        if($product) {
           Product::where('id',$id)->delete();
           return response()->json([
            'msg' => 'Data produk dengan ID: '.$id.'berhasil dihapus'
        ],200);

           return response()->json([
            'msg' => 'Data produk dengan ID: '.$id.'tidak ditemukan'
        ],404);
        }
    }
}