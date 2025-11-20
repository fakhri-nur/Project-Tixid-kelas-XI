@extends('templates.app')

@section('content')

<div class="w-75 mx-auto my-5">
    <form action="{{ route('staff.promo.update', $promo->id) }}" method="post">
        @csrf
        @method('PUT')
        <div class="row mb-3">
            <div class="col-6">
                <label for="promo_code" class="form-label">Kode Promo</label>
                <input type="text" name="promo_code" class="form-control @error('promo_code') is-invalid @enderror" value="{{ $promo->promo_code }}">
                @error('promo_code')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>
            <div class="col-6">
                <label for="discount" class="form-label">Diskon</label>
                <input type="number" name="discount" step="0.01" class="form-control @error('discount') is-invalid @enderror" value="{{ $promo->discount }}">
                @error('discount')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>
            <div class="col-6">
                <label for="type" class="form-label">Tipe Diskon</label>
                <select name="type" class="form-control @error('type') is-invalid @enderror">
                    <option value="percent" {{ $promo->type == 'percent' ? 'selected' : '' }}>Persentase</option>
                    <option value="rupiah" {{ $promo->type == 'rupiah' ? 'selected' : '' }}>Rupiah</option>
                </select>
                @error('type')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>
            <div class="col-6">
                <label for="actived" class="form-label">Status Aktif</label>
                <div class="form-check">
                    <input type="checkbox" name="actived" value="1" class="form-check-input" {{ $promo->actived ? 'checked' : '' }}>
                    <label class="form-check-label">Aktif</label>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
