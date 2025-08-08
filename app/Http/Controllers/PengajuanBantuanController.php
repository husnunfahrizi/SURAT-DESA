<?php

namespace App\Http\Controllers;

use App\Models\PengajuanBantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanBantuanController extends Controller
{
    public function index()
    {
        $pengajuans = PengajuanBantuan::with('user')->latest()->get();
        return view('pengajuan_bantuans.index', compact('pengajuans'));
    }

    public function create()
    {
        return view('pengajuan_bantuans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_bantuan' => 'required|string|max:255',
            'alasan' => 'required|string',
        ]);

        PengajuanBantuan::create([
            'user_id' => Auth::id(),
            'jenis_bantuan' => $request->jenis_bantuan,
            'alasan' => $request->alasan,
        ]);

        return redirect()->route('pengajuan-bantuans.index')->with('success', 'Pengajuan berhasil dibuat.');
    }

    public function edit(PengajuanBantuan $pengajuan_bantuan)
    {
        return view('pengajuan_bantuans.edit', compact('pengajuan_bantuan'));
    }

    public function update(Request $request, PengajuanBantuan $pengajuan_bantuan)
    {
        $request->validate([
            'jenis_bantuan' => 'required|string|max:255',
            'alasan' => 'required|string',
            'status' => 'required|string',
        ]);

        $pengajuan_bantuan->update($request->only(['jenis_bantuan', 'alasan', 'status']));

        return redirect()->route('pengajuan-bantuans.index')->with('success', 'Pengajuan berhasil diperbarui.');
    }

    public function destroy(PengajuanBantuan $pengajuan_bantuan)
    {
        $pengajuan_bantuan->delete();
        return redirect()->route('pengajuan-bantuans.index')->with('success', 'Pengajuan berhasil dihapus.');
    }
}
