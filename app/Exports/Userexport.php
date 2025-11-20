<?php

namespace App\Exports;

use App\Models\user;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use carbon\carbon;

class Userexport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::orderByRaw("FIELD(role, 'admin', 'staff')")->get();
    }
    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'Role',
            'Tanggal Bergabung'
        ];
    }

    public function map($user): array
    {
        return [
            ++$this->key,
            $user->name, // Nama user
            $user->email, // Email user
            $user->role, // Role user (admin/staff)
            Carbon::parse($user->created_at)->format('d-m-y'), // Tanggal bergabung
        ];
    }


}
