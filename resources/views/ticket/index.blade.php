@extends('templates.app')

@section('content')
<div class="container card my-5 p-4">
    <div class="card-body">

        {{-- Tabs --}}
        <ul class="nav nav-tabs" id="myTab">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#aktif">Tiket Aktif</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#nonaktif">Tiket Non-Aktif</button>
            </li>
        </ul>

        <div class="tab-content mt-4">

            {{-- ==================== TIKET AKTIF ==================== --}}
            <div class="tab-pane fade show active" id="aktif">
                <h5 class="my-4">Data tiket Aktif, {{ Auth::user()->name }}</h5>

                <div class="d-flex flex-wrap">
                    @foreach ($ticketsActive as $ticket)
                        <div class="me-4 mb-4 p-3" style="border: 1px solid #ddd; border-radius: 4px; width: 330px;">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <b>{{ $ticket['schedule']['cinema']['name'] }}</b>
                                </div>
                                <div>
                                    <h6 class="m-0">STUDIO</h6>
                                    <p class="ticket-title mb-1">{{ $ticket['schedule']['movie']['title'] }}</p>
                                </div>
                            </div>

                            <hr>

                            <div class="ticket-detail">
                                <p class="mb-1"><small>Tanggal:</small>
                                    {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, Y') }}
                                </p>

                                <p class="mb-1"><small>Waktu:</small>
                                    {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:i') }}
                                </p>

                                <p class="mb-1"><small>Kursi:</small>
                                    {{ implode(',', $ticket['rows_of_seats']) }}
                                </p>

                                @php $price = $ticket['total_price'] + (4000 * $ticket['quantity']); @endphp

                                <p class="mb-2"><small>Harga Bayar:</small>
                                    Rp. {{ number_format($price, 0, ',', '.') }}
                                </p>
                            </div>

                            <a href="{{ route('tickets.export_pdf', $ticket['id']) }}" class="btn btn-secondary w-100 mt-2">
                                Unduh (.Pdf)
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ==================== TIKET NON-AKTIF ==================== --}}
            <div class="tab-pane fade" id="nonaktif">
                <h5 class="my-4">Data tiket Non-Aktif, {{ Auth::user()->name }}</h5>

                <div class="d-flex flex-wrap">
                    @foreach ($ticketsNonActive as $ticket)
                        <div class="me-4 mb-4 p-3"
                             style="border: 1px solid #ddd; border-radius: 4px; width: 330px; background: #f7f7f7;">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <b>{{ $ticket['schedule']['cinema']['name'] }}</b>
                                </div>
                            </div>

                            <hr>

                            <div>
                                <h6 class="m-0">STUDIO</h6>
                                <p class="ticket-title mb-1">{{ $ticket['schedule']['movie']['title'] }}</p>
                            </div>

                            <div class="ticket-detail mt-2">
                                <p class="mb-1"><small>Tanggal:</small>
                                    <span class="text-danger">
                                        {{ \Carbon\Carbon::parse($ticket['ticketPayment']['booked_date'])->format('d F, Y') }}
                                    </span>
                                </p>

                                <p class="mb-1"><small>Waktu:</small>
                                    {{ \Carbon\Carbon::parse($ticket['hours'])->format('H:i') }}
                                </p>

                                <p class="mb-1"><small>Kursi:</small>
                                    {{ implode(',', $ticket['rows_of_seats']) }}
                                </p>

                                @php $price = $ticket['total_price'] + (4000 * $ticket['quantity']); @endphp

                                <p class="mb-1"><small>Harga Bayar:</small>
                                    Rp. {{ number_format($price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
