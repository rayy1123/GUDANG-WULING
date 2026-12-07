<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = User::where('role', 'customer')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customer.index', compact(
            'customers',
            'search'
        ));
    }

    public function show(User $customer)
    {
        abort_unless($customer->role === 'customer', 404);

        return view('admin.customer.show', compact('customer'));
    }

    public function destroy(User $customer)
    {
        abort_unless($customer->role === 'customer', 404);

        $customer->delete();

        return redirect()
            ->route('admin.customer.index')
            ->with('success', 'Data customer berhasil dihapus.');
    }
    public function edit(User $customer)
{
    abort_unless($customer->role === 'customer', 404);

    return view('admin.customer.edit', compact('customer'));
}

public function update(Request $request, User $customer)
{
    abort_unless($customer->role === 'customer', 404);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $customer->id,
    ]);

    $customer->update($validated);

    return redirect()
        ->route('admin.customer.index')
        ->with('success', 'Data customer berhasil diperbarui.');
}
}
