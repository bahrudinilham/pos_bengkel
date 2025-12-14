<x-app-layout>
    @section('title', 'Laporan Penjualan')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Penjualan</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                <form method="GET" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">Filter</button>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm text-gray-500">Total Transaksi</p>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($summary['total_transactions']) }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm text-gray-500">Total Pendapatan</p>
                    <p class="text-3xl font-bold text-green-600">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm text-gray-500">Pendapatan Produk</p>
                    <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($summary['product_revenue'], 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm text-gray-500">Pendapatan Jasa</p>
                    <p class="text-3xl font-bold text-purple-600">Rp {{ number_format($summary['service_revenue'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Top Products -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-lg font-semibold">Produk Terlaris</h3></div>
                    <div class="divide-y divide-gray-100">
                        @forelse($topProducts as $item)
                            <div class="px-6 py-3 flex justify-between">
                                <span>{{ $item->item_name }}</span>
                                <span class="font-medium">{{ $item->total_sold }} terjual</span>
                            </div>
                        @empty
                            <p class="px-6 py-8 text-center text-gray-500">Tidak ada data</p>
                        @endforelse
                    </div>
                </div>

                <!-- Top Services -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-lg font-semibold">Jasa Terlaris</h3></div>
                    <div class="divide-y divide-gray-100">
                        @forelse($topServices as $item)
                            <div class="px-6 py-3 flex justify-between">
                                <span>{{ $item->item_name }}</span>
                                <span class="font-medium">{{ $item->total_sold }} kali</span>
                            </div>
                        @empty
                            <p class="px-6 py-8 text-center text-gray-500">Tidak ada data</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Daily Sales Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-lg font-semibold">Penjualan Harian</h3></div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Transaksi</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($dailySales as $day)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($day->date)->isoFormat('dddd, D MMM Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">{{ $day->count }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-medium">Rp {{ number_format($day->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-6 py-12 text-center text-gray-500">Tidak ada data penjualan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
