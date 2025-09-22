<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use App\Exports\PesertaExport;
use Maatwebsite\Excel\Facades\Excel;

class PesertaController extends Controller
{

    public function store(Request $request)
    {
        // Cek apakah user sudah pernah mendaftar di kelas ini
        $existing = Peserta::where('user_id', Auth::user()->id)
            ->where('kelas_id', $request->kelas_id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Kamu sudah terdaftar di kelas ini.');
        }

        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'no_hp' => 'required',
            'aktivitas' => 'required',
            'hobi' => 'required',
            'tau_dari' => 'required',
            'bukti' => 'required|image',
            'atas_nama' => 'required',
        ]);

        $path = $request->file('bukti')->store('bukti', 'public');

        Peserta::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'kelas_id' => $request->kelas_id,
            'no_hp' => $request->no_hp,
            'aktivitas' => $request->aktivitas,
            'hobi' => $request->hobi,
            'tau_dari' => $request->tau_dari,
            'bukti' => $path,
            'atas_nama' => $request->atas_nama,
        ]);

        return redirect()->route('kelassaya')->with('success', 'Reservasi berhasil! Silakan tunggu persetujuan.');
    }
    public function create($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('reservasi', compact('kelas'));
    }
    public function pesertaByKelas($id)
    {
        $peserta = \App\Models\Peserta::where('kelas_id', $id)->with('user')->get();
        $kelas = \App\Models\Kelas::findOrFail($id);
        return view('admin.peserta_admin', compact('peserta', 'kelas'));
    }
    public function setujui($id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->status = 'disetujui';
        $peserta->save();

        return back()->with('success', 'Peserta telah disetujui.');
    }
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string|max:255',
        ]);

        $peserta = Peserta::findOrFail($id);
        $peserta->status = 'ditolak';
        $peserta->alasan_penolakan = $request->alasan; // pastikan field ini ada di tabel
        $peserta->save();

        return redirect()->back()->with('success', 'Peserta berhasil ditolak.');
    }

    public function export($kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);
        $namaKelas = preg_replace('/[^a-zA-Z0-9_]/', '_', strtolower($kelas->keterangan)); // supaya aman untuk nama file
        $namaFile = 'data_peserta_kelas_' . $namaKelas . '.xlsx';

        return Excel::download(new PesertaExport($kelas_id), $namaFile);
    }
}
