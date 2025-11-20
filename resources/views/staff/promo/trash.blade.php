@extends('templates.app')
@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success my-3">
                {{ Session::get('success') }}
            </div>

        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promo.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Promo Terhapus</h3>
        <table class="table table-bordered">
            <tr>
                <th>No.</th>
                <th>Kode Promo</th>
                <th>Diskon</th>
                <th>Tipe</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promoTrash as $key => $promo)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $promo->promo_code }}</td>
                    <td>{{ $promo->discount }}</td>
                    <td>{{ $promo->type }}</td>
                    <td class="d-flex">
                        <form action="{{ route('staff.promo.restore', $promo->id)}}" method="POST">
                            @csrf
                            @method('patch')
                            <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('staff.promo.delete_permanent', $promo->id)}}" method="POST">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger ms-2">Hapus permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

@endsection
