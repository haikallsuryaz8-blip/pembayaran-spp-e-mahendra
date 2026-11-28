@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')

<div class="page-header-container">
    <div>
        <h1 class="page-header-title">Master Data Kelas</h1>
        <p class="page-header-desc">Manajemen rombongan belajar dan kompetensi keahlian kejuruan</p>
    </div>
    <div>
        <button type="button" class="btn btn-pro btn-pro-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Kelas</span>
        </button>
    </div>
</div>

<div class="card-pro">
    <div class="card-pro-header">
        <h2 class="card-pro-title">
            <i class="bi bi-building text-muted"></i>
            <span>Daftar Rombel Kelas</span>
        </h2>
        <span class="text-muted small">Total: {{ $kelas->total() }} Kelas</span>
    </div>
    <div class="table-responsive">
        <table class="table-pro">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Rombel Kelas</th>
                    <th>Kompetensi Keahlian (Jurusan)</th>
                    <th class="text-center" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas as $idx => $k)
                    <tr>
                        <td class="text-muted" style="font-size:12px;">{{ $kelas->firstItem() + $idx }}</td>
                        <td>
                            <strong class="text-dark">{{ $k->nama_kelas }}</strong>
                        </td>
                        <td>
                            <span class="text-dark">{{ $k->kompetensi_keahlian }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="btn btn-pro btn-pro-outline btn-sm py-1 px-2" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#modalEditKelas"
                                    data-id="{{ $k->id_kelas }}"
                                    data-nama="{{ $k->nama_kelas }}"
                                    data-kompetensi="{{ $k->kompetensi_keahlian }}">
                                    <i class="bi bi-pencil text-muted"></i>
                                </button>
                                <form action="{{ route('kelas.destroy', $k->id_kelas) }}" method="POST" class="d-inline m-0 p-0"
                                    onsubmit="return confirm('Hapus rombel kelas {{ $k->nama_kelas }}?')">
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
                        <td colspan="4" class="text-center py-5 text-muted">
                            Belum ada data rombel kelas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kelas->hasPages())
        <div class="card-pro-footer bg-white">
            {{ $kelas->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah Kelas -->
<div class="modal fade" id="modalTambahKelas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-sm rounded-2">
            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold fs-6">Tambah Rombel Kelas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-pro">Nama Kelas (Maks. 10 Karakter)</label>
                        <input type="text" name="nama_kelas" class="form-control form-control-pro" placeholder="Contoh: XII RPL 1" maxlength="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Kompetensi Keahlian (Jurusan)</label>
                        <input type="text" name="kompetensi_keahlian" class="form-control form-control-pro" placeholder="Contoh: Rekayasa Perangkat Lunak" maxlength="50" required>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-pro btn-pro-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pro btn-pro-primary">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Kelas -->
<div class="modal fade" id="modalEditKelas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-sm rounded-2">
            <form id="formEditKelas" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold fs-6">Edit Data Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-pro">Nama Kelas</label>
                        <input type="text" name="nama_kelas" id="edit_nama_kelas" class="form-control form-control-pro" maxlength="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Kompetensi Keahlian</label>
                        <input type="text" name="kompetensi_keahlian" id="edit_kompetensi_keahlian" class="form-control form-control-pro" maxlength="50" required>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-pro btn-pro-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pro btn-pro-primary">Perbarui Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('modalEditKelas').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute('data-id');
        document.getElementById('formEditKelas').action = '/kelas/' + id;
        document.getElementById('edit_nama_kelas').value = btn.getAttribute('data-nama');
        document.getElementById('edit_kompetensi_keahlian').value = btn.getAttribute('data-kompetensi');
    });
</script>
@endsection
