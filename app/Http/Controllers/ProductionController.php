<?php

namespace App\Http\Controllers;

use App\Models\Plank;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index(Request $request)
    {
        $planks = Plank::all();
        
        $todayProduction = \App\Models\StockMovement::where('type', 'in')
            ->whereDate('date', today())
            ->sum('quantity');

        $recentMovements = \App\Models\StockMovement::with('plank')
            ->latest()
            ->limit(10)
            ->get();

        return view('production.index', compact(
            'planks',
            'todayProduction',
            'recentMovements'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'production' => 'required|array',
            'production.*.quantity' => 'nullable|integer|min:1',
            'production_date' => 'required|date',
        ]);

        $date = $request->production_date;
        $count = 0;

        foreach ($request->production as $plankId => $data) {
            if (!empty($data['quantity'])) {
                $plank = Plank::findOrFail($plankId);
                $quantity = $data['quantity'];

                // Update plank total quantity
                $plank->increment('quantity', $quantity);

                // Record movement
                $plank->movements()->create([
                    'type' => 'in',
                    'quantity' => $quantity,
                    'date' => $date
                ]);
                
                $count++;
            }
        }

        if ($count === 0) {
            return back()->with('warning', 'Tidak ada produksi yang dicatat. Silakan masukkan setidaknya satu jumlah.');
        }

        return redirect()->route('production.index')
            ->with('success', "Berhasil mencatat produksi untuk $count item.");
    }
}