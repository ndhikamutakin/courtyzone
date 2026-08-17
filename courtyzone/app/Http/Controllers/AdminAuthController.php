<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Court;
use App\Models\Reservation;
use App\Models\RacketRental;
use App\Models\Racket;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only(
            'email',
            'password'
        );

        if (Auth::guard('admin')->attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()->with(
            'error',
            'Email atau password salah'
        );
    }

    public function dashboard()
{
$totalCourts = Court::count();

$totalReservations = Reservation::count();

$totalRackets = Racket::count();

$totalRentals = RacketRental::count();

$latestReservations = Reservation::with([
        'user',
        'court'
    ])
    ->orderBy('id', 'desc')
    ->take(5)
    ->get();

$latestRentals = RacketRental::orderBy('id', 'desc')
    ->take(5)
    ->get();

return view(
    'admin.dashboard',
    compact(
        'totalCourts',
        'totalReservations',
        'totalRackets',
        'totalRentals',
        'latestReservations',
        'latestRentals'
    )
);

}
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}