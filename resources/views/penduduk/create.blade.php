<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-blue-900 leading-tight">
            {{ __('Tambah Data Penduduk') }}
        </h2>
    </x-slot>

    <div class="py-10 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md border border-blue-100 p-8">
            <form method="POST" action="{{ route('penduduk.store') }}">
                @csrf

                <div class="mb-5">
                    <label for="nama" class="block mb-2 text-sm font-semibold text-blue-800">Nama</label>
                    <input type="text" id="nama" name="nama"
                        value="{{ old('nama') }}"
                        class="w-full border border-blue-200 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                        required>
                    @error('nama')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="nik" class="block mb-2 text-sm font-semibold text-blue-800">NIK</label>
                    <input type="text" id="nik" name="nik"
                        value="{{ old('nik') }}"
                        class="w-full border border-blue-200 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                        required>
                    @error('nik')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="alamat" class="block mb-2 text-sm font-semibold text-blue-800">Alamat</label>
                    <textarea id="alamat" name="alamat"
                        class="w-full border border-blue-200 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                        required>{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="rt_rw" class="block mb-2 text-sm font-semibold text-blue-800">RT/RW</label>
                    <input type="text" id="rt_rw" name="rt_rw"
                        value="{{ old('rt_rw') }}"
                        class="w-full border border-blue-200 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-300 focus:outline-none"
                        required>
                    @error('rt_rw')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('penduduk.index') }}"
                       class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-md text-sm font-semibold shadow transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow transition">
                        ➕ Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
