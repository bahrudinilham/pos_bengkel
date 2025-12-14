<x-app-layout>
    @section('title', 'Mekanik')

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mekanik</h2>
            <a href="{{ route('mechanics.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Mekanik
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Komisi (%)</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($mechanics as $mechanic)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $mechanic->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $mechanic->phone ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">{{ number_format($mechanic->commission_rate, 1) }}%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex px-2 py-1 text-xs rounded-full font-medium {{ $mechanic->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                        {{ $mechanic->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <a href="{{ route('mechanics.show', $mechanic) }}" class="text-gray-600 hover:text-gray-800">Lihat</a>
                                    <a href="{{ route('mechanics.edit', $mechanic) }}" class="ml-3 text-blue-600 hover:text-blue-800">Edit</a>
                                    <form action="{{ route('mechanics.destroy', $mechanic) }}" method="POST" class="inline ml-3" onsubmit="return confirm('Yakin hapus mekanik ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada mekanik</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($mechanics->hasPages())<div class="px-6 py-4 border-t border-gray-100">{{ $mechanics->links() }}</div>@endif
            </div>
        </div>
    </div>
</x-app-layout>
