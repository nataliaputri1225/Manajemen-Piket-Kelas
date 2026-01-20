@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Tambah Pekerjaan</h5>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('pekerjaan.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nama_pekerjaan" class="form-label">Nama Pekerjaan</label>
                            <input type="text" name="nama_pekerjaan" id="nama_pekerjaan"
                                class="form-control @error('nama_pekerjaan') is-invalid @enderror"
                                value="{{ old('nama_pekerjaan') }}" required>
                            @error('nama_pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('pekerjaan.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection