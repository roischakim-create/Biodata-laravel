@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="d-flex justify-content-between">

        <h2>Profile</h2>

        @if(! $profiles->count())
            <a href="/profile/create"
               class="btn btn-primary">

                Tambah

            </a>
        @endif

    </div>

    <table class="table table-bordered mt-4">

        <tr>
            <th>Foto</th>
            <th>Nama</th>
            <th>Profesi</th>
            <th>Aksi</th>
        </tr>

        @foreach($profiles as $profile)

        <tr>

            <td width="120">

                @if($profile->foto)

                @php
                    $foto = $profile->foto;
                    if (! str_contains($foto, '/')) {
                        $foto = 'uploads/profile/'.$foto;
                    }
                @endphp

                <img
                    src="{{ asset($foto) }}"
                    width="100">

                @endif

            </td>

            <td>
                {{ $profile->nama }}
            </td>

            <td>
                {{ $profile->profesi }}
            </td>

            <td>

                <a href="/profile/{{$profile->id}}/edit"
                   class="btn btn-warning">

                    Edit

                </a>

                <form
                    action="/profile/{{$profile->id}}"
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