<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PendudukExport;

use Barryvdh\DomPDF\Facade\Pdf;


class PendudukController extends Controller
{
    public function index(Request $request)
    {
        $query = Penduduk::query();

        // Filter pencarian
        if ($request->has('search')) {
            $query->where('nama', 'like', "%{$request->search}%")
                  ->orWhere('nik', 'like', "%{$request->search}%")
                  ->orWhere('alamat', 'like', "%{$request->search}%")
                  ->orWhere('rt_rw', 'like', "%{$request->search}%");
        }

        // Sorting
        if ($request->has('sort_by') && $request->has('order')) {
            $query->orderBy($request->sort_by, $request->order);
        } else {
            $query->latest();
        }

        $penduduks = $query->paginate(10);
        return view('penduduk.index', compact('penduduks'));
    }

    public function create()
    {
        return view('penduduk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|digits:16|unique:penduduks',
            'alamat' => 'required|string',
            'rt_rw' => 'required|string|max:20',
        ]);

        Penduduk::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'nik' => $request->nik,
            'alamat' => $request->alamat,
            'rt_rw' => $request->rt_rw,
        ]);

        return redirect()->route('penduduk.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        return view('penduduk.edit', compact('penduduk'));
    }

    public function update(Request $request, $id)
    {
        $penduduk = Penduduk::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|digits:16|unique:penduduks,nik,' . $penduduk->id,
            'alamat' => 'required|string',
            'rt_rw' => 'required|string|max:20',
        ]);

        $penduduk->update([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'alamat' => $request->alamat,
            'rt_rw' => $request->rt_rw,
        ]);

        return redirect()->route('penduduk.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $penduduk = Penduduk::findOrFail($id);
        $penduduk->delete();

        return redirect()->route('penduduk.index')->with('success', 'Data berhasil dihapus');
    }

    // Export ke Excel
    public function exportExcel()
    {
        return Excel::download(new PendudukExport, 'penduduk.xlsx');
    }

    // Export ke PDF
    public function exportPDF()
    {
        $penduduks = Penduduk::all();
        $pdf = PDF::loadView('penduduk.export_pdf', compact('penduduks'));
        return $pdf->download('penduduk.pdf');
    }
}
