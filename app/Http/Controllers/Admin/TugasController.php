<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    /**
     * Helper untuk mengambil data Mata Pelajaran yang diampu Guru.
     */
    protected function getGuruMapelInfo()
    {
        $guru = Auth::user();
        // Karena Seeder kita set 1 Guru <-> 1 Mapel, kita ambil item pertama
        // Pastikan relasi mataPelajaran sudah didefinisikan di Model User
        $mapelInfo = $guru->mataPelajaran->first();
        
        $namaMapel = $mapelInfo ? $mapelInfo->nama_mapel : 'Tidak Terikat';
        
        return [
            'mapelYangDiampu' => $guru->mataPelajaran, // Untuk dropdown
            'namaMapelGuru' => $namaMapel,             // Untuk top bar
        ];
    }
    
    //-------------------------------------------------------------

    /**
     * Menampilkan halaman daftar semua tugas. (admin.tugas.index)
     */
    public function index()
    {
        $data = $this->getGuruMapelInfo(); // Ambil info Mapel untuk top bar
        
        // FILTER: Hanya tampilkan tugas yang dibuat oleh Guru yang sedang login
        $tugas = Tugas::where('user_id', Auth::id())->latest()->get(); 
        
        // Kirim $tugas dan data Mapel ke view
        return view('admin.tugas.index', array_merge(compact('tugas'), $data));
    }

    //-------------------------------------------------------------

    /**
     * Menampilkan detail tugas tertentu. (admin.tugas.show)
     * 🔥 METHOD BARU YANG HILANG
     *
     * @param \App\Models\Tugas $tuga
     * @return \Illuminate\View\View
     */
    public function show(Tugas $tuga)
    {
        $data = $this->getGuruMapelInfo(); // Ambil info Mapel untuk top bar
        
        // Eager load Mapel dan Guru untuk tampilan detail
        $tuga->load('mapel', 'guru');
        
        // Menggabungkan data tugas dan info Mapel Guru
        return view('admin.tugas.show', array_merge(compact('tuga'), $data)); 
        
        // CATATAN: Pastikan Anda sudah membuat file view: resources/views/admin/tugas/show.blade.php
    }


    //-------------------------------------------------------------

    /**
     * Menampilkan formulir untuk membuat tugas baru. (admin.tugas.create)
     */
    public function create()
    {
        $data = $this->getGuruMapelInfo(); // Ambil info Mapel untuk dropdown dan top bar
        
        // Kirim $mapelYangDiampu dan $namaMapelGuru ke View
        return view('admin.tugas.create', $data);
    }

    //-------------------------------------------------------------

    /**
     * Menyimpan data dari formulir ke dalam database. (admin.tugas.store)
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'deadline' => 'required|date',
            'mapel_id' => 'required|exists:mata_pelajaran,id', 
            'kelas' => 'required|string',
        ]);

        Tugas::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'mapel_id' => $request->mapel_id, 
            'kelas' => $request->kelas,
            'user_id' => Auth::id(), 
        ]);

        return redirect()->route('admin.tugas.index')
                         ->with('success', 'Tugas baru berhasil dibuat!');
    }

    //-------------------------------------------------------------

    /**
     * Menampilkan formulir untuk mengedit tugas. (admin.tugas.edit)
     */
    public function edit(Tugas $tuga)
    {
        $data = $this->getGuruMapelInfo(); // Ambil info Mapel untuk top bar dan dropdown edit
        
        // Mengirim model $tuga ke view sebagai $task
        return view('admin.tugas.edit', array_merge([
            'task' => $tuga
        ], $data));
    }

    //-------------------------------------------------------------

    /**
     * Memperbarui data tugas di database. (admin.tugas.update)
     */
    public function update(Request $request, Tugas $tuga)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'deadline' => 'required|date',
            'mapel_id' => 'required|exists:mata_pelajaran,id', 
            'kelas' => 'required|string',
        ]);

        $tuga->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'mapel_id' => $request->mapel_id, 
            'kelas' => $request->kelas,
        ]);

        return redirect()->route('admin.tugas.index')
                         ->with('success', 'Tugas berhasil diperbarui!');
    }

    //-------------------------------------------------------------

    /**
     * Menghapus data tugas dari database. (admin.tugas.destroy)
     */
    public function destroy(Tugas $tuga)
    {
        $tuga->delete();

        return redirect()->route('admin.tugas.index')
                         ->with('success', 'Tugas berhasil dihapus!');
    }
}