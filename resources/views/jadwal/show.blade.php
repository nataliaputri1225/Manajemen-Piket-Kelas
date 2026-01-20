@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Detail Jadwal Piket</h5>
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>NIS</strong></div>
                        <div class="col-md-8">: {{ $siswa->nis }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Nama Siswa</strong></div>
                        <div class="col-md-8">: {{ $siswa->nama }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Kelas</strong></div>
                        <div class="col-md-8">: {{ $siswa->kelas }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Hari Piket</strong></div>
                        <div class="col-md-8">: {{ $siswa->hari->nama_hari ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Tugas</strong></div>
                        <div class="col-md-8">:
                            <span class="badge bg-primary rounded-3 fw-semibold">
                                {{ $siswa->pekerjaan->nama_pekerjaan ?? '-' }}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('jadwal.index') }}" class="btn btn-light me-2">Kembali</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('jadwal.edit', $siswa->id) }}" class="btn btn-warning">Edit Jadwal</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection