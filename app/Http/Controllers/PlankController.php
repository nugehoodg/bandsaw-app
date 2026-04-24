<?php

namespace App\Http\Controllers;

use App\Models\Plank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlankController extends Controller
{
    public function index()
    {
        $planks = Plank::latest()->get();
        return view('planks.index', compact('planks'));
    }

    public function create()
    {
        return view('planks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'length' => 'required|numeric',
            'width' => 'required|numeric',
            'thickness' => 'required|numeric',
            'quantity' => 'required|integer',
            'production_date' => 'required|date',
        ]);

        Plank::create($request->all());

        return redirect('/planks')
            ->with('success', 'Papan berhasil ditambahkan');
    }

    public function edit(Plank $plank)
    {
        return view('planks.edit', compact('plank'));
    }

    public function update(Request $request, Plank $plank)
    {
        $request->validate([
            'type' => 'required',
            'length' => 'required|numeric',
            'width' => 'required|numeric',
            'thickness' => 'required|numeric',
            'quantity' => 'required|integer',
            'production_date' => 'required|date',
        ]);

        $plank->update($request->all());

        return redirect('/planks')
            ->with('success', 'Papan berhasil diperbarui');
    }

    public function destroy($id)
    {
        try {
            $plank = Plank::findOrFail($id);
            
            // Delete related movements manually just to be sure
            DB::table('stock_movements')->where('plank_id', $id)->delete();
            
            // Delete invoice items manually
            DB::table('invoice_items')->where('plank_id', $id)->delete();

            $plank->delete();

            return redirect('/planks')->with('success', 'Papan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect('/planks')->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}