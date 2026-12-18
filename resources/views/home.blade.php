@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
<div class="container py-4">
    {{-- Hero Section --}}
    <div class="card shadow-sm border-0 rounded-3 mb-5">
        <div class="card-body p-4 p-md-5">
            <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2">Portofolio Web</span>
            <h1 class="fw-bold display-6 mb-2">
                Halo, Saya <span class="text-primary">Andhika Farhan Saputra</span>
            </h1>
            <h2 class="h5 text-secondary fw-semibold mb-3">Junior Web Developer &amp; Tech Enthusiast</h2>
            <p class="text-muted mb-4" style="max-width: 720px;">
                Saya berfokus pada pengembangan aplikasi web yang efisien, terstruktur, dan responsif.
                Berbekal pemahaman arsitektur perangkat lunak modern dan framework Laravel,
                saya membangun solusi digital yang berorientasi pada performa dan kemudahan penggunaan.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('projects.index') }}" class="btn btn-primary px-4">Lihat Project</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-secondary px-4">Hubungi Saya</a>
            </div>
        </div>
    </div>

    {{-- Section Featured Projects --}}
    @isset($featured)
        <div class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0">Project Terbaru</h3>
                <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Project &rarr;</a>
            </div>

            @if($featured->count() > 0)
                <div class="row g-4">
                    @foreach($featured as $project)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden">
                                @if($project->thumbnail)
                                    <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                         alt="{{ $project->judul }}"
                                         class="card-img-top"
                                         style="height: 180px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 180px;">
                                        <small>Tidak ada thumbnail</small>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <div class="mb-2">
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            {{ $project->category->name ?? ($project->kategori ?? 'General') }}
                                        </span>
                                    </div>
                                    <h5 class="card-title fw-bold">
                                        <a href="{{ route('projects.show', $project->id) }}" class="text-decoration-none text-dark">
                                            {{ $project->judul }}
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted small flex-grow-1">
                                        {{ $project->short_description ?? Str::limit($project->deskripsi, 100) }}
                                    </p>
                                    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-outline-primary align-self-start">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-light border text-muted">Belum ada project yang dipublikasikan.</div>
            @endif
        </div>
    @endisset

    {{-- Section Skills --}}
    @isset($skills)
        <div>
            <h3 class="fw-bold mb-3">Keahlian (Skills)</h3>

            @if($skills->count() > 0)
                <div class="row g-3">
                    @foreach($skills as $skill)
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow-sm border-0 rounded-3 h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold">{{ $skill->name }}</span>
                                        <span class="badge bg-light text-dark border">{{ $skill->level }}%</span>
                                    </div>
                                    @if(!empty($skill->category))
                                        <div class="text-muted small mb-2">{{ $skill->category }}</div>
                                    @endif
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-primary"
                                             role="progressbar"
                                             style="width: {{ min(max((int) $skill->level, 0), 100) }}%"
                                             aria-valuenow="{{ (int) $skill->level }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-light border text-muted">Belum ada data keahlian.</div>
            @endif
        </div>
    @endisset
</div>
@endsection
