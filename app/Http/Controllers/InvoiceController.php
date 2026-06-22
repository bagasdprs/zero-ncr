<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\DeliveryNote;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(['deliveryNote.customer'])
            ->latest()
            ->get();

        return Inertia::render('Invoices/Index', [
            'invoices' => $invoices
        ]);
    }

    public function create()
    {
        $deliveryNotes = DeliveryNote::with('customer')
            ->whereStatus('completed')
            ->get();

        return Inertia::render('Invoices/Create', [
            'deliveryNotes' => $deliveryNotes
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number'   => 'required|string|unique:invoices,invoice_number',
            'delivery_note_id' => 'required|exists:delivery_notes,id',
            'total_amount'     => 'required|numeric|min:0',
            'status'           => 'required|in:unpaid,paid',
            'pdf_path'         => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            Invoice::create($validated);

            DB::commit();
            return redirect()->route('invoices.index')->with('success', 'Invoice berhasil diterbitkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menerbitkan invoice: ' . $e->getMessage()]);
        }
    }

    public function show(Invoice $invoice)
    {
        return Inertia::render('Invoices/Show', [
            'invoice' => $invoice->load(['deliveryNote.customer', 'deliveryNote.items.item'])
        ]);
    }

    public function edit(Invoice $invoice)
    {
        $deliveryNotes = DeliveryNote::with('customer')
            ->whereStatus('completed')
            ->get();

        return Inertia::render('Invoices/Edit', [
            'invoice'       => $invoice->load('deliveryNote'),
            'deliveryNotes' => $deliveryNotes
        ]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'invoice_number'   => 'required|string|unique:invoices,invoice_number,' . $invoice->id,
            'delivery_note_id' => 'required|exists:delivery_notes,id',
            'total_amount'     => 'required|numeric|min:0',
            'status'           => 'required|in:unpaid,paid',
            'pdf_path'         => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $invoice->update($validated);

            DB::commit();
            return redirect()->route('invoices.index')->with('success', 'Invoice berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memperbarui invoice: ' . $e->getMessage()]);
        }
    }


    public function destroy(Invoice $invoice)
    {
        try {
            $invoice->delete();
            return redirect()->route('invoices.index')->with('success', 'Invoice berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Invoice gagal dihapus karena terikat dengan data transaksi lain.']);
        }
    }
}
