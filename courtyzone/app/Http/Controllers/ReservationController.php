<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function create()
    {
        $courts = Court::tersedia()->get();

        return view('reservations.create', compact('courts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'court_id'       => 'required|exists:courts,id',
            'tanggal'        => 'required|date',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
            'payment_proof'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $paymentProof = null;

        try {
            $reservation = DB::transaction(function () use ($request, &$paymentProof) {
                $court = Court::findOrFail($request->court_id);

                $jamMulai = strtotime($request->jam_mulai);
                $jamSelesai = strtotime($request->jam_selesai);
                $durasi = ($jamSelesai - $jamMulai) / 3600;

                if ($durasi <= 0) {
                    throw ValidationException::withMessages([
                        'jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.',
                    ]);
                }

                $bentrok = Reservation::where('court_id', $request->court_id)
                    ->where('tanggal', $request->tanggal)
                    ->whereNotIn('status', ['ditolak', 'dibatalkan'])
                    ->where(function ($q) use ($request) {
                        $q->where('jam_mulai', '<', $request->jam_selesai)
                          ->where('jam_selesai', '>', $request->jam_mulai);
                    })
                    ->lockForUpdate()
                    ->exists();

                if ($bentrok) {
                    throw ValidationException::withMessages([
                        'jadwal' => 'Jadwal yang dipilih sudah digunakan.',
                    ]);
                }

                $totalHarga = $durasi * $court->harga_per_jam;

                if ($request->hasFile('payment_proof')) {
                    $paymentProof = $request->file('payment_proof')
                        ->store('payment_proofs', 'public');
                }

                $reservation = Reservation::create([
                    'user_id'        => Auth::id(),
                    'court_id'       => $request->court_id,
                    'tanggal'        => $request->tanggal,
                    'jam_mulai'      => $request->jam_mulai,
                    'jam_selesai'    => $request->jam_selesai,
                    'status'         => 'pending',
                    'payment_status' => 'menunggu_verifikasi',
                    'total_harga'    => $totalHarga,
                    'payment_proof'  => $paymentProof,
                ]);

                return $reservation;
            });

            return redirect()
                ->route('reservations.history')
                ->with('success', 'Reservasi berhasil dibuat dan menunggu verifikasi pembayaran.');
        } catch (ValidationException $e) {
            if ($paymentProof) {
                Storage::disk('public')->delete($paymentProof);
            }

            return back()
                ->withInput()
                ->withErrors($e->errors());
        } catch (\Throwable $e) {
            if ($paymentProof) {
                Storage::disk('public')->delete($paymentProof);
            }

            Log::error('Reservation store error', [
                'message' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'Terjadi kesalahan saat menyimpan reservasi.',
                ]);
        }
    }

    public function index()
    {
        $reservations = Reservation::where('user_id', auth()->id())
            ->with('court')
            ->latest()
            ->get();

        return view('reservations.index', compact('reservations'));
    }

   public function adminIndex()
{
$this->ensureAdmin();


$reservations = Reservation::with([
        'user',
        'court'
    ])
    ->orderBy('id', 'desc')
    ->get();

return view(
    'admin.reservations.index',
    compact('reservations')
);

}

    public function approve($id)
    {
        $this->ensureAdmin();

        try {
            DB::transaction(function () use ($id) {
                $reservation = Reservation::where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($reservation->status !== 'pending') {
                    throw ValidationException::withMessages([
                        'status' => 'Hanya reservasi berstatus pending yang bisa disetujui.',
                    ]);
                }

                if ($reservation->payment_status !== 'lunas') {
                    throw ValidationException::withMessages([
                        'payment_status' => 'Reservasi hanya bisa disetujui jika pembayaran sudah lunas.',
                    ]);
                }

                $reservation->status = 'disetujui';
                $reservation->save();
            });

            return back()->with('success', 'Reservasi berhasil disetujui.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Throwable $e) {
            Log::error('Approve reservation error', [
                'reservation_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat menyetujui reservasi.');
        }
    }

    public function reject(Request $request, $id)
    {
        $this->ensureAdmin();

        try {
            DB::transaction(function () use ($request, $id) {
                $reservation = Reservation::where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($reservation->status !== 'pending') {
                    throw ValidationException::withMessages([
                        'status' => 'Hanya reservasi berstatus pending yang bisa ditolak.',
                    ]);
                }

                if ($reservation->payment_status === 'lunas') {
                    throw ValidationException::withMessages([
                        'payment_status' => 'Reservasi yang sudah lunas tidak boleh ditolak dari flow ini. Gunakan flow refund/pembatalan khusus.',
                    ]);
                }

                $reservation->status = 'ditolak';
                $reservation->payment_status = 'ditolak';
                $reservation->payment_note = $request->payment_note ?? 'Reservasi ditolak oleh admin.';
                $reservation->payment_verified_at = now();
                $reservation->save();
            });

            return back()->with('success', 'Reservasi berhasil ditolak.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Throwable $e) {
            Log::error('Reject reservation error', [
                'reservation_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat menolak reservasi.');
        }
    }

    public function history()
    {
        $reservations = Reservation::with('court')
            ->where('user_id', auth()->id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('reservations.history', compact('reservations'));
    }

    public function approvePayment($id)
    {
        $this->ensureAdmin();

        try {
            DB::transaction(function () use ($id) {
                $reservation = Reservation::where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($reservation->payment_status !== 'menunggu_verifikasi') {
                    throw ValidationException::withMessages([
                        'payment_status' => 'Pembayaran ini sudah diproses sebelumnya.',
                    ]);
                }

                if ($reservation->status !== 'pending') {
                    throw ValidationException::withMessages([
                        'status' => 'Hanya reservasi berstatus pending yang bisa diverifikasi pembayarannya.',
                    ]);
                }

                $reservation->payment_status = 'lunas';
                $reservation->payment_note = 'Pembayaran telah diverifikasi admin.';
                $reservation->payment_verified_at = now();
                $reservation->status = 'disetujui';
                $reservation->save();
            });

            return back()->with('success', 'Pembayaran berhasil disetujui.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Throwable $e) {
            Log::error('Approve payment error', [
                'reservation_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat menyetujui pembayaran.');
        }
    }

    public function rejectPayment(Request $request, $id)
    {
        $this->ensureAdmin();

        $request->validate([
            'payment_note' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $reservation = Reservation::where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($reservation->payment_status !== 'menunggu_verifikasi') {
                    throw ValidationException::withMessages([
                        'payment_status' => 'Pembayaran ini sudah diproses sebelumnya.',
                    ]);
                }

                if ($reservation->status !== 'pending') {
                    throw ValidationException::withMessages([
                        'status' => 'Hanya reservasi berstatus pending yang bisa ditolak pembayarannya.',
                    ]);
                }

                $reservation->payment_status = 'ditolak';
                $reservation->payment_note = $request->payment_note ?: 'Bukti pembayaran ditolak oleh admin.';
                $reservation->payment_verified_at = now();
                $reservation->status = 'ditolak';
                $reservation->save();
            });

            return back()->with('success', 'Pembayaran berhasil ditolak.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Throwable $e) {
            Log::error('Reject payment error', [
                'reservation_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Terjadi kesalahan saat menolak pembayaran.');
        }
    }

    private function ensureAdmin(): void
    {
        if (!auth()->guard('admin')->check()) {
            abort(403);
        }
    }
}