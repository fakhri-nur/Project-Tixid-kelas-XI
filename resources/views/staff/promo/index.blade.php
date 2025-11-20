@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('staff.promo.trash')}}" class="btn btn-success">Data Sampah</a>
            <a href="{{route('staff.promo.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.promo.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="promosTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Promo</th>
                        <th>Diskon</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>

@push('script')
    <script>
        $(function() {
            $('#promosTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('staff.promo.dataTables') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'promo_code',
                        name: 'promo_code',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'tipe_diskon',
                        name: 'tipe_diskon',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'type',
                        name: 'type',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ], dom: '<"d-flex justify-content-between align-items-center mb-3"lf>rtip'
            });
        });
    </script>
@endpush
@endsection
