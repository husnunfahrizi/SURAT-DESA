<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-blue-900 leading-tight">
            {{ __('Pengajuan Bantuan') }}
        </h2>
    </x-slot>

    <div class="py-10 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <h3 class="text-2xl font-bold text-blue-800 flex items-center gap-2">
                    💰 <span>Daftar Pengajuan Bantuan</span>
                </h3>
                <a href="{{ route('pengajuan-bantuans.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow transition">
                    ➕ Tambah Pengajuan
                </a>
            </div>

            @if (session('success'))
                <div class="mb-4 px-4 py-3 rounded-md bg-green-100 text-green-800 font-medium shadow">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto bg-white rounded-xl shadow-md border border-blue-100">
                <table class="min-w-full divide-y divide-blue-100 text-sm sm:text-base">
                    <thead class="bg-blue-100 text-blue-900">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">No</th>
                            <th class="px-6 py-3 text-left font-semibold">Jenis Bantuan</th>
                            <th class="px-6 py-3 text-left font-semibold">Alasan</th>
                            {{-- <th class="px-6 py-3 text-left font-semibold">Status</th> --}}
                            <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-blue-50 text-blue-800">
                        @forelse ($pengajuans as $item)
                            <tr class="hover:bg-blue-50 transition-all duration-200">
                                <td class="px-6 py-4 font-medium">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">{{ $item->jenis_bantuan }}</td>
                                <td class="px-6 py-4">{{ $item->alasan }}</td>
                                {{-- <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                        {{ $item->status === 'Disetujui' ? 'bg-green-200 text-green-800' :
                                           ($item->status === 'Ditolak' ? 'bg-red-200 text-red-800' :
                                           'bg-yellow-200 text-yellow-800') }}">
                                        {{ $item->status }} --}}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex flex-wrap justify-center gap-2">
                                        <a href="{{ route('pengajuan-bantuans.edit', $item) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-sm font-medium shadow-sm transition">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('pengajuan-bantuans.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md text-sm font-medium shadow-sm transition">
                                                🗑 Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-500 italic">
                                    Belum ada data pengajuan bantuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
