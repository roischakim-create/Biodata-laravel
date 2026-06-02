<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Portfolio</title>

<link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f5f5f5;
        color: #111827;
    }
    .navbar {
        background: #ffffff !important;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
    }
    .navbar-brand, .nav-link, .footer a {
        font-weight: 600;
    }
    .nav-link {
        color: #475569 !important;
        transition: color .2s ease;
    }
    .nav-link:hover,
    .nav-link.active {
        color: #0f172a !important;
    }
    .section-bg {
        background: #f8fafc;
    }
    .section-card {
        background: #ffffff;
        border-radius: 32px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        padding: 3rem;
    }
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        position: relative;
        display: inline-block;
    }
    .section-title::after {
        content: '';
        display: block;
        width: 80px;
        height: 3px;
        background: #0f172a;
        margin-top: 1rem;
    }
    .badge-skill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        color: #0f172a;
        border: 1px solid rgba(15, 23, 42, 0.12);
        border-radius: 999px;
        padding: 0.75rem 1.25rem;
        font-size: 0.95rem;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
    }
    .card-project {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
    }
    .card-project .card-img-top {
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        height: 220px;
        object-fit: cover;
    }
    .footer {
        background: #ffffff;
        border-top: 1px solid rgba(15, 23, 42, 0.08);
    }
    .footer a {
        color: #0f172a;
        text-decoration: none;
    }
    .footer a:hover {
        text-decoration: underline;
    }
    .btn-dark {
        background-color: #0f172a;
        border-color: #0f172a;
    }
    .btn-dark:hover {
        background-color: #0a1220;
        border-color: #0a1220;
    }
</style>
</head>

<body>

@auth
@include('layouts.navbar')
@endauth

@yield('content')

<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>