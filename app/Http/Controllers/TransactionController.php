<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['customer', 'vehicle', 'mechanic', 'user']);

        // Filter by status
        if ($request->has('status') && in_array($request->status, ['pending', 'completed', 'cancelled'])) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search by invoice number or customer name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('vehicle', function ($q) use ($search) {
                      $q->where('license_plate', 'like', "%{$search}%");
                  });
            });
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new transaction (POS Interface).
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $mechanics = Mechanic::active()->orderBy('name')->get();
        $products = Product::active()->with('category')->orderBy('name')->get();
        $services = Service::active()->with('category')->orderBy('name')->get();

        return view('transactions.create', compact(
            'customers',
            'mechanics',
            'products',
            'services'
        ));
    }

    /**
     * Store a newly created transaction in storage.
     * This is the core POS checkout logic with DB transaction for data integrity.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'mechanic_id' => 'nullable|exists:mechanics,id',
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:product,service',
            'items.*.id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.discount' => 'nullable|numeric|min:0',
            'items.*.mechanic_id' => 'nullable|exists:mechanics,id',
            'discount' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $transaction = DB::transaction(function () use ($validated, $request) {
                // Generate unique invoice number
                $invoiceNumber = Transaction::generateInvoiceNumber();

                // Calculate totals and prepare items
                $subtotal = 0;
                $itemsData = [];

                foreach ($validated['items'] as $item) {
                    if ($item['type'] === 'product') {
                        $product = Product::findOrFail($item['id']);
                        
                        // Check stock availability
                        if ($product->stock_quantity < $item['quantity']) {
                            throw ValidationException::withMessages([
                                'items' => "Insufficient stock for {$product->name}. Available: {$product->stock_quantity}",
                            ]);
                        }
                        
                        // Decrement stock
                        $product->decrement('stock_quantity', $item['quantity']);
                        
                        $itemPrice = $product->sell_price;
                        $itemSubtotal = $itemPrice * $item['quantity'];
                        $itemDiscount = $item['discount'] ?? 0;
                        
                        $itemsData[] = [
                            'item_type' => 'product',
                            'product_id' => $product->id,
                            'service_id' => null,
                            'item_name' => $product->name, // Snapshot at transaction time
                            'unit_price' => $itemPrice,
                            'quantity' => $item['quantity'],
                            'discount' => $itemDiscount,
                            'subtotal' => $itemSubtotal - $itemDiscount,
                            'mechanic_id' => $item['mechanic_id'] ?? null,
                        ];
                        
                        $subtotal += $itemSubtotal;
                    } else {
                        // Service
                        $service = Service::findOrFail($item['id']);
                        
                        $itemPrice = $service->price;
                        $itemSubtotal = $itemPrice * $item['quantity'];
                        $itemDiscount = $item['discount'] ?? 0;
                        
                        $itemsData[] = [
                            'item_type' => 'service',
                            'product_id' => null,
                            'service_id' => $service->id,
                            'item_name' => $service->name, // Snapshot at transaction time
                            'unit_price' => $itemPrice,
                            'quantity' => $item['quantity'],
                            'discount' => $itemDiscount,
                            'subtotal' => $itemSubtotal - $itemDiscount,
                            // Use per-item mechanic if set, otherwise use primary mechanic
                            'mechanic_id' => $item['mechanic_id'] ?? $validated['mechanic_id'] ?? null,
                        ];
                        
                        $subtotal += $itemSubtotal;
                    }
                }

                // Calculate final amounts
                $discount = $validated['discount'] ?? 0;
                $total = $subtotal - $discount;
                $paidAmount = $validated['paid_amount'];
                $changeAmount = $paidAmount - $total;

                // Validate payment
                if ($paidAmount < $total) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Paid amount cannot be less than total.',
                    ]);
                }

                // Create transaction record
                $transaction = Transaction::create([
                    'invoice_number' => $invoiceNumber,
                    'user_id' => auth()->id(),
                    'customer_id' => $validated['customer_id'],
                    'vehicle_id' => $validated['vehicle_id'],
                    'mechanic_id' => $validated['mechanic_id'],
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => 0, // Tax can be implemented if needed
                    'total' => $total,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $changeAmount,
                    'status' => 'completed',
                    'notes' => $validated['notes'],
                ]);

                // Create transaction items
                foreach ($itemsData as $itemData) {
                    $transaction->items()->create($itemData);
                }

                return $transaction;
            });

            // Success response
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaction completed successfully!',
                    'transaction' => $transaction->load(['items', 'customer', 'vehicle', 'mechanic']),
                    'redirect' => route('transactions.show', $transaction),
                ]);
            }

            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Transaction completed successfully!');

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction failed: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Transaction failed: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['items.product', 'items.service', 'items.mechanic', 'customer', 'vehicle', 'mechanic', 'user']);
        
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the invoice for printing.
     */
    public function invoice(Transaction $transaction)
    {
        $transaction->load(['items.product', 'items.service', 'customer', 'vehicle', 'mechanic', 'user']);
        
        return view('transactions.invoice', compact('transaction'));
    }

    /**
     * Show the thermal printer friendly invoice.
     */
    public function print(Transaction $transaction)
    {
        $transaction->load(['items', 'customer', 'vehicle', 'mechanic', 'user']);
        
        return view('transactions.print', compact('transaction'));
    }

    /**
     * Cancel a transaction.
     * This restores product stock that was decremented.
     */
    public function cancel(Transaction $transaction)
    {
        if ($transaction->status === 'cancelled') {
            return redirect()->back()
                ->with('error', 'Transaction is already cancelled.');
        }

        DB::transaction(function () use ($transaction) {
            // Restore product stock
            foreach ($transaction->items as $item) {
                if ($item->isProduct() && $item->product) {
                    $item->product->increment('stock_quantity', $item->quantity);
                }
            }

            // Update transaction status
            $transaction->update(['status' => 'cancelled']);
        });

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction cancelled. Stock has been restored.');
    }
}
