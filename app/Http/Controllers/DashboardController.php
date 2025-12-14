<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with summary statistics.
     */
    public function index(Request $request)
    {
        // Today's statistics
        $todayStats = [
            'transactions' => Transaction::whereDate('created_at', today())
                ->where('status', 'completed')
                ->count(),
            'revenue' => Transaction::whereDate('created_at', today())
                ->where('status', 'completed')
                ->sum('total'),
        ];

        // This month's statistics
        $monthStats = [
            'transactions' => Transaction::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->where('status', 'completed')
                ->count(),
            'revenue' => Transaction::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->where('status', 'completed')
                ->sum('total'),
        ];

        // Inventory alerts
        $lowStockProducts = Product::lowStock()->active()->get();

        // Recent transactions
        $recentTransactions = Transaction::with(['customer', 'vehicle', 'mechanic'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Quick stats
        $stats = [
            'total_customers' => Customer::count(),
            'total_products' => Product::active()->count(),
            'total_services' => Service::active()->count(),
            'active_mechanics' => Mechanic::active()->count(),
        ];

        return view('dashboard', compact(
            'todayStats',
            'monthStats',
            'lowStockProducts',
            'recentTransactions',
            'stats'
        ));
    }
}
