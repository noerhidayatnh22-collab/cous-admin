<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('index', compact('products'));
    }

    public function create() {
        return view('add-product');
    }

    public function store(Request $request) {
        Product::create($request->all());
        return redirect('/')->with('success', 'Kaos branded berhasil ditambahkan!');
    }

    public function sell($id) {
    $product = Product::findOrFail($id);
    return view('sell-product', compact('product'));
}
    public function destroy($id) {
    \App\Models\Product::destroy($id);
    return back()->with('success', 'Data berhasil dihapus');
}

public function edit($id) {
    $product = Product::findOrFail($id);
    return view('edit-product', compact('product'));
}

public function update(Request $request, $id) {
    $product = Product::findOrFail($id);
    $product->update($request->all());
    return redirect('/')->with('success', 'Data produk berhasil diperbarui!');
}

public function laporan() {
    $transactions = Transaction::with('product')->latest()->get();
    $total_laba = Transaction::sum('total_profit');
    $total_omzet = Transaction::sum('total_price');
    
    return view('laporan', compact('transactions', 'total_laba', 'total_omzet'));
}

public function storeSell(Request $request, $id) {
    $product = Product::findOrFail($id);
    
    // 1. Cek apakah stok cukup
    if ($product->stock < $request->quantity) {
        return back()->with('error', 'Stok tidak cukup!');
    }

    // 2. Hitung Total Harga & Profit
    $total_price = $product->selling_price * $request->quantity;
    $profit_per_pcs = $product->selling_price - $product->buying_price;
    $total_profit = $profit_per_pcs * $request->quantity;

    // 3. Simpan data transaksi
    Transaction::create([
        'product_id' => $id,
        'quantity' => $request->quantity,
        'total_price' => $total_price,
        'total_profit' => $total_profit
    ]);

    // 4. KURANGI STOK PRODUK (Bagian paling penting!)
    $product->decrement('stock', $request->quantity);

    return redirect('/')->with('success', 'Penjualan berhasil dicatat! Stok berkurang.');
}
}