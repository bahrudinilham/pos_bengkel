<x-app-layout>
    @section('title', $customer->name)
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $customer->name }}</h2>
            <a href="{{ route('vehicles.create', ['customer_id' => $customer->id]) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Kendaraan
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Customer Info -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold mb-4">Informasi Pelanggan</h3>
                    <dl class="space-y-3">
                        <div><dt class="text-sm text-gray-500">Nama</dt><dd class="font-medium">{{ $customer->name }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Telepon</dt><dd>{{ $customer->phone ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Alamat</dt><dd>{{ $customer->address ?? '-' }}</dd></div>
                    </dl>
                    <div class="mt-6 pt-4 border-t">
                        <a href="{{ route('customers.edit', $customer) }}" class="text-blue-600 hover:text-blue-800">Edit Pelanggan</a>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <!-- Vehicles -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-lg font-semibold">Kendaraan</h3></div>
                        <div class="divide-y divide-gray-100">
                            @forelse($customer->vehicles as $vehicle)
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="block px-6 py-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $vehicle->license_plate }}</p>
                                            <p class="text-sm text-gray-500">{{ $vehicle->brand }} {{ $vehicle->model }} {{ $vehicle->year ? "({$vehicle->year})" : '' }}</p>
                                        </div>
                                        <span class="text-blue-600">Lihat Riwayat →</span>
                                    </div>
                                </a>
                            @empty
                                <p class="px-6 py-8 text-center text-gray-500">Belum ada kendaraan terdaftar</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-lg font-semibold">Transaksi Terbaru</h3></div>
                        <div class="divide-y divide-gray-100">
                            @forelse($customer->transactions->take(10) as $trx)
                                <a href="{{ route('transactions.show', $trx) }}" class="block px-6 py-3 hover:bg-gray-50">
                                    <div class="flex justify-between">
                                        <div>
                                            <p class="font-medium">{{ $trx->invoice_number }}</p>
                                            <p class="text-sm text-gray-500">{{ $trx->vehicle?->license_plate ?? '-' }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-medium">Rp {{ number_format($trx->total, 0, ',', '.') }}</p>
                                            <p class="text-xs text-gray-400">{{ $trx->created_at->format('d/m/Y') }}</p>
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
