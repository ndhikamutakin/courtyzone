<?php

namespace App\Http\Controllers;

use App\Models\Racket;
use App\Models\RacketRental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RacketRentalController extends Controller
{
    /**
     * Admin melihat seluruh data rental.
     */
    public function adminIndex()
    {
        $rentals = RacketRental::with([
            'user',
            'racket',
            'reservation'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'admin.racket_rentals.index',
            compact('rentals')
        );
    }

    /**
     * Riwayat rental user.
     */
    public function history()
    {
        $rentals = RacketRental::with([
            'racket',
            'reservation'
        ])
        ->where('user_id', auth()->id())
        ->latest()
        ->paginate(10);

        return view(
            'racket_rentals.history',
            compact('rentals')
        );
    }

    /**
     * Form sewa raket.
     */
    public function create(Racket $racket)
    {
        return view(
            'racket_rentals.create',
            compact('racket')
        );
    }

    /**
     * Simpan penyewaan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'racket_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_sewa' => 'required|date',
            'durasi' => 'required|integer|min:1|max:6',
        ]);

        $racket = Racket::findOrFail(
            $request->racket_id
        );

        if ($request->jumlah > $racket->stock) {
            return back()->with(
                'error',
                'Stok raket tidak mencukupi.'
            );
        }

        $subtotal =
            $request->durasi *
            $request->jumlah *
            $racket->price;

        RacketRental::create([
            'user_id' => auth()->id(),
            'racket_id' => $racket->id,
            'jumlah' => $request->jumlah,
            'harga_satuan' => $racket->price,
            'subtotal' => $subtotal,

            'status' => 'pending',
            'status_pengembalian' => 'belum_kembali',

            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_kembali' => $request->tanggal_sewa,

            'durasi' => $request->durasi,
        ]);

        $racket->decrement(
            'stock',
            $request->jumlah
        );

        return redirect()
            ->route('racket-rentals.history')
            ->with(
                'success',
                'Penyewaan berhasil dibuat.'
            );
    }

    /**
     * Admin approve penyewaan.
     */
    public function approve($id)
    {
        $rental = RacketRental::findOrFail($id);

        $rental->status = 'dipinjam';

        $rental->save();

        return back()->with(
            'success',
            'Rental berhasil disetujui.'
        );
    }

    /**
     * Admin proses pengembalian.
     */
    public function returnRacket($id)
    {
        try {

            DB::beginTransaction();

            $rental = RacketRental::with('racket')
                ->findOrFail($id);

            if (
                $rental->status_pengembalian ==
                'sudah_kembali'
            ) {
                return back()->with(
                    'error',
                    'Raket sudah dikembalikan.'
                );
            }

            $rental->status_pengembalian =
                'sudah_kembali';

            $rental->tanggal_dikembalikan =
                now();

            $rental->status = 'selesai';

            $rental->save();

            $rental->racket->increment(
                'stock',
                $rental->jumlah
            );

            DB::commit();

            return back()->with(
                'success',
                'Pengembalian berhasil diproses.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Terjadi kesalahan.'
            );
        }
    }
}