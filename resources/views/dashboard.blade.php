<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-3xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="flex min-h-screen bg-gray-100 text-gray-800">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-blue-700 to-cyan-500 text-slate-100 shadow-lg">
            <div class="p-6 font-bold text-lg tracking-wide border-b border-white/20">📚 Menu</div>
            <nav class="space-y-2 px-4 mt-4">
                <a href="{{ route('penduduk.index') }}" class="flex items-center gap-2 py-2 hover:bg-blue-800/70 px-3 rounded-md transition duration-200">
                    📄 Data Penduduk
                </a>
                <a href="{{ route('pengajuan-surat.index') }}" class="flex items-center gap-2 py-2 hover:bg-blue-800/70 px-3 rounded-md transition duration-200">
                    📝 Pengajuan Surat
                </a>
                <a href="{{ route('pengajuan-bantuans.index') }}" class="flex items-center gap-2 py-2 hover:bg-blue-800/70 px-3 rounded-md transition duration-200">
                    💰 Pengajuan Bantuan
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-10">
            <div class="mb-10">
                <h1 class="text-3xl font-extrabold text-gray-800">👋 Selamat Datang di Dashboard</h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-white rounded-xl border-l-4 border-blue-500 p-6 shadow hover:shadow-md transition">
                    <div class="text-xl font-bold text-blue-700 mb-2">📄 Data Penduduk</div>
                    <p class="text-gray-700">Kelola data lengkap dan akurat.</p>
                    <a href="{{ route('penduduk.index') }}" class="inline-block mt-4 text-blue-600 hover:underline font-medium">Lihat Data →</a>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-xl border-l-4 border-green-500 p-6 shadow hover:shadow-md transition">
                    <div class="text-xl font-bold text-green-700 mb-2">📝 Pengajuan Surat</div>
                    <p class="text-gray-700">Ajukan surat resmi dengan mudah ke perangkat desa.</p>
                    <a href="{{ route('pengajuan-surat.index') }}" class="inline-block mt-4 text-green-600 hover:underline font-medium">Lihat Pengajuan →</a>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-xl border-l-4 border-yellow-500 p-6 shadow hover:shadow-md transition">
                    <div class="text-xl font-bold text-yellow-600 mb-2">💰 Pengajuan Bantuan</div>
                    <p class="text-gray-700">Ajukan bantuan untuk kebutuhan sosial atau darurat.</p>
                    <a href="{{ route('pengajuan-bantuans.index') }}" class="inline-block mt-4 text-yellow-600 hover:underline font-medium">Lihat Pengajuan →</a>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
