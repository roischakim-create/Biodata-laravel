@extends('layouts.app')

@section('content')

<div class="container py-5">

<h2>

@if(isset($project))
Edit Project
@else
Tambah Project
@endif

</h2>

<form

@if(isset($project))

action="/projects/{{$project->id}}"

@else

action="/projects"

@endif

method="POST"
enctype="multipart/form-data">

@csrf

@if(isset($project))
@method('PUT')
@endif

<div class="mb-3">

<label>Judul</label>

<input
type="text"
name="judul"
class="form-control"
value="{{ $project->judul ?? '' }}">

</div>

<div class="mb-3">

<label>Teknologi</label>

<input
type="text"
name="teknologi"
class="form-control"
value="{{ $project->teknologi ?? '' }}">

</div>

<div class="mb-3">

<label>Github</label>

<input
type="text"
name="github"
class="form-control"
value="{{ $project->github ?? '' }}">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="5">{{ $project->deskripsi ?? '' }}</textarea>

</div>

<div class="mb-3">

<label>Gambar</label>

<input
type="file"
name="gambar"
class="form-control">

</div>

<button
class="btn btn-success">

Simpan

</button>

</form>

</div>

@endsection