<x-app-layout>
    @section('title', 'Invoice ' . $transaction->invoice_number)

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Transaksi
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('transactions.print', $transaction) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak
                </a>
                <a href="{{ route('transactions.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Transaksi Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Invoice Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-8 text-white">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-2xl font-bold">{{ config('app.name', 'Bengkel Motor') }}</h1>
                            <p class="text-blue-100 mt-1">Invoice Transaksi</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-bold">{{ $transaction->invoice_number }}</p>
                            <p class="text-blue-100">{{ $transaction->created_at->isoFormat('D MMMM Y, HH:mm') }}</p>
                            <span class="inline-flex mt-2 px-3 py-1 rounded-full text-sm font-medium
                                {{ $transaction->status === 'completed' ? 'bg-green-500' : '' }}
                                {{ $transaction->status === 'pending' ? 'bg-yellow-500' : '' }}
                                {{ $transaction->status === 'cancelled' ? 'bg-red-500' : '' }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Customer & Vehicle Info -->
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Pelanggan</p>
                            <p class="font-medium text-gray-900">{{ $transaction->customer?->name ?? 'Walk-in Customer' }}</p>
                            @if($transaction->customer?->phone)
                                <p class="text-sm text-gray-600">{{ $transaction->customer->phone }}</p>
                            @endif
                        </div>
                        @if($transaction->vehicle)
                            <div>
                                <p class="text-sm text-gray-500">Kendaraan</p>
                                <p class="font-medium text-gray-900">{{ $transaction->vehicle->license_plate }}</p>
                                <p class="text-sm text-gray-600">{{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }}</p>
                            </div>
                        @endif
                        @if($transaction->mechanic)
                            <div>
                                <p class="text-sm text-gray-500">Mekanik</p>
                                <p class="font-medium text-gray-900">{{ $transaction->mechanic->name }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Items Table -->
                <div class="px-6 py-4">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 text-sm font-medium text-gray-500">Item</th>
                                <th class="text-center py-3 text-sm font-medium text-gray-500">Qty</th>
                                <th class="text-right py-3 text-sm font-medium text-gray-500">Harga</th>
                                <th class="text-right py-3 text-sm font-medium text-gray-500">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($transaction->items as $item)
                                <tr>
                                    <td class="py-3">
                                        <div class="flex items-center">
                                            <span class="px-2 py-0.5 rounded text-xs font-medium mr-2 {{ $item->item_type === 'product' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700' }}">
                                                {{ $item->item_type === 'product' ? 'Produk' : 'Jasa' }}
                                            </span>
                                            <span class="font-medium text-gray-900">{{ $item->item_name }}</span>
                                        </div>
                                        @if($item->mechanic && $item->item_type === 'service')
                                            <p class="text-xs text-gray-500 ml-16">Mekanik: {{ $item->mechanic->name }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 text-center text-gray-600">{{ $item->quantity }}</td>
                                    <td class="py-3 text-right text-gray-600">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="py-3 text-right font-medium text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="px-6 py-4 bg-gray-50">
                    <div class="flex justify-end">
                        <div class="w-64 space-y-2">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                            </div>
                            @if($transaction->discount > 0)
                                <div class="flex justify-between text-gray-600">
                                    <span>Diskon</span>
                                    <span>- Rp {{ number_format($transaction->discount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-lg font-bold text-gray-900 border-t border-gray-200 pt-2">
                                <span>Total</span>
                                <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Dibayar</span>
                                <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-green-600 font-medium">
                                <span>Kembalian</span>
                                <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 py-4 border-t border-gray-100">
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>Kasir: {{ $transaction->user->name }}</span>
                        <span>{{ $transaction->created_at->isoFormat('dddd, D MMMM Y HH:mm:ss') }}</span>
                    </div>
                    @if($transaction->notes)
                        <div class="mt-3 p-3 bg-yellow-50 rounded-lg">
                            <p class="text-sm text-yellow-800"><strong>Catatan:</strong> {{ $transaction->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Actions -->
                @if($transaction->status !== 'cancelled' && auth()->user()->isAdmin())
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <form action="{{ route('transactions.cancel', $transaction) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan transaksi ini? Stok produk akan dikembalikan.')">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Batalkan Transaksi
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
