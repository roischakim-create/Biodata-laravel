@extends('layouts.app')

@section('content')

<div class="container py-5">

<div class="d-flex justify-content-between">

<h2>Projects</h2>

<a href="/projects/create"
class="btn btn-primary">

Tambah Project

</a>

</div>

<table class="table table-bordered mt-4">

<tr>

<th>Gambar</th>
<th>Judul</th>
<th>Teknologi</th>
<th>Aksi</th>

</tr>

@foreach($projects as $project)

<tr>

<td width="150">

@if($project->gambar)

@php
    $gambar = $project->gambar;
    if (! str_contains($gambar, '/')) {
        $gambar = 'uploads/projects/'.$gambar;
    }
@endphp

<img
src="{{ asset($gambar) }}"
width="120">

@endif

</td>

<td>

{{ $project->judul }}

</td>

<td>

{{ $project->teknologi }}

</td>

<td>

<a
href="/projects/{{$project->id}}/edit"
class="btn btn-warning">

Edit

</a>

<form
action="/projects/{{$project->id}}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
class="btn btn-danger">

Hapus

</button>

</form>

</td>

</tr>

@endforeach

</table>

</div>

@endsection