<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $data = Produk::with('supplier')->get();
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}