@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between">

        <h2>Skills</h2>

        <a href="/skills/create"
           class="btn btn-primary">

            Tambah Skill

        </a>

    </div>

    <table class="table table-bordered mt-4">

        <tr>
            <th>No</th>
            <th>Skill</th>
            <th>Aksi</th>
        </tr>

        @foreach($skills as $skill)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
                {{ $skill->nama_skill }}
            </td>

            <td>

                <a href="/skills/{{$skill->id}}/edit"
                   class="btn btn-warning">

                    Edit

                </a>

                <form
                    action="/skills/{{$skill->id}}"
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