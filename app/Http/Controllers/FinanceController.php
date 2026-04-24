<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->get('from_date', date('Y-m-01'));
        $toDate = $request->get('to_date', date('Y-m-d'));

        // Income (Cash-in) from Invoices
        $cashIn = Invoice::whereBetween('date', [$fromDate, $toDate])->sum('total_amount');

        // Expenses (Cash-out & Operational)
        $cashOut = Expense::where('category', 'cash_out')
            ->whereBetween('date', [$fromDate, $toDate])
            ->sum('total_amount');
            
        $operational = Expense::where('category', 'operational')
            ->whereBetween('date', [$fromDate, $toDate])
            ->sum('total_amount');

        $netIncome = $cashIn - ($cashOut + $operational);

        // List of Expenses for table
        $expenses = Expense::whereBetween('date', [$fromDate, $toDate])
            ->orderBy('date', 'desc')
            ->get();

        return view('finance.index', compact(
            'cashIn', 'cashOut', 'operational', 'netIncome', 
            'expenses', 'fromDate', 'toDate'
        ));
    }

    public function storeExpense(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required',
            'quantity' => 'required|numeric',
            'price' => 'required|numeric',
            'category' => 'required|in:cash_out,operational',
        ]);

        Expense::create([
            'date' => $request->date,
            'description' => $request->description,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'total_amount' => $request->quantity * $request->price,
            'category' => $request->category,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Data pengeluaran berhasil disimpan');
    }

    public function destroyExpense($id)
    {
        Expense::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data pengeluaran berhasil dihapus');
    }

    public function report(Request $request)
    {
        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        $cashIn = Invoice::whereBetween('date', [$fromDate, $toDate])->get();
        $expenses = Expense::whereBetween('date', [$fromDate, $toDate])->get();

        $totalCashIn = $cashIn->sum('total_amount');
        $totalCashOut = $expenses->where('category', 'cash_out')->sum('total_amount');
        $totalOperational = $expenses->where('category', 'operational')->sum('total_amount');

        return view('finance.report', compact(
            'cashIn', 'expenses', 'totalCashIn', 'totalCashOut', 
            'totalOperational', 'fromDate', 'toDate'
        ));
    }
}
