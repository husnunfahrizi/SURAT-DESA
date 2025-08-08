<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Tambah Pengajuan Bantuan</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('pengajuan-bantuans.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">Jenis Bantuan</label>
                <input type="text" name="jenis_bantuan" class="w-full border-gray-300 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Alasan</label>
                <textarea name="alasan" class="w-full border-gray-300 rounded" required></textarea>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">➕Simpan</button>
        </form>
    </div>
</x-app-layout>
