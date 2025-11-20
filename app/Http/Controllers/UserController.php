<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderByRaw("FIELD(role, 'Admin', 'Staff')")->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);


        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'staff'
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
    }

    public function signUp(request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required|min:8'
        ], [
            'first_name.required' => 'Nama depan wajib diisi',
            'first_name.min' => 'Nama depan wajib diisi minimal 3 huruf',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'Nama belakang wajib diisi minimal 3 huruf',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email wajib diisi dengan data yang valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password wajib diisi minimal 8 huruf'
        ]);

        $createUser = User::create([
            'name' => $request->first_name . " " . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createUser) {
            return redirect()->route('login')->with('success', 'Registration succesfull!');
        }else {
            return redirect()->back()->withErrors('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required|email:dns',
            'password' => 'required|min:8'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email wajib diisi dengan data yang valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password wajib diisi minimal 8 huruf'
        ]);
        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Login successful!');
            } else {
                return redirect()->route('home')->with('success', 'Login successful!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal login! Pastikan email dan password sesuai.');
        }
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Logout successful!, see you again!');
    }

    public function export() {
        $users = User::orderByRaw("FIELD(role, 'admin', 'staff')")->get();
        $fileName = 'data-users.xlsx';
        return Excel::download(new UserExport, $fileName);
    }

    public function trash()
    {
        $userTrash = User::onlyTrashed()->get();
        return view('admin.users.trash', compact('userTrash'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();
        return redirect()->back()->with('success', 'User berhasil dihapus permanen');
    }

    public function datatables() {
        $users = User::query();

        return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('role_badge', function($user) {
            $badgeClass = $user->role === 'admin' ? 'badge-success' : ($user->role === 'staff' ? 'badge-primary' : 'badge-secondary');
            $roleText = ucfirst($user->role);
            return '<span class="badge ' . $badgeClass . '">' . $roleText . '</span>';
        })
        ->addColumn('action', function($user) {
            $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal(' . json_encode($user) . ')\'>Detail</button>';
            $btnEdit = '<a href="' . route('admin.users.edit', $user->id) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' . route('admin.users.delete', $user->id) . '" method="POST" style="display:inline-block">
                ' . csrf_field() . ' ' . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>';

            return '<div class="d-flex justify-content-center align-items-center gap-2">
                ' . $btnDetail . $btnEdit . $btnDelete . '
            </div>';
        })
        ->rawColumns(['role_badge', 'action'])
        ->make(true);
    }
}
