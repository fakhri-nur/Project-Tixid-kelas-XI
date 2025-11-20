<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Cinemaexport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
            return view('admin.cinemas.index', compact('cinemas'));
    }
    // compact->argumen pada fungsi akan sama dengan nama variabel yang dikirim ke view


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama bioskop wajib diisi',
            'name.min' => 'Nama bioskop minimal 3 karakter',
            'location.required' => 'Lokasi bioskop wajib diisi',
            'location.min' => 'Lokasi bioskop minimal 10 karakter',
        ]);
        //simpan ke database
        $createCinema = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        // pindah halaman
        if($createCinema) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Data bioskop gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cinema = Cinema::find($id);
            return view('admin.cinemas.edit', compact('cinema'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama bioskop wajib diisi',
            'name.min' => 'Nama bioskop minimal 3 karakter',
            'location.required' => 'Lokasi bioskop wajib diisi',
            'location.min' => 'Lokasi bioskop minimal 10 karakter',
        ]);
        //simpan ke database
        $cinema = Cinema::findOrFail($id);
        $updateCinema = $cinema->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        // pindah halaman
        if($updateCinema) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil diubah');
        } else {
            return redirect()->back()->with('error', 'Data bioskop gagal diubah');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('cinema_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.cinemas.index')
            ->with('error', 'Data bioskop gagal dihapus karena memiliki jadwal tayang aktif');
        }
        $deleteData = Cinema::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Data bioskop gagal dihapus');
        }
    }

    public function export() {
        // file yg diunduh
        $fileName = 'data-bioskop.xlsx';
        // proses unduh
        return Excel::download(new Cinemaexport, $fileName);

    }

    public function trash()
    {
        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinemas.trash', compact('cinemaTrash'));
    }

    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->findOrFail($id);
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Bioskop berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->findOrFail($id);
        $cinema->forceDelete();
        return redirect()->back()->with('success', 'Bioskop berhasil dihapus permanen');
    }

    public function datatables() {
        $cinemas = Cinema::query();

        return DataTables::of($cinemas)
        ->addIndexColumn()
        ->addColumn('action', function($cinema) {
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) . '" class="btn btn-info">Edit</a>';
            $btnDelete = '<form action="' . route('admin.cinemas.delete', $cinema->id) . '" method="POST" style="display:inline-block">
                ' . csrf_field() . ' ' . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>';

            return '<div class="d-flex justify-content-center align-item-center gap-2">
            '. $btnEdit . $btnDelete . '</div>';
        })
    ->rawColumns(['action'])
    ->make(true);
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinemaId)
    {
        $schedules = Schedule::where('cinema_id', $cinemaId)->with('movie')->whereHas('movie', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact('schedules'));
    }
}
