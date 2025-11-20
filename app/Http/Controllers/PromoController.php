<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\support\Str;
use illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Promoexport;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string|max:255|unique:promos',
            'discount' => 'required|numeric|min:0',
            'type' => 'required|string|in:percent,rupiah',
            'actived' => 'nullable|boolean'
        ], [
            'promo_code.required' => 'Kode promo wajib diisi',
            'promo_code.unique' => 'Kode promo sudah ada',
            'discount.required' => 'Diskon wajib diisi',
            'discount.numeric' => 'Diskon harus berupa angka',
            'discount.min' => 'Diskon minimal 0',
            'type.required' => 'Tipe diskon wajib diisi',
            'type.in' => 'Tipe diskon harus percent atau rupiah'
        ]);

        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived' => $request->actived ?? 1
        ]);

        if ($createData) {
            return redirect()->route('staff.promo.index')->with('success', 'Data promo berhasil ditambahkan');
        } else {
            return redirect()->route('staff.promo.create')->with('error', 'Data promo gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('staff.promo.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $promo = Promo::findOrFail($id);

    $request->validate([
        'promo_code' => 'required|string|max:255|unique:promos,promo_code,' . $promo->id,
        'discount' => 'required|numeric|min:0',
        'type' => 'required|string|in:percent,rupiah',
        'actived' => 'nullable|boolean'
    ]);

    $updateData = $promo->update([
        'promo_code' => $request->promo_code,
        'discount' => $request->discount,
        'type' => $request->type,
        'actived' => $request->actived ?? 1
    ]);

    if ($updateData) {
        return redirect()->route('staff.promo.index')->with('success', 'Data promo berhasil diubah');
    } else {
        return redirect()->route('staff.promo.edit', $promo->id)->with('error', 'Data promo gagal diubah');
    }
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $deleteData = $promo->delete();

        if ($deleteData) {
            return redirect()->route('staff.promo.index')->with('success', 'Data promo berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Data promo gagal dihapus');
        }
    }

    /**
     * Toggle the active status of the promo.
     */
    public function toggleActive(Request $request, $id)
    {
        try {
            $promo = Promo::findOrFail($id);

            // Since button is only shown for active promos, always set to inactive (0)
            $promo->update(['actived' => 0]);

            return response()->json(['success' => true, 'actived' => $promo->actived]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export()
    {
        $fileName = 'data-promo.xlsx';
        return Excel::download(new Promoexport, $fileName);
    }

    public function trash()
    {
        $promoTrash = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promoTrash'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->findOrFail($id);
        $promo->restore();
        return redirect()->route('staff.promo.index')->with('success', 'Promo berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->findOrFail($id);
        $promo->forceDelete();
        return redirect()->back()->with('success', 'Promo berhasil dihapus permanen');
    }
    public function datatables()
    {
        $promos = Promo::query();

        return DataTables::of($promos)
            ->addIndexColumn()
            ->addColumn('tipe_diskon', function ($p) {
                if ($p->type === 'percent') {
                    return $p->discount . '%';
                } else {
                    return 'Rp ' . number_format($p->discount, 0, ',', '.');
                }
            })
            ->addColumn('status', function ($p) {
                return $p->actived ? 'Active' : 'Inactive';
            })
            ->addColumn('action', function ($p) {
                $edit = '<a href="' . route('staff.promo.edit', $p->id) . '" class="btn btn-primary">Edit</a>';
                $delete = '<form action="' . route('staff.promo.delete', $p->id) . '" method="POST" style="display:inline-block">'
                    . csrf_field() . method_field('DELETE') .
                    '<button type="submit" class="btn btn-danger ms-2">Hapus</button></form>';
                $toggleButton = '';
                if ($p->actived) {
                    $toggleButton = '<button class="btn btn-warning ms-2 toggle-active-btn" data-id="' . $p->id . '">Deactivate</button>';
                }
                return "<div class='d-flex gap-2'>$edit $delete $toggleButton</div>";
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
