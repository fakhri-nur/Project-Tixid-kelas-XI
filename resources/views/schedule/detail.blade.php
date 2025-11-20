@extends('templates.app')

@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto">
            <div class="d-flex">
                <div style="width: 150px; height: 200px">5
                    <img src="{{ asset('storage/' . $movie['poster']) }}" alt="POster" class="w-100 rounded">
                </div>
                <div class="ms-5 mt-5">
                    <h5 class="fw-bold">{{ $movie['title'] }}</h5>
                    <table class="table tableborderless table-sm">
                        <tr>
                            <td>
                                <b class="text-secondary">Genre</b>
                            </td>
                            <td class="ps-3">{{ $movie['genre'] }}</td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-secondary">Durasi</b>
                            </td>
                            <td class="ps-3">{{ $movie['duration'] }}</td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-secondary">Sutradara</b>
                            </td>
                            <td class="ps-3">{{ $movie['director'] }}</td>
                        </tr>
                        <tr>
                            <td>
                                <b class="text-secondary">Rating Usia</b>
                            </td>
                            <td class="ps-3"><span class="badge bg-danger">{{ $movie['age_rating'] }}+</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center flex-column align-items-center">
            @php
                if (request()->get('price')) {
                    $activeTab = true;

                    if (request()->get('price') == 'ASC') {
                        $typePrice = 'DESC';
                    } else {
                        $typePrice = 'ASC';
                    }
                } else {
                    $activeTab = false;
                    $typePrice = 'ASC';
                }
            @endphp
            <ul class="nav nav-underline">
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == false ? 'active' : '' }}" aria-current="page"
                        data-bs-toggle="tab" data-bs-target="#sinopsis-tab-pane">Sinopsis</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab ? 'active' : '' }}" data-bs-toggle="tab"
                        data-bs-target="#jadwal-tab-pane">Jadwal</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade {{ !$activeTab ? 'show active' : '' }}" id="sinopsis-tab-pane" role="tabpanel"
                    aria-labelledby="home-tab" tabindex="0">
                    <div class="mt-3 w-75 d-block mx-auto" style="text-align: justify">{{ $movie['description'] }}</div>
                </div>

                <div class="tab-pane fade {{ $activeTab ? 'show active' : '' }}" id="jadwal-tab-pane" role="tabpanel"
                    aria-labelledby="profile-tab" tabindex="0">
                    <div class="dropdown">
                        <button class="btn btn-secondary w-100 dropdown-toggle" type="button" id="dropdownMenuButton"
                            data-mdb-dropdown-init data-mdb-ripple-init aria-expanded="false">
                            Sortir berdasarkan
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item" href="?price={{ $typePrice }}">Harga</a></li>
                            <li><a class="dropdown-item" href="#">Alphabet</a></li>
                        </ul>
                    </div>
                    <div class="w-100 d-flex flex-column">
                        @foreach ($movie['schedules'] as $schedule)
                            <div class="d-flex justify-content-between">
                                <div><i class="fa-solid fa-building"></i> <b>{{ $schedule['cinema']['name'] }}</b></div>
                                <div>Rp.{{ number_format($schedule['price'], 0, ',', '.') }}</div>
                            </div>
                            <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                            <br>
                            <div class="d-flex flex-wrap">
                                @foreach ($schedule['hours'] as $index => $hours)
                                    <button class="btn btn-outline-secondary me-2"
                                        onclick="selectHour('{{ $schedule->id }}', '{{ $index }}', this)">
                                        {{ $hours }}
                                    </button>
                                @endforeach
                            </div>
                            <br>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="w-100 fixed-bottom bg-light text-center py-2" id="wrapBtn">
        <a href="javascript:void(0)" id="btnTiket">Beli Tiket</a>
    </div>
@endsection
@push('script')
    <script>
        let btnBefore = null;

        function selectHour(scheduleId, hourId, element) {
            if (btnBefore) {
                btnBefore.style.background = '';
                btnBefore.style.color = '';
                btnBefore.style.borderColor = '';
            }
            element.style.background = '#112646';
            element.style.color = 'white';
            element.style.borderColor = '112646';
            btnBefore = element;

            let wrapBtn = document.querySelector('#wrapBtn');
            let btnTiket = document.querySelector('#btnTiket');
            // warna biru di beli tiket
            wrapBtn.style.background = '#112646';
            // hapus class bg-light
            wrapBtn.classList.remove('bg-light');
            // tambahkan class text-white
            btnTiket.style.color = 'white';

            // mengarah ke route
            let url = "{{ route('schedules.seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}";
            url = url.replace(':scheduleId', scheduleId).replace(':hourId', hourId);

            // replace -> mengganti :scheduleId dan :hourId dengan nilai yang sesuai
            // simpan url di href
            btnTiket.href = url;
        }
    </script>
@endpush
