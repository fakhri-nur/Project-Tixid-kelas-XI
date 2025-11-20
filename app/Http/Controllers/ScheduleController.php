<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        $schedules = Schedule::with('cinema', 'movie')->get();

        return view('staff.schedule.index', compact('schedules', 'cinemas', 'movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            // 'array' karena multiple input, jadi harus divalidasi itemnya => 'hours.*'
            'hours.*' => 'required',
        ], [
            'cinema_id.required' => 'Bioskop wajib diisi',
            'movie_id.required' => 'Film wajib diisi',
            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'hours.required' => 'Jam Tayang wajib diisi',
        ]);

        // mengecek apakah cinema_id dan movie_id sudah ada di table schedules
        $schedule = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->first();
        // jika ada, ambil data hoursnya
        if ($schedule) {
            // ambil data hours yang sudah ada
            $hours = $schedule->hours;
        } else {
            // jika tidak ada, buat array kosong
            $hours = [];
        }

        // merge data hours yang sudah ada dengan data hours yang baru
        $mergeHours = array_merge($hours, $request->hours);
        // $newHours : menghapus data yang duplikat
        $newHours = array_unique($mergeHours);

        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
        ], [
            'price' => $request->price,
            'hours' => $newHours,
        ]);

        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Jadwal berhasil ditambahkan');
        } else {
            return redirect()->route('staff.schedules.index')->with('error', 'Jadwal gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $schedule = Schedule::where('id', $id)->with('cinema', 'movie')->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i',
        ], [
            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'hours.*.required' => 'Jam Tayang wajib diisi',
            'hours.*.date_format' => 'Format Jam Tayang tidak valid',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours,
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Jadwal berhasil diupdate');
        } else {
            return redirect()->back()->with('error', 'Jadwal gagal diupdate, noob banget');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Jadwal berhasil dihapus');
    }

    public function trash()
    {
        $scheduleTrash = Schedule::with('cinema', 'movie')->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $Schedule = Schedule::onlyTrashed()->findOrFail($id);
        $Schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Jadwal berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $Schedule = Schedule::onlyTrashed()->findOrFail($id);
        $Schedule->forceDelete();
        return redirect()->back()->with('success', 'Jadwal berhasil dihapus permanen');
    }

    public function datatables()
    {
        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return DataTables::of($schedules)
            ->addIndexColumn()
            ->addColumn('cinema_name', function($schedule) {
                return $schedule->cinema ? $schedule->cinema->name : 'Bioskop Tidak ada';
            })
            ->addColumn('movie_title', function($schedule) {
                return $schedule->movie ? $schedule->movie->title : 'Film Tidak ada';
            })
            ->addColumn('formatted_price', function ($s) {
                return 'Rp ' . number_format($s->price, 0, ',', '.');
            })
            ->addColumn('hours', function($schedule) {
                $listHours = collect($schedule->hours)
                    ->map(fn($hour) => "<li>$hour</li>")
                    ->implode('');
                return "<ul class='m-0 p-0' style='list-style-type: none;'>$listHours</ul>";
            })
            ->addColumn('action', function ($s) {
                $edit = '<a href="' . route('staff.schedules.edit', $s->id) . '" class="btn btn-primary">Edit</a>';
                $delete = '<form action="' . route('staff.schedules.delete', $s->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button></form>';
                return "<div class='d-flex gap-2'>$edit $delete</div>";
            })
            ->rawColumns(['hours', 'action'])
            ->make(true);
    }
}
