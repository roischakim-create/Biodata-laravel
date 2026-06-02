@extends('layouts.app')

@section('content')

<div class="container py-5">

<h2>

@if(isset($skill))
Edit Skill
@else
Tambah Skill
@endif

</h2>

<form

@if(isset($skill))

action="/skills/{{$skill->id}}"

@else

action="/skills"

@endif

method="POST">

@csrf

@if(isset($skill))
@method('PUT')
@endif

<div class="mb-3">

<label>Nama Skill</label>

<input
type="text"
name="nama_skill"
class="form-control"
value="{{ $skill->nama_skill ?? '' }}">

</div>

<button
class="btn btn-success">

Simpan

</button>

</form>

</div>

@endsection