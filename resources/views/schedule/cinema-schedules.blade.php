@extends('templates.app')

@section('content')
@if (count($schedules) >= 1)
    <div class="container my-5">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="mb-3">
                    <i class="fa-solid fa-location-dot me-2 text-primary"></i>
                    {{ $schedules[0]['cinema']['location'] }}
                </h5>
                <hr>

                @foreach ($schedules as $schedule)
                    <div class="my-4">
                        <div class="d-flex flex-wrap">
                            <div style="width: 150px; height: 220px; overflow: hidden;">
                                <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}" alt="Poster" class="img-fluid rounded shadow-sm">
                            </div>
                            <div class="ms-4 mt-3 flex-grow-1">
                                <h5 class="fw-bold">{{ $schedule['movie']['title'] }}</h5>
                                <table class="table table-borderless table-sm mt-2">
                                    <tr>
                                        <td><b class="text-secondary">Genre</b></td>
                                        <td class="ps-3">{{ $schedule['movie']['genre'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Durasi</b></td>
                                        <td class="ps-3">{{ $schedule['movie']['duration'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Sutradara</b></td>
                                        <td class="ps-3">{{ $schedule['movie']['director'] }}</td>
                                    </tr>
                                    <tr>
                                        <td><b class="text-secondary">Rating Usia</b></td>
                                        <td class="ps-3">
                                            <span class="badge bg-danger">{{ $schedule['movie']['age_rating'] }}+</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                            <div class="fw-bold text-dark fs-5">Rp {{ number_format($schedule['price'], 0, ',', '.') }}</div>
                            <div class="d-flex flex-wrap">
                                @foreach ($schedule['hours'] as $index => $hours)
                                    <button class="btn btn-outline-primary me-2 mt-2"
                                        onclick="selectHour('{{ $schedule->id }}', '{{ $index }}', this)">
                                        {{ $hours }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <hr>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="w-100 fixed-bottom bg-light text-center py-3 shadow" id="wrapBtn">
    <a href="javascript:void(0)" id="btnTiket" class="fw-bold text-decoration-none">Beli Tiket</a>
</div>
@endsection

@push('script')
<script>
    let btnBefore = null;

    function selectHour(scheduleId, hourId, element) {
        if (btnBefore) {
            btnBefore.classList.remove('btn-primary', 'text-white');
            btnBefore.classList.add('btn-outline-primary');
        }

        element.classList.remove('btn-outline-primary');
        element.classList.add('btn-primary', 'text-white');
        btnBefore = element;

        let wrapBtn = document.querySelector('#wrapBtn');
        let btnTiket = document.querySelector('#btnTiket');

        wrapBtn.classList.remove('bg-light');
        wrapBtn.classList.add('bg-primary');
        btnTiket.classList.add('text-white');

        let url = "{{ route('schedules.seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}";
        url = url.replace(':scheduleId', scheduleId).replace(':hourId', hourId);
        btnTiket.href = url;
    }
</script>
@endpush
