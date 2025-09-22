<?php

namespace App\Http\Controllers;

use App\Models\KritikSaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KritikSaranController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'kritik' => 'required|string',
            'saran' => 'required|string',
        ]);

        KritikSaran::create([
            'user_id'  => Auth::id(),
            'kritik' => $request->kritik,
            'saran' => $request->saran,
        ]);

        return redirect()->back()->with('success', 'Kritik & Saran berhasil dikirim! Terima kasih atas masukannya!');
    }

    public function indexAdmin()
    {
        $data = KritikSaran::with('user')->latest()->get();
        return view('admin.kritiksaran_admin', compact('data'));
    }
    public function destroy($id)
    {
        $item = KritikSaran::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}
