<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class EmployeeController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Nama karyawan wajib diisi!',
        'email.required' => 'Email wajib diisi!',
        'email.email' => 'Format email salah!',
        'email.unique' => 'Email sudah terdaftar!',
        'password.required' => 'Password wajib diisi!',
        'password.confirmed' => 'Password dan konfirmasi password harus sama!',
    ];

    public function index(): View
    {
        $employees = User::where('role', User::ROLE_EMPLOYEE)->latest()->get();

        return view('app.pages.employee', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], self::MESSAGES);

        $employee = new User($data);
        $employee->role = User::ROLE_EMPLOYEE;
        $employee->save();

        Alert::success('Berhasil', 'Karyawan baru berhasil ditambahkan');

        return back();
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        abort_unless($employee->isEmployee(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ], self::MESSAGES);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $employee->update($data);
        Alert::success('Berhasil', 'Data karyawan berhasil diubah');

        return back();
    }

    public function destroy(User $employee): RedirectResponse
    {
        abort_unless($employee->isEmployee(), 404);

        if ($employee->transaction()->exists()) {
            Alert::error('Gagal', 'Karyawan masih memiliki transaksi');

            return back();
        }

        $employee->delete();
        Alert::success('Berhasil', 'Data karyawan berhasil dihapus');

        return back();
    }
}
