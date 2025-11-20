@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show alert-top-right" role="alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (Session::get('failed'))
            <div class="alert alert-danger">
                {{ Session::get('failed') }}
            </div>
    @endif
    <div class="container">
        <div class="d-flex justify-content-end mb-3 mt-4 gap-2">
            <a href="{{route('admin.users.trash')}}" class="btn btn-secondary">Data sampah</a>
            <a href="{{route('admin.users.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5>Data Petugas</h5>
        <table class="table my-3 table-bordered" id="usersTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th class="text-center">Nama Petugas</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($users as $key => $user)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="text-center ">
                        @if($user->role == 'admin')
                            <span class="badge bg-success">Admin</span>
                        @elseif($user->role == 'staff')
                            <span class="badge bg-primary">Staff</span>
                        @elseif($user->role == 'user')
                            <span class="badge bg-secondary text-dark">User</span>
                        @else
                            {{ $user->role }}
                        @endif
                    </td>
                    <td class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.users.edit', $user->id)}}" class="btn btn-info">Edit</a>
                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.users.dataTables') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'email',
                        name: 'email',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'role_badge',
                        name: 'role',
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
