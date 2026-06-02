@extends('layouts.app')

@section('content')

<div class="container py-5">

<h2>

@if(isset($profile))
Pengaturan Akun
@else
Buat Profile
@endif

</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form

@if(isset($profile))

action="/profile/{{$profile->id}}"

@else

action="/profile"

@endif

method="POST"
enctype="multipart/form-data">

@csrf

@if(isset($profile))
@method('PUT')
@endif

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control @error('nama') is-invalid @enderror"
value="{{ old('nama', $profile->nama ?? '') }}" required>

@error('nama')
    <span class="invalid-feedback">{{ $message }}</span>
@enderror

</div>

<div class="mb-3">

<label>Profesi</label>

<input
type="text"
name="profesi"
class="form-control @error('profesi') is-invalid @enderror"
value="{{ old('profesi', $profile->profesi ?? '') }}" required>

@error('profesi')
    <span class="invalid-feedback">{{ $message }}</span>
@enderror

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control @error('email') is-invalid @enderror"
value="{{ old('email', $profile->email ?? '') }}">

@error('email')
    <span class="invalid-feedback">{{ $message }}</span>
@enderror

</div>

<div class="mb-3">

<label>Github</label>

<input
type="text"
name="github"
class="form-control @error('github') is-invalid @enderror"
value="{{ old('github', $profile->github ?? '') }}">

@error('github')
    <span class="invalid-feedback">{{ $message }}</span>
@enderror

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control @error('deskripsi') is-invalid @enderror"
rows="5" required>{{ old('deskripsi', $profile->deskripsi ?? '') }}</textarea>

@error('deskripsi')
    <span class="invalid-feedback">{{ $message }}</span>
@enderror

</div>

<div class="mb-3">

<label>Foto</label>

@if(isset($profile) && $profile->foto)
    <div class="mb-2">
        @php
            $foto = $profile->foto;
            if (! str_contains($foto, '/')) {
                $foto = 'uploads/profile/'.$foto;
            }
        @endphp
        <img src="{{ asset($foto) }}" width="150" alt="Current photo">
    </div>
@endif

<input
type="file"
name="foto"
class="form-control @error('foto') is-invalid @enderror"
accept="image/*">

@error('foto')
    <span class="invalid-feedback">{{ $message }}</span>
@enderror

</div>

<button
class="btn btn-success">

Simpan

</button>

</form>

</div>

@endsection
