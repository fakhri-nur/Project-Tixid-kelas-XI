@extends('templates.app')

@section('content')
<div class="container my-5">
    <form action="" method="get">
        @csrf
        <div class="row">
            <div class="col-10">
                <input type="text" name="search_movie" placeholder="Cari judul film"
                class="form-control">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </form>
        </div>
        <hr>

        <div class="d-flex justify-content-between container">
            <div class="d-flex align-items-center fw-boldgap-2">
                <i class="fa-solid fa-clapperboard"></i>
                <h5>Sedang Tayang</h5>
            </div>
        </div>
        <div class="d-flex gap-2 container mt-2">
            <button type="button" class="btn btn-outline-primary rounded-pill" data-mdb-ripple-init
                data-mdb-ripple-color="dark">Semua Film</button>
            <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
                data-mdb-ripple-color="dark">XXI</button>
            <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
                data-mdb-ripple-color="dark">Cinepolis</button>
            <button type="button" class="btn btn-outline-secondary rounded-pill" data-mdb-ripple-init
                data-mdb-ripple-color="dark">Imax</button>
        </div>

        <div class="mt-3 container">
            <div class="row g-1 justify-content-center">
                @foreach ($movies as $movie)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex justify-content-center">
                        <div class="card shadow-sm" style="width: 15rem;">
                            <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top"
                                alt="{{ $movie->title }}" style="height: 300px; object-fit: cover" />
                            <div class="card-body text-center p-2" style="padding: 0 !important;">
                                <p class="card-text text-center bg-primary py-2">
                                    <a href="{{ route('schedules.detail', $movie['id']) }}" class="text-warning">
                                        <b>Beli Tiket</b>
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <footer class="bg-body-tertiary text-center text-lg-start mt-4">
            <!-- Copyright -->
            <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
                © 2025 TIXID:
                <a class="text-body" href="https://mdbootstrap.com/">TIXID.com</a>
            </div>
        </footer>
    </div>
@endsection
