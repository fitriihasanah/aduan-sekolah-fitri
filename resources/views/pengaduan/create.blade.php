@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Buat Pengaduan Baru</h2>
    <p class="text-muted">Laporkan masalah sarana dan prasarana sekolah</p>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul Pengaduan <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Kursi rusak di kelas XII RPL 1" required value="{{ old('judul') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Jelaskan detail masalah yang ingin dilaporkan..." required>{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Ruang Kelas XII RPL 1" required value="{{ old('lokasi') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prioritas <span class="text-danger">*</span></label>
                        <select name="prioritas" class="form-select" required>
                            <option value="rendah" {{ old('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                            <option value="sedang" {{ old('prioritas') == 'sedang' ? 'selected' : '' }} selected>Sedang</option>
                            <option value="tinggi" {{ old('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                        </select>
                        <small class="text-muted">Pilih tingkat urgensi pengaduan</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto (Opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB</small>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kirim Pengaduan
                        </button>
                        <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle"></i> Panduan Pengaduan</h6>
                <ul class="small">
                    <li class="mb-2">Pilih kategori yang sesuai dengan masalah</li>
                    <li class="mb-2">Berikan judul yang jelas dan deskriptif</li>
                    <li class="mb-2">Jelaskan masalah secara detail</li>
                    <li class="mb-2">Sebutkan lokasi spesifik kejadian</li>
                    <li class="mb-2">Upload foto jika memungkinkan</li>
                    <li class="mb-2">Tentukan tingkat prioritas dengan bijak</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection