@extends('layouts.app')

@section('title', 'Data Petugas')

@section('content')

<div class="page-header-container">
    <div>
        <h1 class="page-header-title">Master Data Petugas</h1>
        <p class="page-header-desc">Manajemen kredensial pengguna dan pengaturan hak akses level staf tata usaha</p>
    </div>
    <div>
        <button type="button" class="btn btn-pro btn-pro-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPetugas">
            <i class="bi bi-person-plus"></i>
            <span>Tambah Petugas</span>
        </button>
    </div>
</div>

<div class="card-pro">
    <div class="card-pro-header">
        <h2 class="card-pro-title">
            <i class="bi bi-shield-person text-muted"></i>
            <span>Daftar Pengguna Sistem</span>
        </h2>
        <span class="text-muted small">Total: {{ $petugas->total() }} Pengguna</span>
    </div>
    <div class="table-responsive">
        <table class="table-pro">
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Nama Petugas</th>
                    <th>Username</th>
                    <th>Tingkat Hak Akses</th>
                    <th>Status Layanan</th>
                    <th class="text-center" style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $p)
                    <tr>
                        <td class="text-muted" style="font-size:12px;">#{{ $p->id_petugas }}</td>
                        <td>
                            <strong class="text-dark">{{ $p->nama_petugas }}</strong>
                        </td>
                        <td>
                            <code class="text-dark">{{ $p->username }}</code>
                        </td>
                        <td>
                            @if($p->level === 'admin')
                                <span class="badge-clean badge-clean-primary">Administrator</span>
                            @else
                                <span class="badge-clean badge-clean-secondary">Kasir TU</span>
                            @endif
                        </td>
                        <td>
                            <span class="text-success small fw-medium"><i class="bi bi-dot"></i>Aktif</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="btn btn-pro btn-pro-outline btn-sm py-1 px-2" title="Edit"
                                    data-bs-toggle="modal" data-bs-target="#modalEditPetugas"
                                    data-id="{{ $p->id_petugas }}"
                                    data-nama="{{ $p->nama_petugas }}"
                                    data-username="{{ $p->username }}"
                                    data-level="{{ $p->level }}">
                                    <i class="bi bi-pencil text-muted"></i>
                                </button>
                                @if($p->id_petugas !== auth('petugas')->id())
                                    <form action="{{ route('petugas.destroy', $p->id_petugas) }}" method="POST" class="d-inline m-0 p-0"
                                        onsubmit="return confirm('Hapus akun petugas {{ $p->nama_petugas }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-pro btn-pro-outline btn-sm py-1 px-2" title="Hapus">
                                            <i class="bi bi-trash text-danger"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            Belum ada akun pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($petugas->hasPages())
        <div class="card-pro-footer bg-white">
            {{ $petugas->links() }}
        </div>
    @endif
</div>

<!-- Modal Tambah Petugas -->
<div class="modal fade" id="modalTambahPetugas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-sm rounded-2">
            <form action="{{ route('petugas.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold fs-6">Tambah Akun Petugas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-pro">Nama Lengkap Petugas</label>
                        <input type="text" name="nama_petugas" class="form-control form-control-pro" placeholder="Nama lengkap petugas kasir" maxlength="35" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Username Akun</label>
                        <input type="text" name="username" class="form-control form-control-pro" placeholder="Username untuk login" maxlength="25" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Kata Sandi</label>
                        <input type="password" name="password" class="form-control form-control-pro" placeholder="Minimal 4 karakter" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Level Hak Akses</label>
                        <select name="level" class="form-select form-select-pro" required>
                            <option value="petugas">Petugas (Staf Kasir TU)</option>
                            <option value="admin">Administrator (Akses Penuh)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-pro btn-pro-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pro btn-pro-primary">Simpan Petugas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Petugas -->
<div class="modal fade" id="modalEditPetugas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-sm rounded-2">
            <form id="formEditPetugas" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom py-3">
                    <h5 class="modal-title fw-bold fs-6">Edit Data Petugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-pro">Nama Lengkap Petugas</label>
                        <input type="text" name="nama_petugas" id="edit_nama_petugas" class="form-control form-control-pro" maxlength="35" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Username Akun</label>
                        <input type="text" name="username" id="edit_username" class="form-control form-control-pro" maxlength="25" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Reset Kata Sandi (Opsional)</label>
                        <input type="password" name="password" class="form-control form-control-pro" placeholder="Biarkan kosong jika tidak diubah">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-pro">Level Hak Akses</label>
                        <select name="level" id="edit_level" class="form-select form-select-pro" required>
                            <option value="petugas">Petugas (Staf Kasir TU)</option>
                            <option value="admin">Administrator (Akses Penuh)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2">
                    <button type="button" class="btn btn-pro btn-pro-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-pro btn-pro-primary">Perbarui Petugas</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('modalEditPetugas').addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        const id = btn.getAttribute('data-id');
        document.getElementById('formEditPetugas').action = '/petugas/' + id;
        document.getElementById('edit_nama_petugas').value = btn.getAttribute('data-nama');
        document.getElementById('edit_username').value = btn.getAttribute('data-username');
        document.getElementById('edit_level').value = btn.getAttribute('data-level');
    });
</script>
@endsection
