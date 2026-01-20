@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex gap-2 d-print-none">
                <button onclick="window.print()" class="btn btn-success btn-sm">
                    <i class="ti ti-printer"></i> Print
                </button>
                <a href="{{ route('pekerjaan.create') }}" class="btn btn-primary btn-sm">Tambah Pekerjaan</a>
            </div>
        </div>

        <form action="{{ route('pekerjaan.index') }}" method="GET" class="mb-4 d-print-none">
            <div class="row align-items-end g-2">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Cari Nama Pekerjaan..."
                        value="{{ request('search') }}">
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
                            <h6 class="fw-semibold mb-0">Nama Pekerjaan</h6>
                        </th>
                        <th class="border-bottom-0 text-center d-print-none">
                            <h6 class="fw-semibold mb-0">Aksi</h6>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pekerjaans as $pekerjaan)
                        <tr>
                            <td class="border-bottom-0">
                                <p class="mb-0 fw-normal">{{ $pekerjaan->nama_pekerjaan }}</p>
                            </td>
                            <td class="border-bottom-0 text-center d-print-none">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <a href="{{ route('pekerjaan.edit', $pekerjaan->id) }}"
                                        class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('pekerjaan.destroy', $pekerjaan->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus pekerjaan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    </div>
@endsection

@section('js')
    <script>
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            const len = searchInput.value.length;
            if (len > 0) {
                searchInput.focus();
                searchInput.setSelectionRange(len, len);
            }

            let timeout = null;
            searchInput.addEventListener('input', function () {
                clearTimeout(timeout);
                if (this.value.length >= 3 || this.value.length === 0) {
                    timeout = setTimeout(() => {
                        this.form.submit();
                    }, 500);
                }
            });
        }
    </script>
@endsection