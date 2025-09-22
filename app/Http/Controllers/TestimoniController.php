<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimoni;
use Illuminate\Support\Facades\Auth;

class TestimoniController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'isi'    => 'required|string|max:1000', // validasi input dari textarea bernama 'pesan'
        ]);

        Testimoni::create([
            'user_id'  => Auth::id(),
            'kelas_id' => $request->kelas_id,
            'isi'      => $request->isi, // simpan ke field 'isi' di database
        ]);

        return redirect()->route('kelassaya')->with('success', 'Testimoni berhasil dikirim!');
    }

    public function showByKelas($id) 
    {
        $testimoni = Testimoni::where('kelas_id', $id)->with('user')->get();
        return view('admin.testimoni_admin', compact('testimoni'));
    }

    public function setujui($id)
    {
        $testimoni = Testimoni::findOrFail($id);
        $testimoni->status = 'disetujui';
        $testimoni->save();

        return back()->with('success', 'Testimoni berhasil ditampilkan di home.');
    }

    public function index()
    {
        $testimoni = \App\Models\Testimoni::where('status', 'disetujui')->with('user')->get();
        return view('home', compact('testimoni'));
    }

    public function sembunyikan($id)
    {
        $testimoni = \App\Models\Testimoni::findOrFail($id);
        $testimoni->status = 'disembunyikan';
        $testimoni->save();

        return back()->with('success', 'Testimoni berhasil disembunyikan dari halaman home.');
    }
}
