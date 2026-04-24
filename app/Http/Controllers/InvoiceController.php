<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Plank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    public function report(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date',
        ]);

        $invoices = Invoice::whereBetween('date', [$request->from_date, $request->to_date])
            ->orderBy('date', 'asc')
            ->get();

        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        return view('invoices.report', compact('invoices', 'fromDate', 'toDate'));
    }

    public function create()
    {
        $planks = Plank::where('quantity', '>', 0)->get();
        $nextInvoiceNumber = $this->generateInvoiceNumber();
        return view('invoices.create', compact('planks', 'nextInvoiceNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.plank_id' => 'required|exists:planks,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $invoice = Invoice::create([
                    'invoice_number' => $this->generateInvoiceNumber(),
                    'customer_name' => $request->customer_name,
                    'customer_address' => $request->customer_address,
                    'customer_phone' => $request->customer_phone,
                    'payment_method' => $request->payment_method,
                    'is_paid' => $request->has('is_paid'),
                    'total_amount' => 0,
                    'date' => $request->date,
                ]);

                $total = 0;
                foreach ($request->items as $itemData) {
                    $plank = Plank::findOrFail($itemData['plank_id']);
                    
                    if ($plank->quantity < $itemData['quantity']) {
                        throw new \Exception("Stok tidak mencukupi untuk " . $plank->type . " (ID: " . $plank->id . ")");
                    }

                    $subtotal = $itemData['quantity'] * $itemData['price'];
                    $invoice->items()->create([
                        'plank_id' => $plank->id,
                        'quantity' => $itemData['quantity'],
                        'price' => $itemData['price'],
                        'subtotal' => $subtotal,
                    ]);

                    // Decrement stock
                    $plank->decrement('quantity', $itemData['quantity']);
                    
                    // Record movement OUT
                    $plank->movements()->create([
                        'type' => 'out',
                        'quantity' => $itemData['quantity'],
                        'date' => $request->date
                    ]);

                    $total += $subtotal;
                }

                $invoice->update(['total_amount' => $total]);

                return redirect()->route('invoices.show', $invoice->id)
                    ->with('print', true)
                    ->with('success', 'Invoice berhasil disimpan');
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('items.plank');
        return view('invoices.show', compact('invoice'));
    }

    public function destroy($id)
    {
        try {
            $invoice = Invoice::findOrFail($id);
            
            // Delete items first to be safe
            DB::table('invoice_items')->where('invoice_id', $id)->delete();
            
            $invoice->delete();

            return redirect()->route('invoices.index')->with('success', 'Invoice berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('invoices.index')->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }

    private function generateInvoiceNumber()
    {
        $prefix = 'INV-' . date('y-md');
        $lastInvoice = Invoice::where('invoice_number', 'like', $prefix . '%')->latest()->first();
        
        if ($lastInvoice) {
            $lastNumber = intval(substr($lastInvoice->invoice_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . '-' . $newNumber;
    }
}
