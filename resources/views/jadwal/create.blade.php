@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Tambah Jadwal Piket</h5>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('jadwal.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="siswa_id" class="form-label">Siswa</label>
                            <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                                <option value="" selected disabled>Pilih Siswa</option>
                                @foreach($siswas as $siswa)
                                    <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                        {{ $siswa->nis }} - {{ $siswa->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('siswa_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="hari_id" class="form-label">Hari</label>
                            <select name="hari_id" id="hari_id" class="form-select @error('hari_id') is-invalid @enderror">
                                <option value="" selected disabled>Pilih Hari</option>
                                @foreach($haris as $hari)
                                    <option value="{{ $hari->id }}" {{ old('hari_id') == $hari->id ? 'selected' : '' }}>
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
                            <select name="pekerjaan_id" id="pekerjaan_id" class="form-select @error('pekerjaan_id') is-invalid @enderror">
                                <option value="" selected disabled>Pilih Pekerjaan</option>
                                @foreach($pekerjaans as $pekerjaan)
                                    <option value="{{ $pekerjaan->id }}" {{ old('pekerjaan_id') == $pekerjaan->id ? 'selected' : '' }}>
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
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
