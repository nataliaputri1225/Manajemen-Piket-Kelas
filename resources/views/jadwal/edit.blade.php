@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Edit Jadwal Piket</h5>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('jadwal.update', $siswa->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text" class="form-control" value="{{ $siswa->nama }}" readonly disabled>
                        </div>
                        <div class="mb-3">
                            <label for="hari_id" class="form-label">Hari</label>
                            <select name="hari_id" id="hari_id" class="form-select @error('hari_id') is-invalid @enderror">
                                @foreach($haris as $hari)
                                    <option value="{{ $hari->id }}" {{ (old('hari_id') ?? $siswa->hari_id) == $hari->id ? 'selected' : '' }}>
                                        {{ $hari->nama_hari }}
                                    </option>
                                @endforeach
                            </select>
                            @error('hari_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="pekerjaan_id" class="form-label">Pekerjaan</label>
                            <select name="pekerjaan_id" id="pekerjaan_id"
                                class="form-select @error('pekerjaan_id') is-invalid @enderror">
                                @foreach($pekerjaans as $pekerjaan)
                                    <option value="{{ $pekerjaan->id }}" {{ (old('pekerjaan_id') ?? $siswa->pekerjaan_id) == $pekerjaan->id ? 'selected' : '' }}>
                                        {{ $pekerjaan->nama_pekerjaan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pekerjaan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('jadwal.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection