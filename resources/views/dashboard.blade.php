@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 fw-bold text-dark mb-1">Dashboard Admin</h1>
                    <p class="text-muted">Kelola portfolio dan konten Anda di sini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-5">

        <!-- Profile Card -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 transition-all" style="cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;" 
                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 .5rem 1rem rgba(0,0,0,.2)'" 
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow=''">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="display-6 text-primary">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1 text-muted text-uppercase small fw-bold">Profile</h6>
                        <p class="card-text h4 mb-0 fw-bold text-dark">1</p>
                        <small class="text-success">Pengaturan akun</small>
                    </div>
                </div>
                <a href="/profile" class="stretched-link"></a>
            </div>
        </div>

        <!-- Skills Card -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 transition-all" style="cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;" 
                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 .5rem 1rem rgba(0,0,0,.2)'" 
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow=''">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="display-6 text-success">
                            <i class="bi bi-star-fill"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1 text-muted text-uppercase small fw-bold">Skills</h6>
                        <p class="card-text h4 mb-0 fw-bold text-dark">{{ \App\Models\Skill::count() }}</p>
                        <small class="text-success">Kelola keahlian</small>
                    </div>
                </div>
                <a href="/skills" class="stretched-link"></a>
            </div>
        </div>

        <!-- Projects Card -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 transition-all" style="cursor: pointer; transition: transform 0.3s ease, box-shadow 0.3s ease;" 
                 onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 .5rem 1rem rgba(0,0,0,.2)'" 
                 onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow=''">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="display-6 text-warning">
                            <i class="bi bi-folder-fill"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="card-title mb-1 text-muted text-uppercase small fw-bold">Projects</h6>
                        <p class="card-text h4 mb-0 fw-bold text-dark">{{ \App\Models\Project::count() }}</p>
                        <small class="text-success">Kelola projek</small>
                    </div>
                </div>
                <a href="/projects" class="stretched-link"></a>
            </div>
        </div>

    </div>

    <!-- Quick Stats Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-bar-chart me-2"></i>Ringkasan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 col-md-3 mb-3 mb-md-0">
                            <h3 class="fw-bold text-primary">{{ \App\Models\Skill::count() }}</h3>
                            <p class="text-muted small mb-0">Skill Ditambahkan</p>
                        </div>
                        <div class="col-6 col-md-3 mb-3 mb-md-0">
                            <h3 class="fw-bold text-success">{{ \App\Models\Project::count() }}</h3>
                            <p class="text-muted small mb-0">Project Diselesaikan</p>
                        </div>
                        <div class="col-6 col-md-3 mb-3 mb-md-0">
                            <h3 class="fw-bold text-info">{{ \App\Models\Skill::count() + \App\Models\Project::count() }}</h3>
                            <p class="text-muted small mb-0">Total Konten</p>
                        </div>
                        <div class="col-6 col-md-3">
                            <h3 class="fw-bold text-danger">1</h3>
                            <p class="text-muted small mb-0">Profile Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection