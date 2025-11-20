<?php

namespace App\Exports;

use App\Models\movie;
use Maatwebsite\Excel\Concerns\FromCollection;
// class untuk membuat th pada table excel
use Maatwebsite\Excel\Concerns\WithHeadings;
// buat td
use Maatwebsite\Excel\Concerns\WithMapping;
// memanipulasi waktu
use carbon\carbon;

class Movieexport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return movie::all();
    }
    public function headings(): array
    {
        return [
            'No',
            'Judul',
            'Genre',
            'Durasi',
            'sutradara',
            'Usia Minimal',
            'Poster',
            'Sinopsis',
            'Status'
        ];
    }
    public function map($movie): array{
        return [
            ++$this->key,
            $movie->title,
            Carbon::parse($movie->duration)->format('H') . "Jam" . Carbon::parse
            ($movie->duration)->format('i') . "Menit",
            $movie->genre,
            $movie->director,
            $movie->age_rating . "+",
            asset('storage') . '/' . $movie->poster,
            $movie->description,
            $movie->actived == 1 ? 'Aktif' : 'Non-aktif'
        ];
    }
}
