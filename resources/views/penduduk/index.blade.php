<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-blue-900 leading-tight">
            {{ __('Data Penduduk') }}
        </h2>
    </x-slot>

    <div class="py-10 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">
        <div class="max-w-7xl mx-auto">
            @if (session('success'))
                <div class="mb-4 px-4 py-3 rounded-md bg-green-100 text-green-800 font-medium shadow">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <h3 class="text-2xl font-bold text-blue-800 flex items-center gap-2">
                    🧍 <span>Daftar Penduduk</span>
                </h3>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('penduduk.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow transition">
                        ➕ Tambah Data
                    </a>
                    <a href="{{ route('penduduk.export.pdf') }}"
                       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow transition">
                        🖨️ PDF
                    </a>
                    <a href="{{ route('penduduk.export.excel') }}"
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow transition">
                        📥 Excel
                    </a>
                </div>
            </div>

            {{-- Search bar --}}
            <form method="GET" action="{{ route('penduduk.index') }}" class="mb-4">
                <input type="text" name="search" placeholder="Cari nama/NIK/alamat..." value="{{ request('search') }}"
                    class="w-full sm:w-1/3 px-4 py-2 border rounded-md shadow-sm focus:outline-none focus:ring focus:border-blue-300">
            </form>

            <div class="overflow-x-auto bg-white rounded-xl shadow-md border border-blue-100">
                <table class="min-w-full divide-y divide-blue-100 text-sm sm:text-base">
                    <thead class="bg-blue-100 text-blue-900">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold">No</th>
                            <th class="px-6 py-3 text-left font-semibold">Nama</th>
                            <th class="px-6 py-3 text-left font-semibold">NIK</th>
                            <th class="px-6 py-3 text-left font-semibold">Alamat</th>
                            <th class="px-6 py-3 text-left font-semibold">RT/RW</th>
                            <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-blue-50 text-blue-800">
                        @forelse ($penduduks as $index => $penduduk)
                            <tr class="hover:bg-blue-50 transition-all duration-200">
                                <td class="px-6 py-4 font-medium">{{ ($penduduks->currentPage() - 1) * $penduduks->perPage() + $index + 1 }}</td>
                                <td class="px-6 py-4">{{ $penduduk->nama }}</td>
                                <td class="px-6 py-4">{{ $penduduk->nik }}</td>
                                <td class="px-6 py-4">{{ $penduduk->alamat }}</td>
                                <td class="px-6 py-4">{{ $penduduk->rt_rw }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2 flex-wrap">
                                        <a href="{{ route('penduduk.edit', $penduduk->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-sm font-medium shadow-sm transition">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('penduduk.destroy', $penduduk->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?');"
                                              class="inline-block">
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
                                <td colspan="6" class="px-6 py-6 text-center text-gray-500 italic">
                                    Data tidak tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $penduduks->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
