<x-app-layout>
    @section('title', 'Performa Mekanik')

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Performa Mekanik</h2>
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

            <!-- Performance Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mekanik</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Transaksi</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Item Jasa</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Pendapatan</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Komisi (%)</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Est. Komisi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($mechanicsPerformance as $perf)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('mechanics.show', $perf['mechanic']->id) }}" class="font-medium text-blue-600 hover:text-blue-800">{{ $perf['mechanic']->name }}</a>
                                    @if(!$perf['mechanic']->is_active)
                                        <span class="ml-2 text-xs text-gray-400">(Nonaktif)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">{{ $perf['transactions_count'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">{{ $perf['service_items_count'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-medium">Rp {{ number_format($perf['total_revenue'], 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">{{ number_format($perf['mechanic']->commission_rate, 1) }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right font-medium text-green-600">Rp {{ number_format($perf['estimated_commission'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada data performa</td></tr>
                        @endforelse
                    </tbody>
                    @if(count($mechanicsPerformance) > 0)
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td class="px-6 py-4 font-semibold">Total</td>
                            <td class="px-6 py-4 text-center font-semibold">{{ collect($mechanicsPerformance)->sum('transactions_count') }}</td>
                            <td class="px-6 py-4 text-center font-semibold">{{ collect($mechanicsPerformance)->sum('service_items_count') }}</td>
                            <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format(collect($mechanicsPerformance)->sum('total_revenue'), 0, ',', '.') }}</td>
                            <td class="px-6 py-4"></td>
                            <td class="px-6 py-4 text-right font-semibold text-green-600">Rp {{ number_format(collect($mechanicsPerformance)->sum('estimated_commission'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
