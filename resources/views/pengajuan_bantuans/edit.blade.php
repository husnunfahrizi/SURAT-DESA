<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Edit Pengajuan Bantuan</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('pengajuan-bantuans.update', $pengajuan_bantuan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1">Jenis Bantuan</label>
                <input type="text" name="jenis_bantuan" class="w-full border-gray-300 rounded" value="{{ $pengajuan_bantuan->jenis_bantuan }}" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Alasan</label>
                <textarea name="alasan" class="w-full border-gray-300 rounded" required>{{ $pengajuan_bantuan->alasan }}</textarea>
            </div>

            {{-- <div class="mb-4">
                <label class="block mb-1">Status</label>
                <select name="status" class="w-full border-gray-300 rounded">
                    <option {{ $pengajuan_bantuan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option {{ $pengajuan_bantuan->status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option {{ $pengajuan_bantuan->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div> --}}

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">➕Update</button>
        </form>
    </div>
</x-app-layout>
