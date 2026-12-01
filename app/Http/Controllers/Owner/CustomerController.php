<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessUser;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private function businessId(): int
    {
        $membership = BusinessUser::where('user_id', auth()->id())
            ->where('role', 'owner')
            ->where('status', 'active')
            ->first();

        abort_unless($membership, 403);

        return (int) $membership->business_id;
    }

    /**
     * Customer List
     */
    public function index(Request $request)
    {
        $businessId = $this->businessId();

        $query = Customer::where('business_id', $businessId);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $customers = $query->latest()
            ->paginate(20)
            ->withQueryString();

        $totalCustomers = Customer::where('business_id', $businessId)->count();

        $activeCustomers = Customer::where('business_id', $businessId)
            ->where('status', true)
            ->count();

        return view('backend.owner.customers.index', compact(
            'customers',
            'totalCustomers',
            'activeCustomers'
        ));
    }

    /**
     * Create Customer
     */
    public function create()
    {
        $this->businessId();

        return view('backend.owner.customers.create');
    }

    /**
     * Store Customer
     */
    public function store(Request $request)
    {
        $businessId = $this->businessId();

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'email'   => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'note'    => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'কাস্টমারের নাম আবশ্যক।',
            'email.email'   => 'সঠিক Email দিন।',
        ]);

        Customer::create([
            ...$validated,
            'business_id' => $businessId,
            'status' => true,
        ]);

        return redirect()
            ->route('owner.customers.index')
            ->with('success', 'কাস্টমার সফলভাবে যোগ করা হয়েছে।');
    }

    /**
     * Edit Customer
     */
    public function edit(Customer $customer)
    {
        abort_unless(
            (int) $customer->business_id === $this->businessId(),
            403
        );

        return view('backend.owner.customers.edit', compact('customer'));
    }

    /**
     * Update Customer
     */
    public function update(Request $request, Customer $customer)
    {
        abort_unless(
            (int) $customer->business_id === $this->businessId(),
            403
        );

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
            'email'   => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'note'    => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'কাস্টমারের নাম আবশ্যক।',
            'email.email'   => 'সঠিক Email দিন।',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('owner.customers.index')
            ->with('success', 'কাস্টমারের তথ্য আপডেট হয়েছে।');
    }

    /**
     * Toggle Customer Status
     */
    public function toggleStatus(Customer $customer)
    {
        abort_unless(
            (int) $customer->business_id === $this->businessId(),
            403
        );

        $customer->update([
            'status' => !$customer->status,
        ]);

        return redirect()
            ->route('owner.customers.index')
            ->with('success', 'কাস্টমারের Status পরিবর্তন হয়েছে।');
    }

    /**
     * Delete Customer
     */
    public function destroy(Customer $customer)
    {
        abort_unless(
            (int) $customer->business_id === $this->businessId(),
            403
        );

        $customer->delete();

        return redirect()
            ->route('owner.customers.index')
            ->with('success', 'কাস্টমার মুছে ফেলা হয়েছে।');
    }
}