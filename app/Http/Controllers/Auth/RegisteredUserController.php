<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
// Hapus use App\Providers\RouteServiceProvider; di sini agar tidak konflik (atau biarkan jika sudah terbiasa)
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
// Ganti dengan FQCN jika use statement di atas dihapus:
use App\Providers\RouteServiceProvider; 

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('siswa.register'); 
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'kelas' => ['required', 'string', 'max:10'], 
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa', 
            'kelas' => $request->kelas,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // FINAL FIX: Menggunakan helper route() dengan nama route yang terdefinisi
        // Ini adalah cara paling handal dan menghilangkan error 404.
        return redirect()->route('siswa.dashboard'); 
    }
}