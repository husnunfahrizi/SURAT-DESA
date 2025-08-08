<x-app-layout>
    <div class="p-6">
        <h1 class="text-xl font-bold mb-4">Edit Pengajuan Surat</h1>

        <form method="POST" action="{{ route('pengajuan-surat.update', $pengajuanSurat->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label>Judul Surat</label>
                <input type="text" name="judul_surat" value="{{ $pengajuanSurat->judul_surat }}" class="w-full border px-3 py-2 rounded" required>
            </div>
            <div>
                <label>Isi</label>
                <textarea name="isi" class="w-full border px-3 py-2 rounded">{{ $pengajuanSurat->isi }}</textarea>
            </div>
            <div>
                <label>File (kosongkan jika tidak diganti)</label>
                <input type="file" name="file" class="w-full">
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">➕ Update</button>
        </form>
    </div>
</x-app-layout>
