<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * LIST SEMUA PRODUCT
     */
    public function index()
    {
        $products = Product::with(['user', 'location', 'type', 'status', 'images'])->get();

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }

    /**
     * DETAIL PRODUCT
     */
    public function show($id)
    {
        $product = Product::with(['user', 'location', 'type', 'status', 'images'])
            ->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $product
        ]);
    }

    /**
     * TAMBAH PRODUCT
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string',
            'description'    => 'nullable|string',
            'location_id'    => 'required|exists:locations,id',
            'price'          => 'required|numeric',
            'luas_tanah'     => 'nullable|numeric',
            'luas_bangunan'  => 'nullable|numeric',
            'type_id'        => 'required|exists:types,id',
            'status_id'      => 'required|exists:statuses,id',
            'is_for_sale'    => 'required|boolean'
        ]);

        $product = Product::create([
            'user_id'        => auth()->id(),
            'title'          => $request->title,
            'description'    => $request->description,
            'location_id'    => $request->location_id,
            'price'          => $request->price,
            'luas_tanah'     => $request->luas_tanah,
            'luas_bangunan'  => $request->luas_bangunan,
            'type_id'        => $request->type_id,
            'status_id'      => $request->status_id,
            'is_for_sale'    => $request->is_for_sale
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Properti berhasil ditambahkan',
            'data' => $product
        ], 201);
    }

    /**
     * UPDATE PRODUCT
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Properti berhasil diperbarui',
            'data' => $product
        ]);
    }

    /**
     * HAPUS PRODUCT
     */
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Properti berhasil dihapus'
        ]);
    }
}
