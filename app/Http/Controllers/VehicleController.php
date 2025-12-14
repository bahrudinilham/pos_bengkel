<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the vehicles.
     */
    public function index(Request $request)
    {
        $query = Vehicle::with('customer');

        // Filter by customer
        if ($request->has('customer_id') && $request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        // Search by license plate, brand, or model
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('license_plate', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->orderBy('license_plate')->paginate(15);
        $customers = Customer::orderBy('name')->get();

        return view('vehicles.index', compact('vehicles', 'customers'));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create(Request $request)
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomerId = $request->get('customer_id');
        
        return view('vehicles.create', compact('customers', 'selectedCustomerId'));
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'license_plate' => 'required|string|max:20|unique:vehicles,license_plate',
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'year' => 'nullable|string|max:4',
            'color' => 'nullable|string|max:30',
            'notes' => 'nullable|string',
        ]);

        // Normalize license plate to uppercase
        $validated['license_plate'] = strtoupper($validated['license_plate']);

        $vehicle = Vehicle::create($validated);

        // If this is an AJAX request (from POS), return JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'vehicle' => $vehicle->load('customer'),
            ]);
        }

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle created successfully.');
    }

    /**
     * Display the specified vehicle with service history.
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['customer', 'transactions' => function ($query) {
            $query->with(['items', 'mechanic', 'user'])
                  ->orderBy('created_at', 'desc');
        }]);

        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(Vehicle $vehicle)
    {
        $customers = Customer::orderBy('name')->get();
        return view('vehicles.edit', compact('vehicle', 'customers'));
    }

    /**
     * Update the specified vehicle in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'license_plate' => 'required|string|max:20|unique:vehicles,license_plate,' . $vehicle->id,
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'year' => 'nullable|string|max:4',
            'color' => 'nullable|string|max:30',
            'notes' => 'nullable|string',
        ]);

        // Normalize license plate to uppercase
        $validated['license_plate'] = strtoupper($validated['license_plate']);

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle updated successfully.');
    }

    /**
     * Remove the specified vehicle from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        // Check if vehicle has transactions
        if ($vehicle->transactions()->exists()) {
            return redirect()->route('vehicles.index')
                ->with('error', 'Cannot delete vehicle with transaction history.');
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle deleted successfully.');
    }

    /**
     * Display the service history for a vehicle.
     */
    public function history(Vehicle $vehicle)
    {
        $transactions = $vehicle->serviceHistory()->paginate(20);
        
        return view('vehicles.history', compact('vehicle', 'transactions'));
    }

    /**
     * Search vehicle by license plate.
     */
    public function searchByPlate(Request $request, string $licensePlate)
    {
        $vehicle = Vehicle::with('customer')
            ->where('license_plate', 'like', "%{$licensePlate}%")
            ->first();

        if (!$vehicle) {
            return response()->json([
                'success' => false,
                'message' => 'Vehicle not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'vehicle' => $vehicle,
        ]);
    }
}
