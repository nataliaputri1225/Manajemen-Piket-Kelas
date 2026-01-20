@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="card-title fw-semibold">Jadwal Piket</h5>
                <div class="d-flex gap-2 d-print-none">
                    <button onclick="window.print()" class="btn btn-success btn-sm">
                        <i class="ti ti-printer"></i> Print
                    </button>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
                            Tambah Jadwal
                        </a>
                    @endif
                </div>
            </div>

            <form action="{{ route('jadwal.index') }}" method="GET" class="mb-4 d-print-none">
                <div class="row align-items-end g-2">
                    <div class="col-md-4">
                        <label for="hari_id" class="form-label">Cari Berdasarkan Hari</label>
                        <select name="hari_id" id="hari_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Hari</option>
                            @foreach ($haris as $hari)
                                <option value="{{ $hari->id }}" {{ request('hari_id') == $hari->id ? 'selected' : '' }}>
                                    {{ $hari->nama_hari }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Cari</button>
                    </div>
                </div>
            </form>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4">
                        <tr>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Nama Hari</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Nama Siswa</h6>
                            </th>
                            <th class="border-bottom-0">
                                <h6 class="fw-semibold mb-0">Tugas Apa</h6>
                            </th>
                            @if(auth()->user()->isAdmin())
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswas as $siswa)
                            <tr>
                                <td class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">{{ $siswa->hari->nama_hari ?? '-' }}</h6>
                                </td>
                                <td class="border-bottom-0">
                                    <p class="mb-0 fw-normal">{{ $siswa->nama }}</p>
                                </td>
                                <td class="border-bottom-0">
                                    <span
                                        class="badge bg-primary rounded-3 fw-semibold">{{ $siswa->pekerjaan->nama_pekerjaan ?? '-' }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection