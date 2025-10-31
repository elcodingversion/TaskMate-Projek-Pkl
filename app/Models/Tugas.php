<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; 
use App\Models\JawabanTugas; 
use App\Models\MataPelajaran; // WAJIB: Import Model MataPelajaran

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'judul',
        'deskripsi',
        'deadline',
        // PERBAIKAN 1: Ganti 'mata_pelajaran' ke 'mapel_id'
        'mapel_id', 
        'kelas',
        'file_path',
        'user_id', 
        'status_penilaian', // Jika kolom ini ada, harus masuk fillable
    ];
    
    // Pastikan ini ditambahkan jika Anda menggunakan fitur status di Controller Anda
    protected $casts = [
        'deadline' => 'datetime',
    ];

    // Relasi: Tugas ini dimiliki oleh seorang Guru/Admin (User).
    public function guru()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    // PERBAIKAN 2: Relasi ke Mata Pelajaran (Dipanggil oleh SiswaTugasController)
    public function mapel()
    {
        // Menghubungkan tugas ke Model MataPelajaran via foreign key 'mapel_id'
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }


    /**
     * Relasi: Tugas ini memiliki banyak Jawaban Tugas dari Siswa.
     */
    public function jawabanTugas()
    {
        return $this->hasMany(JawabanTugas::class, 'tugas_id');
    }
}