@extends('layouts.app')

@section('title', 'About Me - Portfolio')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <h1 class="fw-bold mb-3">Tentang Saya</h1>
            <p class="lead text-secondary">
                Saya adalah seorang mahasiswa TRPL yang memiliki ketertarikan mendalam pada Full-Stack Web Development.
            </p>
            <p class="text-muted mb-0">
                Dalam setiap proses pengembangan perangkat lunak, saya mengutamakan penulisan kode yang bersih,
                skalabilitas sistem, serta penerapan praktik terbaik industri. Saya terbiasa memecahkan masalah
                kompleks secara logis dan terus mengeksplorasi teknologi web terbaru.
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <h3 class="h5 fw-bold mb-3">Keahlian Utama</h3>
            <ul class="list-group list-group-flush">
                <li class="list-group-item px-0"><strong>Backend:</strong> PHP, Laravel Framework, RESTful API</li>
                <li class="list-group-item px-0"><strong>Frontend:</strong> HTML5, CSS3, JavaScript, Bootstrap, Blade Templating</li>
                <li class="list-group-item px-0"><strong>Database:</strong> MySQL, Relational Database Design</li>
                <li class="list-group-item px-0"><strong>Tools &amp; Version Control:</strong> Git, GitHub, VS Code, Vite</li>
            </ul>
        </div>
    </div>

    <h3 class="h4 fw-bold mb-3">Pengalaman</h3>
    @forelse ($experiences as $exp)
        <div class="card shadow-sm border-0 rounded-3 mb-3">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-1">
                    <h4 class="h5 fw-bold mb-0">{{ $exp->title }} — {{ $exp->company }}</h4>
                    <span class="badge bg-light text-dark border">{{ $exp->period }}</span>
                </div>
                @if(!empty($exp->description))
                    <p class="text-muted mb-0 mt-2">{{ $exp->description }}</p>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-light border text-muted">Belum ada data pengalaman.</div>
    @endforelse
</div>
@endsection
