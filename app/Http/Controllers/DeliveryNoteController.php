<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use App\Models\Item;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DeliveryNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deliveryNotes = DeliveryNote::with(['customer', 'driver'])->latest()->get();
        return Inertia::render('DeliveryNotes/Index', ['deliveryNotes' => $deliveryNotes]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('DeliveryNotes/Create', [
            'customers' => Customer::all(['id', 'name']),
            'drivers' => User::whereRole('driver')->get(['id', 'name']),
            'items'     => Item::all(['id', 'name', 'code']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_number' => 'required|string|unique:delivery_notes',
            'customer_id'     => 'required|exists:customers,id',
            'driver_id'       => 'required|exists:users,id',
            'items'           => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $deliveryNote = DeliveryNote::create([
                'document_number' => $validated['document_number'],
                'customer_id'     => $validated['customer_id'],
                'driver_id'       => $validated['driver_id'],
                'status'          => 'pending',
            ]);

            $itemsToInsert = [];
            foreach ($validated['items'] as $item) {
                $itemsToInsert[] = [
                    'item_id'  => $item['item_id'],
                    'quantity' => $item['quantity'],
                ];
            }
            $deliveryNote->items()->createMany($itemsToInsert);

            DB::commit();
            return redirect()->route('delivery-notes.index')->with('success', 'Surat Jalan berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal membuat Surat Jalan: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DeliveryNote $deliveryNote)
    {
        $deliveryNote->load(['customer', 'driver', 'items.item']);
        return Inertia::render('DeliveryNotes/Show', ['deliveryNote' => $deliveryNote]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DeliveryNote $deliveryNote)
    {
        $deliveryNote->load(['customer', 'driver', 'items.item']);
        return Inertia::render('DeliveryNotes/Edit', [
            'deliveryNote' => $deliveryNote,
            'customers' => Customer::all(['id', 'name']),
            'drivers' => User::whereRole('driver')->get(['id', 'name']),
            'items'     => Item::all(['id', 'name', 'code']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DeliveryNote $deliveryNote)
    {
        $validated = $request->validate([
            'document_number' => 'required|string|unique:delivery_notes,document_number,' . $deliveryNote->id,
            'customer_id'     => 'required|exists:customers,id',
            'driver_id'       => 'required|exists:users,id',
            'status'          => 'required|in:pending,on_delivery,completed',
            'items'           => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $deliveryNote->update([
                'document_number' => $validated['document_number'],
                'customer_id'     => $validated['customer_id'],
                'driver_id'       => $validated['driver_id'],
                'status'          => $validated['status'],
            ]);

            $deliveryNote->items()->delete();

            $itemsToInsert = [];
            foreach ($validated['items'] as $item) {
                $itemsToInsert[] = [
                    'item_id'  => $item['item_id'],
                    'quantity' => $item['quantity'],
                ];
            }
            $deliveryNote->items()->createMany($itemsToInsert);

            DB::commit();
            return redirect()->route('delivery-notes.index')->with('success', 'Surat Jalan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memperbarui Surat Jalan: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeliveryNote $deliveryNote)
    {
        try {
            DB::beginTransaction();

            $deliveryNote->items()->delete();

            $deliveryNote->delete();

            DB::commit();
            return redirect()->route('delivery-notes.index')->with('success', 'Surat Jalan beserta detailnya berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menghapus Surat Jalan karena sudah terikat dengan transaksi lain.']);
        }
    }
}
