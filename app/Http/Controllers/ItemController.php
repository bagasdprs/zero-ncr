<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Database\QueryException;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::latest()->get();
        return Inertia::render('Items/Index', [
            'items' => $items
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Items/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Request
        $validated = $request->validate([
            'code'  => 'required|string|unique:items,code',
            'name'  => 'required|string|max:255',
            'unit'  => 'required|in:Pcs,Kg,Box,Liter,Roll',
            'price' => 'required|numeric|min:0',
        ]);

        // 4. Error Handling
        try {
            Item::create($validated);
            return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan barang: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return Inertia::render('Items/Show', [
            'item' => $item
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        return Inertia::render('Items/Show', [
            'item' => $item
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        // Validasi update
        $validated = $request->validate([
            'code'  => 'required|string|unique:items,code,' . $item->id,
            'name'  => 'required|string|max:255',
            'unit'  => 'required|in:Pcs,Kg,Box,Liter,Roll',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            $item->update($validated);
            return redirect()->route('items.index')->with('success', 'Barang berhasil diupdate.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal mengupdate barang: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        try {
            $item->delete();
            return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Barang tidak bisa dihapus karena sedang digunakan dalam transaksi.']);
        }
    }
}
