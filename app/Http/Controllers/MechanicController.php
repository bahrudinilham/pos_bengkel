<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use App\Models\Transaction;
use Illuminate\Http\Request;

class MechanicController extends Controller
{
    /**
     * Display a listing of the mechanics.
     */
    public function index(Request $request)
    {
        $query = Mechanic::query();

        // Filter by active status
        if ($request->has('active')) {
            $query->where('is_active', $request->active === 'true');
        }

        // Search by name or phone
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $mechanics = $query->orderBy('name')->paginate(15);

        return view('mechanics.index', compact('mechanics'));
    }

    /**
     * Show the form for creating a new mechanic.
     */
    public function create()
    {
        return view('mechanics.create');
    }

    /**
     * Store a newly created mechanic in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Mechanic::create($validated);

        return redirect()->route('mechanics.index')
            ->with('success', 'Mechanic created successfully.');
    }

    /**
     * Display the specified mechanic.
     */
    public function show(Mechanic $mechanic)
    {
        // Get recent transactions
        $recentTransactions = $mechanic->transactions()
            ->with(['customer', 'vehicle'])
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();

        // Calculate performance stats
        $stats = [
            'total_transactions' => $mechanic->transactions()->where('status', 'completed')->count(),
            'total_service_items' => $mechanic->transactionItems()->count(),
            'this_month_transactions' => $mechanic->transactions()
                ->where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        return view('mechanics.show', compact('mechanic', 'recentTransactions', 'stats'));
    }

    /**
     * Show the form for editing the specified mechanic.
     */
    public function edit(Mechanic $mechanic)
    {
        return view('mechanics.edit', compact('mechanic'));
    }

    /**
     * Update the specified mechanic in storage.
     */
    public function update(Request $request, Mechanic $mechanic)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $mechanic->update($validated);

        return redirect()->route('mechanics.index')
            ->with('success', 'Mechanic updated successfully.');
    }

    /**
     * Remove the specified mechanic from storage.
     */
    public function destroy(Mechanic $mechanic)
    {
        // Check if mechanic has been assigned to transactions
        if ($mechanic->transactions()->exists() || $mechanic->transactionItems()->exists()) {
            return redirect()->route('mechanics.index')
                ->with('error', 'Cannot delete mechanic that has transaction history. Consider deactivating instead.');
        }

        $mechanic->delete();

        return redirect()->route('mechanics.index')
            ->with('success', 'Mechanic deleted successfully.');
    }
}
