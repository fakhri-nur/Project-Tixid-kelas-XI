<?php

namespace App\Exports;

use App\Models\promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use carbon\carbon;

class Promoexport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return promo::all();
    }
    public function headings(): array
{
    return [
        'No',
        'Kode Promo',
        'Total Potongan',
        'Status',
    ];
}

public function map($promo): array
{
    if ($promo->type === 'percent') {
        $discountValue = $promo->discount . '%';
    } else {
        $discountValue = 'Rp. ' . number_format($promo->discount, 0, ',', '.');
    }

    return [
        ++$this->key,
        $promo->promo_code,
        $discountValue,
        $promo->actived == 1 ? 'Aktif' : 'Non-aktif'
    ];
}



}

