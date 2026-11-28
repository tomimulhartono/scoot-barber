<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class ItemController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Nama barang wajib diisi!',
        'name.unique' => 'Nama barang sudah terdaftar!',
        'stock.required' => 'Stok barang wajib diisi!',
        'stock.integer' => 'Stok barang wajib berupa angka!',
        'stock.min' => 'Stok barang tidak boleh negatif!',
    ];

    public function index(): View
    {
        return view('app.pages.item', ['items' => Item::latest()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:items,name'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], self::MESSAGES);

        Item::create($data);
        Alert::success('Berhasil', 'Barang baru berhasil ditambahkan');

        return back();
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('items', 'name')->ignore($item->id)],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], self::MESSAGES);

        $item->update($data);
        Alert::success('Berhasil', 'Barang berhasil diubah');

        return back();
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->transactions()->exists()) {
            Alert::error('Gagal', 'Barang masih dipakai di transaksi');

            return back();
        }

        $item->delete();
        Alert::success('Berhasil', 'Barang berhasil dihapus');

        return back();
    }
}
