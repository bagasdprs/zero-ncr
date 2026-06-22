<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNoteItem;
use App\Models\DeliveryNote;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Database\QueryException;

class DeliveryNoteItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deliveryNoteItems = DeliveryNoteItem::with(['deliveryNote', 'item'])->latest()->get();
        return Inertia::render('DeliveryNoteItems/Index', ['deliveryNoteItems' => $deliveryNoteItems]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('DeliveryNoteItems/Create', [
            'deliveryNotes' => DeliveryNote::all(['id', 'document_number']),
            'items'         => Item::all(['id', 'name', 'code']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'delivery_note_id' => 'required|exists:delivery_notes,id',
            'item_id'          => 'required|exists:items,id',
            'quantity'         => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            DeliveryNoteItem::create($validated);

            DB::commit();
            return redirect()->route('delivery-note-items.index')->with('success', 'Item Surat Jalan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menambahkan Item Surat Jalan: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DeliveryNoteItem $deliveryNoteItem)
    {
        return Inertia::render('DeliveryNoteItems/Show', [
            'deliveryNoteItem' => $deliveryNoteItem->load(['deliveryNote', 'item'])
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DeliveryNoteItem $deliveryNoteItem)
    {
        return Inertia::render('DeliveryNoteItems/Edit', [
            'deliveryNoteItem' => $deliveryNoteItem->load(['deliveryNote', 'item']),
            'deliveryNotes'    => DeliveryNote::all(['id', 'document_number']),
            'items'            => Item::all(['id', 'name', 'code']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DeliveryNoteItem $deliveryNoteItem)
    {
        $validated = $request->validate([
            'delivery_note_id' => 'required|exists:delivery_notes,id',
            'item_id'          => 'required|exists:items,id',
            'quantity'         => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $deliveryNoteItem->update($validated);

            DB::commit();
            return redirect()->route('delivery-note-items.index')->with('success', 'Item Surat Jalan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memperbarui Item Surat Jalan: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeliveryNoteItem $deliveryNoteItem)
    {
        try {
            $deliveryNoteItem->delete();
            return redirect()->route('delivery-note-items.index')->with('success', 'Item Surat Jalan berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Gagal menghapus Item Surat Jalan: ' . $e->getMessage()]);
        }
    }
}
