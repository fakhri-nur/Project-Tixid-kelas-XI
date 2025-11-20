@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-end gap-2 mb-3">
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-success">Data Sampah</a>
            <a href="{{ route('admin.movies.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Film</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="moviesTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Poster</th>
                        <th>Judul Film</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($movies as $key => $item)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td class="text-center">
                                <img src="{{ asset('storage/' . $item->poster) }}" width="80">
                            </td>
                            <td>{{ $item->title }}</td>
                            <td class="text-center">
                                @if ($item->actived == 1)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Non-aktif</span>
                                @endif
                            </td>
                            <td class="d-flex justify-content-center mt-2 gap-2">
                                <button class="btn btn-secondary me-2"
                                    onclick="showModal({{ json_encode($item) }})">Detail</button>
                                <a href="{{ route('admin.movies.edit', $item->id) }}" class="btn btn-primary">Edit</a>
                                <form action="{{ route('admin.movies.delete', $item->id) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                                @if ($item->actived == 1)
                                    <button class="btn btn-warning toggle-active"
                                        data-id="{{ $item->id }}">Non-aktif</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.toggle-active');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const movieId = this.getAttribute('data-id');
                    fetch(`/admin/movies/toggle-active/${movieId}`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json'
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Remove the button after toggling
                                this.remove();
                                // Update the status badge
                                const statusCell = this.closest('tr').querySelector(
                                    'td:nth-child(4)');
                                statusCell.innerHTML =
                                    '<span class="badge bg-secondary">Non-aktif</span>';
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                });
            });
        });

        function showModal(item) {
            // console.log(item);
            let image = '{{ asset('storage/') }}' + "/" + item.poster;
            let content = `
                <div class=" d-block mx-auto my-2 text-center">
                    <img src="${image}" width="128">
                </div>
                <ol>
                <li>Judul: ${item.title}</li>
                <li>Durasi: ${item.duration}</li>
                <li>Genre: ${item.genre}</li>
                <li>Sutradara: ${item.director}</li>
                <li>Usia Minimal: <span class="badge badge-danger">${item.age_rating}+</span> </li>
                <li>Sinopsis : ${item.description}</li>
                </ol>
            `;
            document.querySelector('#modalDetailBody').innerHTML = content;
            new bootstrap.Modal(document.querySelector('#modalDetail')).show();
        }
        $(function() {
            $('#moviesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.movies.dataTables') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'poster_img',
                        name: 'poster_img',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'actived_badge',
                        name: 'actived_badge',
                        orderable: false,
                        searchable: false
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
