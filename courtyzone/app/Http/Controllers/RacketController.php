<?php

namespace App\Http\Controllers;

use App\Models\Racket;
use Illuminate\Http\Request;

class RacketController extends Controller
{ 
public function userIndex()
{
    $rackets = Racket::where('stock', '>', 0)->get();

    return view('rackets.index', compact('rackets'));
}

    public function index()
    {
        $rackets = Racket::all();
        return view('admin.rackets.index', compact('rackets'));
    }

    public function create()
    {
        return view('admin.rackets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'stock' => 'required|integer',
            'price' => 'required|integer',
        ]);

        Racket::create([
            'name' => $request->name,
            'stock' => $request->stock,
            'price' => $request->price,
            'status' => 'tersedia',
        ]);

        return redirect()->route('admin.rackets.index')
            ->with('success', 'Raket berhasil ditambahkan');
    }

    public function edit(Racket $racket)
    {
        return view('admin.rackets.edit', compact('racket'));
    }

    public function update(Request $request, Racket $racket)
    {
        $request->validate([
            'name' => 'required',
            'stock' => 'required|integer',
            'price' => 'required|integer',
        ]);

        $racket->update([
            'name' => $request->name,
            'stock' => $request->stock,
            'price' => $request->price,
        ]);

        return redirect()->route('admin.rackets.index')
            ->with('success', 'Raket berhasil diupdate');
    }

    public function destroy(Racket $racket)
    {
        $racket->delete();

        return redirect()->route('admin.rackets.index')
            ->with('success', 'Raket berhasil dihapus');
    }
}