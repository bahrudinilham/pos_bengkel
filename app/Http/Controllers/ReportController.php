<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display the sales report.
     */
    public function sales(Request $request)
    {
        // Default to current month
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Get daily sales data
        $dailySales = Transaction::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(total) as total_sales'),
                DB::raw('SUM(discount) as total_discount')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Summary statistics
        $summary = [
            'total_transactions' => Transaction::where('status', 'completed')
                ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                ->count(),
            'total_sales' => Transaction::where('status', 'completed')
                ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                ->sum('total'),
            'total_discount' => Transaction::where('status', 'completed')
                ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                ->sum('discount'),
            'average_transaction' => Transaction::where('status', 'completed')
                ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                ->avg('total') ?? 0,
        ];

        // Sales breakdown by type (products vs services)
        $productSales = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'completed')
                  ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
            })
            ->where('item_type', 'product')
            ->sum('subtotal');

        $serviceSales = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'completed')
                  ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
            })
            ->where('item_type', 'service')
            ->sum('subtotal');

        // Top selling products
        $topProducts = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'completed')
                  ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
            })
            ->where('item_type', 'product')
            ->select('product_id', 'item_name', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('product_id', 'item_name')
            ->orderBy('total_sales', 'desc')
            ->limit(10)
            ->get();

        // Top services
        $topServices = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'completed')
                  ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
            })
            ->where('item_type', 'service')
            ->select('service_id', 'item_name', DB::raw('SUM(quantity) as total_quantity'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('service_id', 'item_name')
            ->orderBy('total_sales', 'desc')
            ->limit(10)
            ->get();

        return view('reports.sales', compact(
            'startDate',
            'endDate',
            'dailySales',
            'summary',
            'productSales',
            'serviceSales',
            'topProducts',
            'topServices'
        ));
    }

    /**
     * Display the stock report.
     */
    public function stock(Request $request)
    {
        $query = Product::with('category');

        // Filter options
        $filter = $request->get('filter', 'all');

        switch ($filter) {
            case 'low_stock':
                $query->lowStock();
                break;
            case 'out_of_stock':
                $query->where('stock_quantity', 0);
                break;
            case 'active':
                $query->active();
                break;
        }

        // Category filter
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->orderBy('stock_quantity', 'asc')->paginate(50);

        // Low stock alerts count
        $lowStockCount = Product::lowStock()->active()->count();
        $outOfStockCount = Product::where('stock_quantity', 0)->active()->count();

        // Total inventory value
        $inventoryValue = Product::active()
            ->selectRaw('SUM(stock_quantity * buy_price) as buy_value, SUM(stock_quantity * sell_price) as sell_value')
            ->first();

        $categories = \App\Models\Category::productCategories()->orderBy('name')->get();

        return view('reports.stock', compact(
            'products',
            'filter',
            'lowStockCount',
            'outOfStockCount',
            'inventoryValue',
            'categories'
        ));
    }

    /**
     * Display the mechanic performance report.
     */
    public function mechanics(Request $request)
    {
        // Default to current month
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Get mechanics with their performance stats
        $mechanics = Mechanic::withCount([
            'transactions as completed_transactions' => function ($q) use ($startDate, $endDate) {
                $q->where('status', 'completed')
                  ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
            },
            'transactionItems as service_items' => function ($q) use ($startDate, $endDate) {
                $q->where('item_type', 'service')
                  ->whereHas('transaction', function ($tq) use ($startDate, $endDate) {
                      $tq->where('status', 'completed')
                        ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
                  });
            },
        ])->get();

        // Calculate service revenue for each mechanic
        foreach ($mechanics as $mechanic) {
            $mechanic->service_revenue = TransactionItem::where('mechanic_id', $mechanic->id)
                ->where('item_type', 'service')
                ->whereHas('transaction', function ($q) use ($startDate, $endDate) {
                    $q->where('status', 'completed')
                      ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
                })
                ->sum('subtotal');

            // Calculate commission
            $mechanic->commission = $mechanic->service_revenue * ($mechanic->commission_rate / 100);
        }

        // Sort by service revenue
        $mechanics = $mechanics->sortByDesc('service_revenue')->values();

        return view('reports.mechanics', compact(
            'mechanics',
            'startDate',
            'endDate'
        ));
    }
}
