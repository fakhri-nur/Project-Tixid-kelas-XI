@extends('templates.app')
@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success my-3">
                {{ Session::get('success') }}
            </div>

        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Bioskop Terhapus</h3>
        <table class="table table-bordered">
            <tr>
                <th>No.</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            @foreach ($cinemaTrash as $key => $cinema)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $cinema->name }}</td>
                    <td>{{ $cinema->location }}</td>
                    <td class="d-flex">
                        <form action="{{ route('admin.cinemas.restore', $cinema->id)}}" method="POST">
                            @csrf
                            @method('patch')
                            <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.cinemas.delete_permanent', $cinema->id)}}" method="POST">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger ms-2">Hapus permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

@endsection
