@extends('layouts.app')

@section('title', 'Edit Pengaduan')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Edit Pengaduan</h2>
    <p class="text-muted">Ubah informasi pengaduan Anda</p>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pengaduan.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}" {{ $pengaduan->kategori_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul Pengaduan <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" required value="{{ $pengaduan->judul }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control" rows="5" required>{{ $pengaduan->deskripsi }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control" required value="{{ $pengaduan->lokasi }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prioritas <span class="text-danger">*</span></label>
                        <select name="prioritas" class="form-select" required>
                            <option value="rendah" {{ $pengaduan->prioritas == 'rendah' ? 'selected' : '' }}>Rendah</option>
                            <option value="sedang" {{ $pengaduan->prioritas == 'sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="tinggi" {{ $pengaduan->prioritas == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                        </select>
                    </div>

                    @if($pengaduan->foto)
                    <div class="mb-3">
                        <label class="form-label">Foto Saat Ini</label><br>
                        <img src="{{ asset('uploads/pengaduan/' . $pengaduan->foto) }}" alt="Foto" class="img-thumbnail" style="max-width: 300px;">
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Ubah Foto (Opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection