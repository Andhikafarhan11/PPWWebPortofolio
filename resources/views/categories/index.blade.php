@extends('layouts.app')

@section('title', 'Kelola Kategori (Admin)')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Kelola Kategori</h2>
        <a href="{{ route('post.dashboard') }}" class="btn btn-outline-secondary btn-sm">Ke Dashboard</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Kategori Sederhana --}}
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-3">Tambah Kategori Baru</h5>
            <form action="{{ route('post.categories.store') }}" method="POST" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-9">
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Masukkan nama kategori baru..."
                           value="{{ old('name') }}"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-success">+ Tambah Kategori</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Kategori --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Jumlah Project</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr>
                                <td class="ps-4">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td><code class="text-muted">{{ $category->slug }}</code></td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        {{ $category->projects_count }} project
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('post.categories.edit', $category->id) }}" class="btn btn-sm btn-warning text-white">
                                            Edit
                                        </a>
                                        <form action="{{ route('post.categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus kategori {{ $category->name }}? Project yang memakai kategori ini akan diset tanpa kategori.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
