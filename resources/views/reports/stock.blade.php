<x-app-layout>
    @section('title', 'Laporan Stok')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Stok</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm text-gray-500">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($summary['total_products']) }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm text-gray-500">Nilai Inventori</p>
                    <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($summary['total_value'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-yellow-50 rounded-xl shadow-sm border border-yellow-200 p-6">
                    <p class="text-sm text-yellow-700">Stok Menipis</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ number_format($summary['low_stock_count']) }}</p>
                </div>
                <div class="bg-red-50 rounded-xl shadow-sm border border-red-200 p-6">
                    <p class="text-sm text-red-700">Stok Habis</p>
                    <p class="text-3xl font-bold text-red-600">{{ number_format($summary['out_of_stock_count']) }}</p>
                </div>
            </div>

            <!-- Filter -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                <form method="GET" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter</label>
                        <select name="filter" class="rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Produk</option>
                            <option value="low_stock" {{ request('filter') === 'low_stock' ? 'selected' : '' }}>Stok Menipis</option>
                            <option value="out_of_stock" {{ request('filter') === 'out_of_stock' ? 'selected' : '' }}>Stok Habis</option>
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">Filter</button>
                </form>
            </div>

            <!-- Products Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stok</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Min. Stok</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Harga Beli</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Nilai Stok</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($products as $product)
                            <tr class="hover:bg-gray-50 {{ $product->stock_quantity == 0 ? 'bg-red-50' : ($product->isLowStock() ? 'bg-yellow-50' : '') }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->sku }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $product->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->category->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span class="{{ $product->stock_quantity == 0 ? 'text-red-600 font-bold' : ($product->isLowStock() ? 'text-yellow-600 font-semibold' : '') }}">
                                        {{ $product->stock_quantity }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-gray-500">{{ $product->min_stock }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">Rp {{ number_format($product->buy_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-medium">Rp {{ number_format($product->stock_quantity * $product->buy_price, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">Tidak ada produk</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($products->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $products->links() }}</div>@endif
            </div>
        </div>
    </div>
</x-app-layout>
