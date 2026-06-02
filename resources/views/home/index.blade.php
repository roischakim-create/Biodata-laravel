@extends('layouts.app')

@section('content')

<nav class="navbar navbar-expand-lg py-3">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#home">
            Portfolio
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#home">About Me</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#portfolio">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>
            </ul>
            <a href="/login" class="btn btn-dark">Hire Me</a>
        </div>

    </div>
</nav>

<section id="home" class="hero-section">
    <div class="container">
       
            <div class="row align-items-center">
                <div class="col-lg-6 hero-text">
                <small>SOFTWARE ENGINEERING</small>
                @if($profile)
                    <h1>Halo, saya {{ $profile->nama }}</h1>
                    <p class="text-muted mb-3">{{ $profile->profesi }}</p>
                    <p>{{ $profile->deskripsi }}</p>
                @else
                    <h1>Halo, saya Aufa Roisul</h1>
                    <p class="text-muted mb-3">Software Engineer</p>
                    <p>
                        Seorang desainer produk digital dengan fokus pada
                        kesederhanaan dan fungsionalitas. Saya membantu bisnis
                        membangun produk yang bermakna melalui riset mendalam
                        dan desain yang presisi.
                    </p>
                @endif
            </div>
            <div class="col-lg-6 text-center">
                @if($profile && $profile->foto)
                    @php
                        $foto = $profile->foto;
                        if (! str_contains($foto, '/')) {
                            $foto = 'uploads/profile/' . $foto;
                        }
                    @endphp
                    <img src="{{ asset($foto) }}" alt="Profile" class="profile-img">
                @endif
            </div>
        
    </div>
</div>
</section>

<section class="skills-section text-center">
    
        
            <h2 class="section-title">Keterampilan</h2>
            <div class="skills-wrapper">
                @foreach($skills as $skill)
                    <span class="skill-badge">{{ $skill->nama_skill }}</span>
                @endforeach
            </div>
       
    
</section>

<section class="education-section">
    <div class="container">
        
            <div class="row">
            <div class="col-lg-4 mb-4">
                <h2 class="education-title">Edukasi</h2>
                <div class="education-line"></div>
            </div>
            <div class="col-lg-8">
                <div class="edu-item">
                    <h5>UNIVERSITAS KRISTEN SATYA WACANA</h5>
                    <p>Sarjana Program Studi Teknik Informatika</p>
                </div>
                <div class="edu-item">
                    <h5>SMK Budi Utomo Gadingmangu Jombang</h5>
                    <p>Teknik Komputer Jaringan</p>
                </div>
                <div class="edu-item">
                    <h5>SMP Budi Utomo Gadingmangu Jombang</h5>
                </div>
                <div class="edu-item mb-0">
                    <h5>SD Sugihan 01 Tengaran</h5>
                </div>
            </div>
        
    </div>
</div>
</section>

<section id="portfolio" class="section-bg py-5">
    <div class="container">
        
            <div class="text-center mb-5">
                <h2 class="section-title">Portfolio</h2>
            </div>

            @if(isset($projects) && $projects->count())
                <div class="row g-4">
                    @foreach($projects as $project)
                        <div class="col-md-6 col-lg-4">
                            <div class="card-project h-100">
                                @if($project->gambar)
                                    @php
                                        $gambar = $project->gambar;
                                        if (! str_contains($gambar, '/')) {
                                            $gambar = 'uploads/projects/'.$gambar;
                                        }
                                    @endphp
                                    <img src="{{ asset($gambar) }}" class="card-img-top" alt="{{ $project->judul }}">
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <h5 class="fw-bold">{{ $project->judul }}</h5>
                                    <p class="text-muted mb-3">{{ Str::limit($project->deskripsi, 120) }}</p>
                                    <div class="mt-auto">
                                        <span class="badge bg-dark mb-3">{{ $project->teknologi }}</span>
                                        @if($project->github)
                                            <a href="{{ $project->github }}" target="_blank" class="btn btn-sm btn-dark w-100">Lihat Github</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-muted">Belum ada portofolio untuk ditampilkan.</p>
            @endif
        
    </div>
</section>

<footer id="contact">
    <div class="container-fluid">
        <div class="footer-card">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <div>
                        <strong>Portfolio</strong><br>
                        <small>© {{ date('Y') }} Portfolio. All rights reserved.</small>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms of Service</a>
                        <a href="#">LinkedIn</a>
                        @if(!empty($profile->github))
                            <a href="{{ $profile->github }}" target="_blank" rel="noopener">Github</a>
                        @else
                            <a href="#">Github</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

@endsection
