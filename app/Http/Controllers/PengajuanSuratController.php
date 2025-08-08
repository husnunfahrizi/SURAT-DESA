<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengajuanSuratController extends Controller
{
    // Menampilkan semua surat milik user yang login
    public function index()
    {
        $pengajuanSurats = PengajuanSurat::where('user_id', Auth::id())->latest()->get();
        return view('pengajuan_surat.index', compact('pengajuanSurats'));
    }

    // Form tambah surat
    public function create()
    {
        return view('pengajuan_surat.create');
    }

    // Simpan data surat baru
    public function store(Request $request)
    {
        $request->validate([
            'judul_surat' => 'required|string|max:255',
            'isi' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,png,doc,docx|max:2048',
        ]);

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('surat', 'public')
            : null;

        PengajuanSurat::create([
            'user_id' => Auth::id(),
            'judul_surat' => $request->judul_surat,
            'isi' => $request->isi,
            'file' => $filePath,
        ]);

        return redirect()->route('pengajuan-surat.index')->with('success', 'Pengajuan surat berhasil ditambahkan.');
    }

    // Form edit surat
    public function edit(PengajuanSurat $pengajuanSurat)
    {
        // Cek apakah user pemilik data
        if ($pengajuanSurat->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan mengakses data ini.');
        }

        return view('pengajuan_surat.edit', compact('pengajuanSurat'));
    }

    // Simpan update surat
    public function update(Request $request, PengajuanSurat $pengajuanSurat)
    {
        if ($pengajuanSurat->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan mengubah data ini.');
        }

        $request->validate([
            'judul_surat' => 'required|string|max:255',
            'isi' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,png,doc,docx|max:2048',
        ]);

        $data = [
            'judul_surat' => $request->judul_surat,
            'isi' => $request->isi,
        ];

        // Jika file baru diunggah
        if ($request->hasFile('file')) {
            if ($pengajuanSurat->file) {
                Storage::disk('public')->delete($pengajuanSurat->file);
            }

            $data['file'] = $request->file('file')->store('surat', 'public');
        }

        $pengajuanSurat->update($data);

        return redirect()->route('pengajuan-surat.index')->with('success', 'Pengajuan surat berhasil diperbarui.');
    }

    // Hapus surat
    public function destroy(PengajuanSurat $pengajuanSurat)
    {
        if ($pengajuanSurat->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan menghapus data ini.');
        }

        if ($pengajuanSurat->file) {
            Storage::disk('public')->delete($pengajuanSurat->file);
        }

        $pengajuanSurat->delete();

        return redirect()->route('pengajuan-surat.index')->with('success', 'Pengajuan surat berhasil dihapus.');
    }
}
