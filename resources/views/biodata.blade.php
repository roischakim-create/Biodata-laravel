<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Aufa Roisul</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-light">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Portfolio</a>

        <div>
            <a class="nav-link d-inline mx-2" href="#home">Home</a>
            <a class="nav-link d-inline mx-2" href="#skills">About Me</a>
            <a class="nav-link d-inline mx-2" href="#education">Projects</a>
            <a class="nav-link d-inline mx-2" href="#contact">Contact</a>
        </div>

        <a href="#contact" class="btn btn-dark btn-sm">Hire Me</a>
    </div>
</nav>

<section class="hero py-5" id="home">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <p class="fw-bold text-uppercase">Software Engineering</p>
                <h1>Halo, saya Aufa Roisul</h1>
                <p>
                    Seorang desainer produk digital dengan fokus pada kesederhanaan dan fungsionalitas.
                    Saya membantu bisnis membangun produk yang bermakna melalui riset mendalam dan desain yang presisi.
                </p>
            </div>

            <div class="col-md-5 text-center">
                <img src="{{ asset('images/profile.png') }}" class="profile-img" alt="Foto Profil">
            </div>
        </div>
    </div>
</section>

<section class="skills py-5" id="skills">
    <div class="container text-center">
        <h2>Keterampilan</h2>

        <div class="mt-4">
            <span class="skill-item">Deep Learning</span>
            <span class="skill-item">Figma</span>
            <span class="skill-item">UI/UX Design</span>
            <span class="skill-item">Prototyping</span>
            <span class="skill-item">Python</span>
            <span class="skill-item">C</span>
            <span class="skill-item">Java</span>
            <span class="skill-item">Kotlin</span>
            <span class="skill-item">HTML & CSS</span>
            <span class="skill-item">PHP</span>
            <span class="skill-item">React</span>
            <span class="skill-item">Laravel</span>
            <span class="skill-item">Oracle</span>
        </div>
    </div>
</section>

<section class="education py-5" id="education">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h2>Edukasi</h2>
            </div>

            <div class="col-md-8 education-list">
                <h5>UNIVERSITAS KRISTEN SATYA WACANA</h5>
                <p>Sarjana Program Studi Teknik Informatika</p>

                <h5>SMK Budi Utomo Gadingmangu Jombang</h5>
                <p>Teknik Komputer Jaringan</p>

                <h5>SMP Budi Utomo Gadingmangu Jombang</h5>

                <h5>SD Sugihan 01 Tengaran</h5>
            </div>
        </div>
    </div>
</section>

<footer class="py-3 bg-light" id="contact">
    <div class="container d-flex justify-content-between">
        <p class="mb-0">© 2026 Portfolio. All rights reserved.</p>
        <div>
            <a href="#">LinkedIn</a>
            <a href="#" class="ms-3">GitHub</a>
        </div>
    </div>
</footer>

<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>