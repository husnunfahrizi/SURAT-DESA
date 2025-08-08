<x-app-layout>
    <div class="max-w-4xl mx-auto p-8 mt-12 bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl border border-white/20 ring-1 ring-white/10">
        <h1 class="text-3xl font-extrabold text-white text-center mb-8 tracking-wide">
            ✉️ Tambah Pengajuan Surat
        </h1>

        <form method="POST" action="{{ route('pengajuan-surat.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <div>
                <label class="block text-sm font-medium text-white mb-2">📌 Judul Surat</label>
                <input type="text" name="judul_surat"
                    class="w-full px-5 py-3 rounded-xl border border-white/30 bg-white/20 text-white placeholder-white/80 focus:ring-2 focus:ring-purple-500 focus:outline-none backdrop-blur-md"
                    placeholder="Masukkan judul surat" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-white mb-2">📝 Isi Surat</label>
                <textarea name="isi" rows="5"
                    class="w-full px-5 py-3 rounded-xl border border-white/30 bg-white/20 text-white placeholder-white/80 focus:ring-2 focus:ring-purple-500 focus:outline-none backdrop-blur-md"
                    placeholder="Tuliskan isi surat..."></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-white mb-2">📁 Upload File (Opsional)</label>
                <input type="file" name="file"
                    class="block w-full text-sm text-white file:mr-4 file:py-2 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-purple-600 file:text-white hover:file:bg-purple-700 transition duration-300 ease-in-out">
            </div>

            <div class="text-center">
                <button type="submit"
                    class="inline-flex items-center justify-center px-8 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-bold tracking-wide hover:from-purple-700 hover:to-indigo-700 transition-all duration-300 shadow-xl transform hover:scale-105">
                    🚀 Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
