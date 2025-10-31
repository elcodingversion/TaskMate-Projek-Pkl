@extends('layouts.admin')

@section('title', 'Buat Tugas Baru')

@section('content')
<style>
    :root {
        --gradient-bg: linear-gradient(135deg, #fdfbfb 0%, #ebedff 25%, #e0f7ff 50%, #fce7f3 100%);
        --primary-purple: #8b5cf6;
        --primary-blue: #3b82f6;
        --shadow-light: 0 4px 20px rgba(139, 92, 246, 0.1);
        --shadow-medium: 0 8px 32px rgba(139, 92, 246, 0.15);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
    }

    .page-title i {
        margin-right: 1rem;
        background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .card-modern {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: none;
        border-radius: 24px;
        box-shadow: var(--shadow-light);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    .form-control-modern {
        border: 2px solid rgba(139, 92, 246, 0.1);
        border-radius: 16px;
        padding: 0.8rem 1.2rem;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .form-control-modern:focus {
        border-color: var(--primary-purple);
        box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.2);
        background: rgba(255, 255, 255, 1);
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.8rem;
        display: flex;
        align-items: center;
    }

    .form-label i {
        color: var(--primary-purple);
        margin-right: 0.5rem;
    }

    .btn-modern {
        padding: 0.8rem 2rem;
        border-radius: 16px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary-modern {
        background: linear-gradient(135deg, var(--primary-purple), var(--primary-blue));
        color: white;
    }

    .btn-primary-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.3);
        color: white;
    }
</style>

<div class="container">
    <h1 class="page-title">
        <i class="bi bi-plus-circle"></i>Buat Tugas Baru
    </h1>
    
    {{-- Tampilkan Pesan Error Validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong>Terjadi Kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="card card-modern">
        <div class="card-body" style="padding: 2rem;">
            <form id="taskForm" 
                  method="POST" 
                  action="{{ route('admin.tugas.store') }}" 
                  enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="taskTitle" class="form-label">
                            <i class="bi bi-pencil-square"></i>Judul Tugas
                        </label>
                        <input type="text" 
                               class="form-control form-control-modern" 
                               id="taskTitle" 
                               name="judul" 
                               placeholder="Masukkan judul tugas..." 
                               value="{{ old('judul') }}" 
                               required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="taskDeadline" class="form-label">
                            <i class="bi bi-calendar-date"></i>Deadline
                        </label>
                        <input type="datetime-local" 
                               class="form-control form-control-modern" 
                               id="taskDeadline" 
                               name="deadline" 
                               value="{{ old('deadline') }}" 
                               required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="taskSubject" class="form-label">
                            <i class="bi bi-book"></i>Mata Pelajaran
                        </label>
                        
                        {{-- PERBAIKAN: Menggunakan mapel_id dan data terfilter --}}
                        <select class="form-control form-control-modern" 
                                 id="taskSubject" 
                                 name="mapel_id" {{-- WAJIB: Ganti name="mata_pelajaran" --}}
                                 required>
                            <option value="">Pilih mata pelajaran</option>
                            
                            @foreach ($mapelYangDiampu as $mapel)
                                <option value="{{ $mapel->id }}" 
                                        {{ old('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="taskClass" class="form-label">
                            <i class="bi bi-people"></i>Kelas
                        </label>
                        <select class="form-control form-control-modern" 
                                 id="taskClass" 
                                 name="kelas" 
                                 required>
                            <option value="">Pilih kelas</option>
                            <option value="VII A" {{ old('kelas') == 'VII A' ? 'selected' : '' }}>VII A</option>
                            <option value="VII B" {{ old('kelas') == 'VII B' ? 'selected' : '' }}>VII B</option>
                            <option value="VIII A" {{ old('kelas') == 'VIII A' ? 'selected' : '' }}>VIII A</option>
                            <option value="VIII B" {{ old('kelas') == 'VIII B' ? 'selected' : '' }}>VIII B</option>
                            <option value="IX A" {{ old('kelas') == 'IX A' ? 'selected' : '' }}>IX A</option>
                            <option value="IX B" {{ old('kelas') == 'IX B' ? 'selected' : '' }}>IX B</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="taskDescription" class="form-label">
                        <i class="bi bi-text-paragraph"></i>Deskripsi Tugas
                    </label>
                    <textarea class="form-control form-control-modern" 
                              id="taskDescription" 
                              name="deskripsi" 
                              rows="5" 
                              placeholder="Jelaskan detail tugas yang harus dikerjakan siswa..." 
                              required>{{ old('deskripsi') }}</textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="taskFile" class="form-label">
                            <i class="bi bi-paperclip"></i>Upload File (Opsional)
                        </label>
                        <input type="file" 
                               class="form-control form-control-modern" 
                               id="taskFile" 
                               name="file" 
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.png">
                        <small class="text-muted">Format yang didukung: PDF, DOC, PPT, JPG, PNG (Max 10MB)</small>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="taskPoints" class="form-label">
                            <i class="bi bi-award"></i>Poin/Nilai Maksimal
                        </label>
                        <input type="number" 
                               class="form-control form-control-modern" 
                               id="taskPoints" 
                               name="poin" 
                               min="1" 
                               max="100" 
                               value="{{ old('poin', 100) }}" 
                               required>
                    </div>
                </div>
                
                <div class="text-end">
                    <button type="reset" class="btn btn-secondary me-2">
                        <i class="bi bi-x-circle"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary-modern btn-modern">
                        <i class="bi bi-save"></i> Simpan Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection