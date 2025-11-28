@extends('layouts.master')

@section('title', 'Daftar Mahasiswa')

@section('content')
<div class="container-fluid px-4">
    <div class="card animate__animated animate__fadeIn shadow-sm border-0">
        <div class="card-header bg-gradient-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-user-graduate me-2"></i>Daftar Mahasiswa
                    </h5>
                </div>
                @if(auth()->user()->level == 'admin')
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-light btn-sm rounded-pill">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Baru
                </a>
                @endif
            </div>
        </div>
        <div class="card-body p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive rounded-3 overflow-hidden">
                <table class="table table-hover align-middle mb-0 bg-white">
                    <thead class="bg-light">
                        <tr>
                            <th class="fw-semibold text-muted text-center">No</th>
                            <th class="fw-semibold text-muted text-center">NIM</th>
                            <th class="fw-semibold text-muted text-center">Nama</th>
                            <th class="fw-semibold text-muted text-center">Jenis Kelamin</th>
                            <th class="fw-semibold text-muted text-center">Program Studi</th>
                            <th class="fw-semibold text-muted text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswa as $mhs)
                        <tr class="border-bottom">
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1">
                                    {{ $mhs->nim }}
                                </span>
                            </td>
                            <td>{{ $mhs->nama }}</td>
                            <td class="text-center">{{ $mhs->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $mhs->prodi }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    @if(auth()->user()->level == 'admin')
                                    <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="btn btn-sm btn-outline-info rounded-start" data-bs-toggle="tooltip">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-end" data-bs-toggle="tooltip" onclick="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                    @endif
                                    <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="btn btn-sm btn-outline-info rounded-start" data-bs-toggle="tooltip">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-user-slash text-muted fa-3x mb-3"></i>
                                    <h6 class="fw-semibold text-muted">Belum ada data mahasiswa</h6>
                                    <a href="{{ route('mahasiswa.create') }}" class="btn btn-sm btn-primary mt-2 rounded-pill">
                                        <i class="fas fa-plus me-1"></i> Tambah Mahasiswa
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($mahasiswa->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted small">
                    Menampilkan <span class="fw-semibold">{{ $mahasiswa->firstItem() }}</span> sampai 
                    <span class="fw-semibold">{{ $mahasiswa->lastItem() }}</span> dari 
                    <span class="fw-semibold">{{ $mahasiswa->total() }}</span> mahasiswa
                </div>
                <div>
                    {{ $mahasiswa->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
        border: none;
    }
    .card-header {
        border-bottom: none;
        padding: 1.25rem 1.5rem;
    }
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
    }
    .table th {
        padding: 1rem 1.5rem;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    .table td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
    }
    .btn-group .btn {
        border-radius: 0;
    }
    .btn-group .btn:first-child {
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
    }
    .btn-group .btn:last-child {
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }
    .table thead {
        background-color: #0ea5e9;
    }
    .table thead th {
        color: white !important;
        border-bottom: none;
    }
    .table thead th:hover {
        background-color: #0c8fd1;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    })
</script>
@endpush
