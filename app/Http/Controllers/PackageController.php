<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class PackageController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Nama paket jasa wajib diisi!',
        'name.unique' => 'Nama paket jasa sudah terdaftar!',
        'price.required' => 'Harga wajib diisi!',
        'price.integer' => 'Harga wajib berupa angka!',
        'price.min' => 'Harga tidak boleh negatif!',
    ];

    public function index(): View
    {
        return view('app.pages.package', ['packages' => Package::latest()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:packages,name'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ], self::MESSAGES);

        Package::create($data);
        Alert::success('Berhasil', 'Paket jasa baru berhasil ditambahkan');

        return back();
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('packages', 'name')->ignore($package->id)],
            'price' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ], self::MESSAGES);

        $package->update($data);
        Alert::success('Berhasil', 'Paket jasa berhasil diubah');

        return back();
    }

    public function destroy(Package $package): RedirectResponse
    {
        if ($package->transactions()->exists()) {
            Alert::error('Gagal', 'Paket jasa masih dipakai di transaksi');

            return back();
        }

        $package->delete();
        Alert::success('Berhasil', 'Paket jasa berhasil dihapus');

        return back();
    }
}
