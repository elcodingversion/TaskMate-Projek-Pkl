<?php

namespace App\Http\Controllers; 

use App\Http\Controllers\Controller;
use App\Models\User; // Pastikan Model User diimpor
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View; 

class ProfileController extends Controller
{
    /**
     * Helper untuk mengambil data profil dan Mata Pelajaran Guru.
     */
    protected function getGuruProfileData()
    {
        // Solusi Kuat: Ambil user langsung dari DB dengan Eager Loading.
        $userId = Auth::id();
        $user = User::with('mataPelajaran')->find($userId);

        // Jika user tidak ditemukan (atau ada masalah otentikasi), kembalikan fallback.
        if (!$user) {
            return [
                'user' => Auth::user(), 
                'mataPelajaranDiampu' => collect(), 
                'namaMapelGuru' => 'Belum Diampu' // Menggunakan 'Belum Diampu' dari Controller
            ];
        }
        
        // Logika utama sudah benar: tarik mapel dari relasi yang sudah di-eager load.
        $mataPelajaranDiampu = $user->mataPelajaran;
        
        $namaMapelGuru = $mataPelajaranDiampu->first() 
            ? $mataPelajaranDiampu->first()->nama_mapel 
            : 'Belum Diampu'; 

        return compact('user', 'mataPelajaranDiampu', 'namaMapelGuru');
    }

    /**
     * Menampilkan formulir edit profil Guru.
     * Route: /admin/profile (GET)
     */
    public function edit() 
    {
        $data = $this->getGuruProfileData();
        
        // Perbaiki View Not Found: Pastikan file edit.blade.php ada di resources/views/admin/profile/
        return view('admin.profile.edit', $data); 
    }

    /**
     * Memperbarui informasi profil dan sandi Guru.
     * Route: /admin/profile (PATCH)
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        // ... (Logika validasi dan update sudah benar) ...
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'current_password' => ['nullable', 'required_with:new_password', function ($attribute, $value, $fail) use ($user) {
                if ($value && ! Hash::check($value, $user->password)) {
                    $fail('Kata sandi saat ini salah.');
                }
            }],
        ]);

        $user->fill($request->only('name', 'email'));
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }
        $user->save();

        return redirect()->route('admin.dashboard')->with('success', 'Profil berhasil diperbarui!');
    }
}