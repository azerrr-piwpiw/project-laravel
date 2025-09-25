<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\PDF;

class TransaksiController extends Controller
{
    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with('detail.barang')->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('transaksi.struk', compact('transaksi'))
            ->setPaper([0,0,226.77, 600], 'portrait');
        return $pdf->stream('struk-thermal-' . $transaksi->id . '.pdf');
    }

    public function index() 
    { 
        $transaksi = Transaksi::with('detail.barang')->get(); 
        return view('transaksi.index', compact('transaksi')); 
    }

    public function create()
    {
        $barang = barang::all();
        return view('transaksi.create', compact('barang'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $transaksi = Transaksi::create([
                'tanggal' => now(),
                'total' => 0,
            ]);

            $total = 0;

            foreach ($request->barang_id as $key => $id) {
                $barang = barang::findOrFail($id);
                $jumlah = $request->jumlah[$key];
                $harga = $barang->harga_jual;
                $subtotal = $harga * $jumlah;

                // simpan detail 
                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id' => $id,
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                // update stok 
                $barang->decrement('stok', $jumlah);

                $total += $subtotal;
            }

            $transaksi->update(['total' => $total]);

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
