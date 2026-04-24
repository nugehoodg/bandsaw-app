<?php

namespace App\Http\Controllers;

use App\Models\Plank;
use App\Models\Invoice;
use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Inventory Stats
        $totalStock = Plank::sum('quantity');
        $lowStockItems = Plank::where('quantity', '<', 5)->get();
        
        // 2. Production Stats
        $todayProduction = Plank::whereDate('created_at', today())->sum('quantity');
        
        // 3. Sales Stats
        $thisMonth = Carbon::now()->startOfMonth();
        $monthlySalesCount = Invoice::where('date', '>=', $thisMonth)->count();
        $monthlyRevenue = Invoice::where('date', '>=', $thisMonth)->sum('total_amount');
        
        // 4. Finance Quick View
        $monthlyExpense = Expense::where('date', '>=', $thisMonth)->sum('total_amount');
        $netProfit = $monthlyRevenue - $monthlyExpense;

        // 5. Recent Activity
        $recentInvoices = Invoice::latest()->take(5)->get();
        $recentPlanks = Plank::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalStock',
            'todayProduction',
            'lowStockItems',
            'monthlySalesCount',
            'monthlyRevenue',
            'netProfit',
            'recentInvoices',
            'recentPlanks'
        ));
    }
}