<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserAdminController extends Controller
{
    private function isSuperAdmin($admin)
    {
        return $admin->id == 1;
    }

    public function index(Request $request)
    {
        $query = Admin::query();

        if (!empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $admin = $query->orderBy('name')->paginate(10);

        return view('user_admin.index', compact('admin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:admin,email',
            'password' => 'required|digits:6'
        ]);

        Admin::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->back()
            ->with('success', 'User Admin berhasil ditambahkan');
    }

    public function edit(Request $request)
    {
        $admin = Admin::findOrFail($request->id);

        if ($this->isSuperAdmin($admin)) {
            return redirect()->back()
                ->with('error', 'Super Admin permanen tidak dapat diedit.');
        }

        return view('user_admin.edit', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Admin::find($request->id);

        if (!$admin) {
            return redirect()->back()
                ->with('warning', 'User Admin tidak ditemukan');
        }

        if ($this->isSuperAdmin($admin)) {
            return redirect()->back()
                ->with('error', 'Super Admin permanen tidak dapat diedit.');
        }

        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:admin,email,' . $admin->id,
            'password' => 'nullable|digits:6'
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->back()
            ->with('success', 'User Admin berhasil diperbarui');
    }

    public function delete($id)
    {
        $admin = Admin::find($id);

        if (!$admin) {
            return redirect()->back()
                ->with('warning', 'User Admin tidak ditemukan');
        }

        if ($this->isSuperAdmin($admin)) {
            return redirect()->back()
                ->with('error', 'Super Admin permanen tidak dapat dihapus.');
        }

        $admin->delete();

        return redirect()->back()
            ->with('success', 'User Admin berhasil dihapus');
    }

    public function resetpassword($id)
    {
        $admin = Admin::find($id);

        if (!$admin) {
            return redirect()->back()
                ->with('warning', 'Administrator tidak ditemukan');
        }

        if ($this->isSuperAdmin($admin)) {
            return redirect()->back()
                ->with('error', 'Password Super Admin permanen tidak dapat direset.');
        }

        $passwordBaru = '123456';

        $admin->update([
            'password' => Hash::make($passwordBaru)
        ]);

        return redirect()->back()->with(
            'success',
            'Password administrator '.$admin->name.
            ' berhasil direset menjadi '.$passwordBaru
        );
    }
}