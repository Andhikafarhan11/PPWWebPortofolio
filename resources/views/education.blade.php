@extends('layouts.app')

@section('title', 'Education - Portfolio')

@section('content')
<div class="container py-4">
    <h1 class="fw-bold mb-4">Riwayat Pendidikan</h1>

    @forelse ($educations as $edu)
        <div class="card shadow-sm border-0 rounded-3 mb-3">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                    <h2 class="h5 fw-bold mb-0">{{ $edu->institution }}</h2>
                    <span class="badge bg-primary-subtle text-primary px-3 py-2">{{ $edu->period }}</span>
                </div>
                <p class="fw-semibold text-secondary mb-2">{{ $edu->degree }}</p>
                @if(!empty($edu->description))
                    <p class="text-muted mb-0">{{ $edu->description }}</p>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-light border text-muted">Belum ada data pendidikan.</div>
    @endforelse
</div>
@endsection
