<x-app-layout>
    @section('title', $mechanic->name)
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $mechanic->name }}</h2></x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Info Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold mb-4">Informasi Mekanik</h3>
                    <dl class="space-y-3">
                        <div><dt class="text-sm text-gray-500">Nama</dt><dd class="font-medium">{{ $mechanic->name }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Telepon</dt><dd>{{ $mechanic->phone ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Alamat</dt><dd>{{ $mechanic->address ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Komisi</dt><dd>{{ number_format($mechanic->commission_rate, 1) }}%</dd></div>
                        <div><dt class="text-sm text-gray-500">Status</dt><dd><span class="inline-flex px-2 py-1 text-xs rounded-full font-medium {{ $mechanic->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">{{ $mechanic->is_active ? 'Aktif' : 'Nonaktif' }}</span></dd></div>
                    </dl>
                </div>

                <!-- Stats -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_transactions'] }}</p>
                            <p class="text-sm text-gray-500">Total Transaksi</p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['this_month_transactions'] }}</p>
                            <p class="text-sm text-gray-500">Bulan Ini</p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_service_items'] }}</p>
                            <p class="text-sm text-gray-500">Item Jasa</p>
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-lg font-semibold">Transaksi Terbaru</h3></div>
                        <div class="divide-y divide-gray-100">
                            @forelse($recentTransactions as $trx)
                                <a href="{{ route('transactions.show', $trx) }}" class="block px-6 py-3 hover:bg-gray-50">
                                    <div class="flex justify-between">
                                        <div>
                                            <p class="font-medium">{{ $trx->invoice_number }}</p>
                                            <p class="text-sm text-gray-500">{{ $trx->customer?->name ?? '-' }} · {{ $trx->vehicle?->license_plate ?? '-' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-medium">Rp {{ number_format($trx->total, 0, ',', '.') }}</p>
                                            <p class="text-xs text-gray-400">{{ $trx->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <p class="px-6 py-8 text-center text-gray-500">Belum ada transaksi</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
