@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Edit Hari</h5>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('hari.update', $hari->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nama_hari" class="form-label">Nama Hari</label>
                            <input type="text" name="nama_hari" id="nama_hari"
                                class="form-control @error('nama_hari') is-invalid @enderror"
                                value="{{ old('nama_hari', $hari->nama_hari) }}" required>
                            @error('nama_hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('hari.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection