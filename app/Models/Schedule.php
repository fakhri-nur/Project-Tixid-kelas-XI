<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];
    // memanggil relasi cinema
    // karna cinema one (cinema) to many (schedules)
    public function cinema() {
        // untuk table yg menggunakan fk pake ini
        return $this->belongsTo(Cinema::class);
    }

    public function movie() {
        return $this->belongsTo(Movie::class);
    }

// cast : nenastikan tipe data. agar json jadi array
    protected function casts(): array {
        return [
            'hours' => 'array'
        ];
    }

}
