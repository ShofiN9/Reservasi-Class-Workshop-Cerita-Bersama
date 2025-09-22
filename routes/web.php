<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KelasController;
use App\Models\Kelas;
use App\Http\Controllers\KritikSaranController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\TestimoniController;


Route::get('/', fn() => view('welcome'));
Route::get('/home', fn() => view('home'));
Route::get('/home', function () {$testimoni = \App\Models\Testimoni::where('status', 'disetujui')->with('user')->get();return view('home', compact('testimoni'));});

// Auth routes
Route::controller(AuthController::class)->group(function () {
    Route::get('register', 'register')->name('register');
    Route::post('register', 'registerSave')->name('register.save');
    Route::get('login', 'login')->name('login');
    Route::post('login', 'loginAction')->name('login.action');
    Route::get('logout', 'logout')->middleware('auth')->name('logout');
});

// User routes
Route::middleware('auth')->group(function () {
    Route::get('kelas', [KelasController::class, 'showKelas'])->name('kelas');
    Route::get('kritiksaran', fn() => view('kritiksaran'))->name('kritiksaran');
    Route::get('/kelassaya', [ProfileController::class, 'kelasku'])->name('kelassaya');
    Route::get('/reservasi/{id}', [PesertaController::class, 'create'])->name('reservasi');
    Route::post('/reservasi/store', [PesertaController::class, 'store'])->name('reservasi.store');
    Route::get('peserta', fn() => view('peserta'))->name('peserta');
    Route::post('/kritiksaran/store', [KritikSaranController::class, 'store'])->name('kritiksaran.store');
    Route::post('/testimoni/store', [TestimoniController::class, 'store'])->name('testimoni.store');
    
});

// Admin routes
Route::middleware('auth')->group(function () {
    Route::get('admin/dashboard_admin', fn() => view('admin.dashboard_admin'))->name('admin.dashboard_admin');
    Route::get('admin/kelas_admin', fn() => view('admin.kelas_admin', ['kelas' => Kelas::all()]))->name('admin.kelas_admin');
    Route::get('admin/tambahkelas_admin', fn() => view('admin.tambahkelas_admin'))->name('admin.tambahkelas_admin');
    Route::get('admin/peserta_admin', fn() => view('admin.peserta_admin'))->name('admin.peserta_admin');
    Route::get('/admin/peserta_admin/{id}', [PesertaController::class, 'pesertaByKelas'])->name('admin.peserta_by_kelas');
    Route::post('/admin/peserta/{id}/setujui', [\App\Http\Controllers\PesertaController::class, 'setujui'])->name('peserta.setujui');
    Route::get('/admin/kritiksaran_admin', [KritikSaranController::class, 'indexAdmin'])->name('admin.kritiksaran_admin');
    Route::delete('/admin/kritiksaran_admin/{id}', [KritikSaranController::class, 'destroy'])->name('admin.kritiksaran_destroy');
    Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.store');
    Route::get('/admin/testimoni/{id}', [TestimoniController::class, 'showByKelas'])->name('admin.testimoni_by_kelas');
    Route::post('/admin/testimoni/tampilkan/{id}', [TestimoniController::class, 'setujui'])->name('testimoni.setujui');
    Route::post('/admin/testimoni/sembunyikan/{id}', [App\Http\Controllers\TestimoniController::class, 'sembunyikan'])->name('testimoni.sembunyikan');
    Route::delete('/admin/testimoni/{id}', [App\Http\Controllers\TestimoniController::class, 'destroy'])->name('testimoni.destroy');
    Route::get('/admin/peserta/export/{kelas_id}', [PesertaController::class, 'export'])->name('export.peserta');
    Route::post('/peserta/{id}/tolak', [PesertaController::class, 'tolak'])->name('peserta.tolak');

    




});

// Admin kelas CRUD
Route::post('/kelas/store', [KelasController::class, 'store'])->name('kelas.store');
Route::get('/admin/kelas/{id}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
Route::put('/admin/kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
Route::delete('/admin/kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

