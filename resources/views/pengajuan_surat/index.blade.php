<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-blue-900 leading-tight">
            {{ __('Pengajuan Surat') }}
        </h2>
    </x-slot>

    <div class="py-10 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <h3 class="text-2xl font-bold text-blue-800 flex items-center gap-2">
                    📑 <span>Daftar Pengajuan Surat</span>
                </h3>
                <a href="{{ route('pengajuan-surat.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow transition">
                    ➕ Tambah Surat
                </a>
            </div>

            <div class="overflow-x-auto bg-white rounded-xl shadow-md border border-blue-100">
                <table class="min-w-full divide-y divide-blue-100 text-sm sm:text-base">
                    <thead class="bg-blue-100 text-blue-900">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">Judul</th>
                            <th class="px-6 py-3 text-left font-semibold">Isi</th>
                            <th class="px-6 py-3 text-left font-semibold">File</th>
                            <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-blue-50 text-blue-800">
                        @forelse ($pengajuanSurats as $surat)
                            <tr class="hover:bg-blue-50 transition-all duration-200">
                                <td class="px-6 py-4 font-medium">{{ $surat->judul_surat }}</td>
                                <td class="px-6 py-4">{{ Str::limit($surat->isi, 60) }}</td>
                                <td class="px-6 py-4">
                                    @if ($surat->file)
                                        <a href="{{ asset('storage/' . $surat->file) }}" target="_blank"
                                           class="text-blue-600 hover:underline flex items-center gap-1">
                                            📎 <span>Lihat File</span>
                                        </a>
                                    @else
                                        <span class="text-gray-400 italic">Tidak ada file</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex flex-wrap justify-center gap-2">
                                        <a href="{{ route('pengajuan-surat.edit', $surat->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-sm font-medium shadow-sm transition">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('pengajuan-surat.destroy', $surat->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus surat ini?');">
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
                                <td colspan="4" class="px-6 py-6 text-center text-gray-500 italic">
                                    Belum ada data surat yang diajukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
