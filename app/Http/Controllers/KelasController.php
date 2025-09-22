<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index()
    {
        return view('kelas');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image',
            'keterangan' => 'required|string',
            'tanggal' => 'required|string',
            'jam' => 'required',
            'tempat' => 'required|string',
            'kuota' => 'required|integer',
        ]);

        $path = $request->file('gambar')->store('kelas', 'public');

        Kelas::create([
            'gambar' => $path,
            'keterangan' => $validated['keterangan'],
            'tanggal' => $validated['tanggal'],
            'jam' => $validated['jam'],
            'tempat' => $validated['tempat'],
            'kuota' => $validated['kuota'],
        ]);

        return redirect()->route('admin.kelas_admin')->with('success', 'Kelas berhasil ditambahkan!');
    }
    public function showKelas()
    {
        $kelas = Kelas::with('peserta')->get();
        return view('kelas', compact('kelas'));
    }
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('admin.editkelas_admin', compact('kelas'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image',
            'keterangan' => 'required|string',
            'tanggal' => 'required|string',
            'jam' => 'required|string',
            'tempat' => 'required|string',
            'kuota' => 'required|integer',
        ]);

        $kelas = Kelas::findOrFail($id);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('kelas', 'public');
            $kelas->gambar = $path;
        }

        $kelas->keterangan = $validated['keterangan'];
        $kelas->tanggal = $validated['tanggal'];   
        $kelas->jam = $validated['jam'];           
        $kelas->tempat = $validated['tempat'];
        $kelas->kuota = $validated['kuota'];
        $kelas->save();

        return redirect()->route('admin.kelas_admin')->with('success', 'Kelas berhasil diupdate!');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->route('admin.kelas_admin')->with('success', 'Kelas berhasil dihapus!');
    }
}
