use App\Models\Siswa;
use App\Models\Hari;

public function index(Request $request)
{
    $haris = Hari::all();

    $siswaPiket = [];
    if ($request->hari_id) {
        $siswaPiket = Siswa::with(['hari', 'pekerjaan'])
            ->where('hari_id', $request->hari_id)
            ->get();
    }

    return view('admin.hari.index', compact('haris', 'siswaPiket'));
    <div class="card mb-4">
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Cari Siswa Piket Berdasarkan Hari</h6>

        <form method="GET" action="{{ route('hari.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select name="hari_id" class="form-select" required>
                        <option value="">-- Pilih Hari --</option>
                        @foreach($haris as $hari)
                            <option value="{{ $hari->id }}"
                                {{ request('hari_id') == $hari->id ? 'selected' : '' }}>
                                {{ $hari->nama_hari }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
    @if(!empty($siswaPiket) && count($siswaPiket) > 0)
    <div class="card mb-4">
        <div class="card-body">
            <h6 class="fw-semibold mb-3">
                Daftar Siswa Piket Hari {{ $siswaPiket->first()->hari->nama_hari }}
            </h6>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Tugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswaPiket as $siswa)
                            <tr>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->kelas }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $siswa->pekerjaan->nama_pekerjaan ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

}
