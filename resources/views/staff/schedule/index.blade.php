@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end gap-2 mb-3 mt-4">
            <a href="{{ route('staff.schedules.trash') }}" class="btn btn-success">Data Sampah</a>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Data</button>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success my-3">
                {{ Session::get('success') }}
            </div>
        @endif
        <h3 class="my-3">Data Jadwal Tayang</h3>
        <table class="table table-bordered" id="schedulesTable">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Bioskop</th>
                    <th>Film</th>
                    <th>Harga</th>
                    <th>Jam Tayang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedules as $key => $schedule)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        {{-- ambil detail data relasi dari with --}}
                        <td>{{ $schedule['cinema']['name'] ?? '' }}</td>
                        <td>{{ $schedule['movie']['title'] ?? '' }}</td>
                        <td>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</td>
                        <td>
                            <ul>
                                @foreach ($schedule['hours'] as $hours)
                                    <li>{{ $hours }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="d-flex">
                            <a href="{{ route('staff.schedules.edit', $schedule['id']) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('staff.schedules.delete', $schedule['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger ms-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="modalAddlLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Jadwal</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('staff.schedules.store') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="cinema_id" class="col-form-label">Bioskop</label>
                                <select name="cinema_id" id="cinema_id"
                                    class="form-select @error('cinema_id') is-invalid
                                @enderror">
                                    <option disabled hidden selected>Pilih Bioskop</option>
                                    {{-- loop option sesuai data $cinemas --}}
                                    @foreach ($cinemas as $cinema)
                                        <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('cinema_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="movie_id" class="col-form-label">Film</label>
                                <select name="movie_id" id="movie_id"
                                    class="form-select @error('movie_id') is-invalid
                                @enderror">
                                    <option disabled hidden selected>Pilih Film</option>
                                    {{-- loop option sesuai data $movies --}}
                                    @foreach ($movies as $movie)
                                        <option value="{{ $movie['id'] }}">{{ $movie['title'] }}</option>
                                    @endforeach
                                </select>
                                @error('movie_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Harga</label>
                                <input type="number" name="price" id="price"
                                    class="form-control @error('price') is-invalid
                                @enderror">
                                @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="hours" class="form-label">Jam Tayang</label>

                                @if ($errors->has('hours.*'))
                                    <br>
                                    <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                                @endif
                                <input type="time" name="hours[]" id="hours"
                                    class="form-control @if ($errors->has('hours.*')) is-invalid @endif">
                                {{-- tempat konten tambahan untuk js --}}
                                <div id="additionalHours"></div>
                                <span class="text-primary mt-2" style="cursor: pointer" onclick="addInput()">+ Tambah
                                    Jam</span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function addInput() {
            let content = `<input type="time" name="hours[]" class="form-control mt-2">`;
            let wrap = document.querySelector('#additionalHours');
            wrap.innerHTML += content;
        }
    </script>
    @if ($errors->any())
        <script>
            let modalAdd = document.querySelector('#modalAdd');
            new bootstrap.Modal(modalAdd).show();
        </script>
    @endif

@endpush
@push('script')
    <script>
        $(function() {
            $('#schedulesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('staff.schedules.dataTables') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'cinema_name',
                        name: 'cinema_name',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'movie_title',
                        name: 'movie_title',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'formatted_price',
                        name: 'formatted_price',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'hours',
                        name: 'hours',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                dom: '<"d-flex justify-content-between align-items-center mb-3"lf>rtip'
            });

        });
    </script>
@endpush
