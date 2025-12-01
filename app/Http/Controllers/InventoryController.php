<?php

namespace App\Http\Controllers;

use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Inventory::all();
        return view('inventory.index', compact('products'));
    }

    public function show($id)
    {
        $product = Inventory::findOrFail($id);
        return view('inventory.show', compact('product'));
    }
    public function create()
{
    return view('inventory.create');
}
public function store(Request $request)
{
    Inventory::create([
        'nama' => $request->nama,
        'stok' => $request->stok,
    ]);

    return redirect()->route('inventory.index')->with('success', 'Produk berhasil ditambahkan!');
}


}
