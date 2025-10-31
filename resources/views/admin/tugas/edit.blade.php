@extends('layouts.admin')

@section('title', 'Edit Tugas')

@section('content')
<style>
    /* CSS ANDA DI SINI */
    :root {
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
        outline: none;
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

    .btn-warning-modern {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .btn-warning-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
        color: white;
    }

    .btn-secondary {
        border-radius: 16px;
        padding: 0.8rem 2rem;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .btn-modern, .btn-secondary {
            padding: 0.6rem 1.5rem;
            font-size: 0.9rem;
        }
    }
</style>

<h1 class="page-title">
    <i class="bi bi-pencil-square"></i>Edit Tugas
</h1>

<div class="card card-modern">
    <div class="card-body" style="padding: 2rem;">
        {{-- PASTIKAN $task TERSEDIA DARI CONTROLLER --}}
        <form action="{{ route('admin.tugas.update', $task->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH') {{-- Menggunakan PATCH sesuai Controller update --}}
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="taskTitle" class="form-label">
                        <i class="bi bi-pencil-square"></i>Judul Tugas
                    </label>
                    <input type="text" 
                           class="form-control form-control-modern @error('judul') is-invalid @enderror" 
                           id="taskTitle" 
                           name="judul" {{-- 🔥 PERBAIKAN: name="judul" --}}
                           value="{{ old('judul', $task->judul) }}" {{-- 🔥 PERBAIKAN: $task->judul --}}
                           required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-4">
                    <label for="taskDeadline" class="form-label">
                        <i class="bi bi-calendar-date"></i>Deadline
                    </label>
                    <input type="datetime-local" 
                           class="form-control form-control-modern @error('deadline') is-invalid @enderror" 
                           id="taskDeadline" 
                           name="deadline"
                           value="{{ old('deadline', \Carbon\Carbon::parse($task->deadline)->format('Y-m-d\TH:i')) }}" {{-- 🔥 PERBAIKAN: Format datetime-local --}}
                           required>
                    @error('deadline')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="taskSubject" class="form-label">
                        <i class="bi bi-book"></i>Mata Pelajaran
                    </label>
                    <select class="form-control form-control-modern @error('mapel_id') is-invalid @enderror" 
                             id="taskSubject" 
                             name="mapel_id" {{-- 🔥 PERBAIKAN: name="mapel_id" --}}
                             required>
                        <option value="">Pilih mata pelajaran</option>
                        
                        {{-- LOOPING MAPEL YANG DIAMPU OLEH GURU INI --}}
                        @if (isset($mapelYangDiampu))
                            @foreach($mapelYangDiampu as $mapel) 
                                <option value="{{ $mapel->id }}" 
                                        {{ old('mapel_id', $task->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                    {{ $mapel->nama_mapel }}
                                </option> 
                            @endforeach
                        @endif
                    </select>
                    @error('mapel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-4">
                    <label for="taskClass" class="form-label">
                        <i class="bi bi-people"></i>Kelas
                    </label>
                    <select class="form-control form-control-modern @error('kelas') is-invalid @enderror" 
                             id="taskClass" 
                             name="kelas" {{-- 🔥 PERBAIKAN: name="kelas" --}}
                             required>
                        <option value="">Pilih kelas</option>
                        
                        {{-- Karena kelas statis, kita bisa hardcode atau gunakan loop jika data kelas dikirim --}}
                        @foreach(['VII A', 'VII B', 'VIII A', 'VIII B', 'IX A', 'IX B'] as $kelas)
                            <option value="{{ $kelas }}" {{ old('kelas', $task->kelas) == $kelas ? 'selected' : '' }}>{{ $kelas }}</option>
                        @endforeach
                    </select>
                    @error('kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-4">
                <label for="taskDescription" class="form-label">
                    <i class="bi bi-text-paragraph"></i>Deskripsi Tugas
                </label>
                <textarea class="form-control form-control-modern @error('deskripsi') is-invalid @enderror" 
                          id="taskDescription" 
                          name="deskripsi" {{-- 🔥 PERBAIKAN: name="deskripsi" --}}
                          rows="5" 
                          required>{{ old('deskripsi', $task->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="taskFile" class="form-label">
                        <i class="bi bi-paperclip"></i>Upload File Baru (Opsional)
                    </label>
                    <input type="file" 
                           class="form-control form-control-modern @error('file') is-invalid @enderror" 
                           id="taskFile" 
                           name="file" {{-- 🔥 PERBAIKAN: name="file" --}}
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.png">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengubah file. 
                        @if($task->file_path) {{-- 🔥 PERBAIKAN: Menggunakan $task->file_path --}}
                            File saat ini: <strong>{{ basename($task->file_path) }}</strong>
                        @endif
                    </small>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-4">
                    <label for="taskPoints" class="form-label">
                        <i class="bi bi-award"></i>Poin/Nilai Maksimal
                    </label>
                    <input type="number" 
                           class="form-control form-control-modern @error('poin') is-invalid @enderror" {{-- 🔥 PERBAIKAN: @error('poin') --}}
                           id="taskPoints" 
                           name="poin" {{-- 🔥 PERBAIKAN: name="poin" --}}
                           min="1" 
                           max="100" 
                           value="{{ old('poin', $task->poin) }}" {{-- 🔥 PERBAIKAN: $task->poin --}}
                           required>
                    @error('poin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="text-end">
                <a href="{{ route('admin.tugas.index') }}" class="btn btn-secondary me-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-warning-modern btn-modern">
                    <i class="bi bi-save"></i> Update Tugas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection