<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Database\QueryException;

class CustomerController extends Controller
{

    public function index()
    {
        $customers = Customer::latest()->get();

        return Inertia::render('Customers/Index', [
            'customers' => $customers
        ]);
    }

    public function create()
    {
        return Inertia::render('Customers/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'         => 'required|string|unique:customers,code',
            'name'         => 'required|string|max:255',
            'address'      => 'required|string|max:500',
            'phone_number' => 'required|string|max:20',
        ]);

        try {
            Customer::create($validated);
            return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan customer: ' . $e->getMessage()]);
        }
    }

    public function show(Customer $customer)
    {
        return Inertia::render('Customers/Show', [
            'customer' => $customer
        ]);
    }

    public function edit(Customer $customer)
    {
        return Inertia::render('Customers/Edit', [
            'customer' => $customer
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'code'         => 'required|string|unique:customers,code,' . $customer->id,
            'name'         => 'required|string|max:255',
            'address'      => 'required|string|max:500',
            'phone_number' => 'required|string|max:20',
        ]);

        try {
            $customer->update($validated);
            return redirect()->route('customers.index')->with('success', 'Customer berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memperbarui customer: ' . $e->getMessage()]);
        }
    }


    public function destroy(Customer $customer)
    {
        try {
            $customer->delete();
            return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus.');
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Customer tidak bisa dihapus karena memiliki riwayat Surat Jalan.']);
        }
    }
}
