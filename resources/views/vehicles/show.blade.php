<x-app-layout>
    @section('title', $vehicle->license_plate . ' - Riwayat Servis')
    
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $vehicle->formatted_license_plate }}</h2>
                <p class="text-sm text-gray-500">{{ $vehicle->full_description }}</p>
            </div>
            <a href="{{ route('transactions.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Transaksi Baru
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Vehicle Info -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold mb-4">Informasi Kendaraan</h3>
                    <dl class="space-y-3">
                        <div><dt class="text-sm text-gray-500">Plat Nomor</dt><dd class="font-bold text-lg">{{ $vehicle->formatted_license_plate }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Merk</dt><dd>{{ $vehicle->brand }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Model</dt><dd>{{ $vehicle->model }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Tahun</dt><dd>{{ $vehicle->year ?? '-' }}</dd></div>
                        <div><dt class="text-sm text-gray-500">Warna</dt><dd>{{ $vehicle->color ?? '-' }}</dd></div>
                        @if($vehicle->notes)
                        <div><dt class="text-sm text-gray-500">Catatan</dt><dd class="text-sm">{{ $vehicle->notes }}</dd></div>
                        @endif
                    </dl>
                    <div class="mt-6 pt-4 border-t">
                        <p class="text-sm text-gray-500">Pemilik:</p>
                        <a href="{{ route('customers.show', $vehicle->customer) }}" class="font-medium text-blue-600 hover:text-blue-800">{{ $vehicle->customer->name }}</a>
                    </div>
                </div>

                <!-- Service History -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-600 to-indigo-600">
                            <h3 class="text-lg font-semibold text-white">Riwayat Servis</h3>
                            <p class="text-sm text-blue-100">{{ $vehicle->transactions->where('status', 'completed')->count() }} kali servis</p>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @forelse($vehicle->transactions as $trx)
                                <a href="{{ route('transactions.show', $trx) }}" class="block px-6 py-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <div class="flex items-center">
                                                <span class="font-medium text-gray-900">{{ $trx->invoice_number }}</span>
                                                <span class="ml-2 inline-flex px-2 py-0.5 text-xs rounded-full font-medium
                                                    {{ $trx->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                                                    {{ $trx->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}">
                                                    {{ ucfirst($trx->status) }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-gray-500 mt-1">{{ $trx->created_at->isoFormat('D MMMM Y, HH:mm') }}</p>
                                            @if($trx->mechanic)
                                                <p class="text-sm text-gray-400">Mekanik: {{ $trx->mechanic->name }}</p>
                                            @endif
                                            <!-- Items Summary -->
                                            <div class="mt-2 flex flex-wrap gap-1">
                                                @foreach($trx->items->take(3) as $item)
                                                    <span class="inline-flex px-2 py-0.5 text-xs rounded {{ $item->item_type === 'product' ? 'bg-green-50 text-green-700' : 'bg-purple-50 text-purple-700' }}">
                                                        {{ Str::limit($item->item_name, 20) }}
                                                    </span>
                                                @endforeach
                                                @if($trx->items->count() > 3)
                                                    <span class="text-xs text-gray-400">+{{ $trx->items->count() - 3 }} lainnya</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-right ml-4">
                                            <p class="font-bold text-gray-900">Rp {{ number_format($trx->total, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="px-6 py-12 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <p class="mt-2">Belum ada riwayat servis</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
