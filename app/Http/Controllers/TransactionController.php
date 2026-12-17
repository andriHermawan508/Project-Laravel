<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\transaction;
use App\Models\transaction_detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    // Tampilan form transaksi pada index
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();

        return view('transactions.index', compact('products'));
    }
    
    public function history()
    {
        $history = transaction::with('details.product')->latest()->get();

        return view('transactions.history', compact('history'));
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Ambil produk dengan id yang dipilih
        $product = Product::findOrFail($request->product_id);

        // Cek apakah stok cukup
        if ($product->stok < $request->quantity) {
            return back()->withErrors(['quantity_error' => 'Stok tidak cukup'])->withInput();
        }

        // Eksekusi simpan transaksi menggunakan DB::transaction
        DB::transaction(function () use ($request, $product) {
            $subtotal = $product->harga * $request->quantity;
            $no_nota = 'TRX-' . strtoupper(uniqid());

            // Create data transaksi (tabel transactions)
            $transaction = transaction::create([
                'no_nota' => $no_nota,
                'total_harga' => $subtotal,
            ]);

            // Create data transaction detail
            transaction_detail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'harga_satuan' => $product->harga,
                'subtotal' => $subtotal,
            ]);

            // Kurangi stok produk
            $product->decrement('stok', $request->quantity);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan.');
    }
    //fungsi download pdf
    public function downloadPdf(){
        // Ambil data transaksi beserta detailnya
        $transaction = \App\Models\transaction::with('details.product')->latest()->get();
        //muat halaman view khusus untuk pdf
        $pdf = Pdf::loadView('transactions/transactions_pdf', compact('transaction'));
        return $pdf->download('Laporan-Data-Riwayat-Transaksi.pdf');
    }
}