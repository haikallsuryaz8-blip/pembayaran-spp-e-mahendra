@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')

<div class="page-header-container">
    <div>
        <h1 class="page-header-title">Master Data Siswa</h1>
        <p class="page-header-desc">Pengelolaan data peserta didik, kelas, dan penetapan tarif iuran SPP</p>
    </div>
    <div>
        <button type="button" class="btn btn-pro btn-pro-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
            <i class="bi bi-person-plus"></i>
            <span>Tambah Siswa</span>
        </button>
    </div>
</div>

<!-- Filter & Pencarian -->
<div class="card-pro mb-3">
    <div class="card-pro-body py-3">
        <form action="{{ route('siswa.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-pro" placeholder="Cari nama, NISN, atau nomor NIS...">
            </div>
            <div class="col-12 col-md-4">
                <select name="id_kelas" class="form-select form-select-pro">
                    <option value="">-- Semua Rombel Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id_kelas }}" {{ request('id_kelas') == $k->id_kelas ? 'selected' : '' }}>
                            {{ $k->nama_kelas }} ({{ $k->kompetensi_keahlian }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" class="btn btn-pro btn-pro-outline w-100 justify-content-center">
                    <span>Terapkan Filter</span>
                </button>
            </div>
            <div class="col-6 col-md-1">
                <a href="{{ route('siswa.index') }}" class="btn btn-pro btn-pro-outline w-100 justify-content-center" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Siswa -->
<div class="card-pro">
    <div class="card-pro-header">
        <h2 class="card-pro-title">
            <i class="bi bi-people text-muted"></i>
            <span>Daftar Siswa Terdaftar</span>
        </h2>
        <span class="text-muted small">Total: {{ $siswa->total() }} Siswa</span>
    </div>
    <div class="table-responsive">
        <table class="table-pro">
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>NISN / NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas / Jurusan</th>
                    <th>Tarif SPP</th>
                    <th>Kontak</th>
                    <th class="text-center" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $idx => $s)
                    <tr>
                        <td class="text-muted" style="font-size:12px;">{{ $siswa->firstItem() + $idx }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $s->nisn }}</div>
                            <div class="text-muted" style="font-size: 11px;">NIS: {{ $s->nis }}</div>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $s->nama }}</strong>
                        </td>
                        <td>
                            <span class="badge-clean badge-clean-secondary">{{ $s->kelas->nama_kelas ?? '-' }}</span>
                            <div class="text-muted mt-1" style="font-size: 11px;">{{ $s->kelas->kompetensi_keahlian ?? '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">Rp {{ number_format($s->spp->nominal ?? 0, 0, ',', '.') }}</div>
                            <div class="text-muted" style="font-size: 11px;">T.A {{ $s->spp->tahun ?? '-' }}</div>
                        </td>
                        <td class="text-muted" style="font-size: 12px;">{{ $s->no_telp ?: '-' }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('transaksi.index', ['nisn' => $s->nisn]) }}" class="btn btn-pro btn-pro-outline btn-sm py-1 px-2" title="Entri Bayar">
                                    <i class="bi bi-cash text-success"></i>
                                </a>
                                <button type="button" class="btn btn-pro btn-pro-outline btn-sm py-1 px-2" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#modalEditSiswa"
                                    data-nisn="{{ $s->nisn }}" data-nis="{{ $s->nis }}" data-nama="{{ $s->nama }}"
                                    data-id_kelas="{{ $s->id_kelas }}" data-id_spp="{{ $s->id_spp }}"
                                    data-no_telp="{{ $s->no_telp }}" data-alamat="{{ $s->alamat }}">
                                    <i class="bi bi-pencil text-muted"></i>
                                </button>
                                <form action="{{ route('siswa.destroy', $s->nisn) }}" method="POST" class="d-inline m-0 p-0"
                                    onsubmit="return confirm('Hapus data siswa {{ $s->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-pro btn-pro-outline btn-sm py-1 px-2" title="Hapus">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            Data siswa tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($siswa->hasPages())
        <div class="card-pro-footer bg-white">
            {{ $siswa->appends(request()->all())->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah Siswa -->
<div class="modal fade" id="modalTambahSiswa" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-sm rounded-2">
            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold fs-6">Tambah Data Siswa Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-pro">NISN (10 Digit) <span class="text-danger">*</span></label>
                            <input type="text" name="nisn" class="form-control form-control-pro" placeholder="10 digit nomor NISN" maxlength="10" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">NIS (Nomor Induk Siswa) <span class="text-danger">*</span></label>
                            <input type="text" name="nis" class="form-control form-control-pro" placeholder="Nomor NIS siswa" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-pro">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control form-control-pro" placeholder="Masukkan nama lengkap siswa" required maxlength="35">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">Kelas / Rombel <span class="text-danger">*</span></label>
                            <select name="id_kelas" class="form-select form-select-pro" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }} ({{ $k->kompetensi_keahlian }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">Tarif SPP <span class="text-danger">*</span></label>
                            <select name="id_spp" class="form-select form-select-pro" required>
                                <option value="">-- Pilih Tarif SPP --</option>
                                @foreach($spp as $sp)
                                    <option value="{{ $sp->id_spp }}">Rp {{ number_format($sp->nominal, 0, ',', '.') }} / bln (T.A {{ $sp->tahun }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">Nomor Telepon</label>
                            <input type="text" name="no_telp" class="form-control form-control-pro" placeholder="08xxxxxxxxxx" maxlength="13">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">Alamat Tinggal</label>
                            <input type="text" name="alamat" class="form-control form-control-pro" placeholder="Alamat domisili siswa">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-pro btn-pro-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pro btn-pro-primary">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Siswa -->
<div class="modal fade" id="modalEditSiswa" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-sm rounded-2">
            <form id="formEditSiswa" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold fs-6">Edit Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label-pro">NISN</label>
                            <input type="text" id="edit_nisn" class="form-control form-control-pro bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" id="edit_nis" class="form-control form-control-pro" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-pro">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="edit_nama" class="form-control form-control-pro" required maxlength="35">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">Kelas <span class="text-danger">*</span></label>
                            <select name="id_kelas" id="edit_id_kelas" class="form-select form-select-pro" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }} ({{ $k->kompetensi_keahlian }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">Tarif SPP <span class="text-danger">*</span></label>
                            <select name="id_spp" id="edit_id_spp" class="form-select form-select-pro" required>
                                <option value="">-- Pilih Tarif SPP --</option>
                                @foreach($spp as $sp)
                                    <option value="{{ $sp->id_spp }}">Rp {{ number_format($sp->nominal, 0, ',', '.') }} / bln (T.A {{ $sp->tahun }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">No. Telepon</label>
                            <input type="text" name="no_telp" id="edit_no_telp" class="form-control form-control-pro" maxlength="13">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label-pro">Alamat</label>
                            <input type="text" name="alamat" id="edit_alamat" class="form-control form-control-pro">
                        </div>
                        <div class="col-12">
                            <label class="form-label-pro">Reset Kata Sandi (Opsional)</label>
                            <input type="password" name="password" class="form-control form-control-pro" placeholder="Kosongkan bila tidak ingin mengubah kata sandi siswa">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-pro btn-pro-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pro btn-pro-primary">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('modalEditSiswa').addEventListener('show.bs.modal', function(event) {
        const btn = event.relatedTarget;
        const nisn = btn.getAttribute('data-nisn');
        const form = document.getElementById('formEditSiswa');

        form.action = '/siswa/' + nisn;
        document.getElementById('edit_nisn').value = nisn;
        document.getElementById('edit_nis').value = btn.getAttribute('data-nis');
        document.getElementById('edit_nama').value = btn.getAttribute('data-nama');
        document.getElementById('edit_id_kelas').value = btn.getAttribute('data-id_kelas');
        document.getElementById('edit_id_spp').value = btn.getAttribute('data-id_spp');
        document.getElementById('edit_no_telp').value = btn.getAttribute('data-no_telp') || '';
        document.getElementById('edit_alamat').value = btn.getAttribute('data-alamat') || '';
    });
</script>
@endsection
