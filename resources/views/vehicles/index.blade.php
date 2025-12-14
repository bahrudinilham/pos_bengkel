<x-app-layout>
    @section('title', 'Kendaraan')

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kendaraan</h2>
            <a href="{{ route('vehicles.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Kendaraan
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                <form method="GET" class="flex gap-4 items-end">
                    <div class="flex-1">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari plat nomor, merk, atau model..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">Cari</button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plat Nomor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kendaraan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pemilik</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($vehicles as $vehicle)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900">
                                    <a href="{{ route('vehicles.show', $vehicle) }}" class="hover:text-blue-600">{{ $vehicle->formatted_license_plate }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="font-medium text-gray-900">{{ $vehicle->brand }} {{ $vehicle->model }}</p>
                                    <p class="text-sm text-gray-500">{{ $vehicle->year ?? '' }} {{ $vehicle->color ?? '' }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('customers.show', $vehicle->customer) }}" class="text-blue-600 hover:text-blue-800">{{ $vehicle->customer->name }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <a href="{{ route('vehicles.show', $vehicle) }}" class="text-gray-600 hover:text-gray-800">Riwayat</a>
                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="ml-3 text-blue-600 hover:text-blue-800">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">Belum ada kendaraan</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($vehicles->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $vehicles->links() }}</div>@endif
            </div>
        </div>
    </div>
</x-app-layout>
