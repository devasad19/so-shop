<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Supplier List
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('company', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        $suppliers = $query->latest()->paginate(15)->withQueryString();

        return view('backend.owner..suppliers.index', compact('suppliers'));
    }

    // Create Supplier
    public function create()
    {
        return view('backend.owner..suppliers.create');
    }

    // Store Supplier
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'note' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        Supplier::create($validated);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'সরবরাহকারী সফলভাবে যুক্ত হয়েছে।');
    }

    // Edit Supplier
    public function edit(Supplier $supplier)
    {
        return view('backend.owner..suppliers.edit', compact('supplier'));
    }

    // Update Supplier
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'note' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $supplier->update($validated);

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'সরবরাহকারীর তথ্য আপডেট হয়েছে।');
    }

    // Delete Supplier
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()
            ->route('admin.suppliers.index')
            ->with('success', 'সরবরাহকারী মুছে ফেলা হয়েছে।');
    }
}