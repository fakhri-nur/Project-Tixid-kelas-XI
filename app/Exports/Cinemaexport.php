<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class CinemaExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cinema::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Bioskop',
            'Lokasi',
        ];
    }

    public function map($cinema): array
    {
        return [
            ++$this->key,
            $cinema->name,
            $cinema->location, // pastikan sesuai dengan field di DB
        ];
    }

    public function datatables() {
        $movies = Movie::query();

        return DataTables::of($movies)
        ->addIndexColumn()
        ->addColumn('poster_img', function ($movie) {
            $url = asset('storage/' . $movie->poster);
            return '<img src="' . $url . '" width="70"/>';
        })
        ->addColumn('actived_badge', function($movie) {
            if ($movie->actived) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-danger">Nonaktif</span>';
            }
        })
        ->addColumn('action', function($movie) {
            $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal(' . json_encode($movie) .')\'>Detail</button>';
            $btnEdit = '<a href="' . route('admin.movies.edit', $movie->id) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' . route('admin.movies.delete', $movie->id) . '" method="POST" style="display:inline-block">
                ' . csrf_field() . ' ' . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>';

            $btnNonAktif = '';
            if ($movie->actived) {
                $btnNonAktif = '<form action="' . route('admin.movies.deactivate', $movie->id) . '" method="POST" style="display:inline-block;">
                    ' . csrf_field() . method_field('PATCH') . '
                    <button type="submit" class="btn btn-warning">Nonaktifkan</button>
                </form>';
                return '<div class="d-flex justify-content-center align-item-center gap-2">
                '. $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
                }
        })
    ->rawColumns(['poster_img', 'actived_badge','action'])
    ->make(true);
    }
}
