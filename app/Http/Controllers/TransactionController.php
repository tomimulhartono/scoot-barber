<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Package;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RealRashid\SweetAlert\Facades\Alert;

class TransactionController extends Controller
{
    public function index(): View
    {
        return view('app.pages.daily-transactions', [
            'transactions' => Transaction::with(['package', 'item'])->whereDate('created_at', today())->latest()->get(),
            'packages' => Package::all(),
            'items' => Item::all(),
        ]);
    }

    public function storeIncome(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'packageIncome' => ['required', 'array', 'min:1', 'max:50'],
            'packageIncome.*' => ['required', 'integer', 'exists:packages,id'],
            'quantityIncome' => ['required', 'array', 'size:'.count((array) $request->input('packageIncome'))],
            'quantityIncome.*' => ['required', 'integer', 'min:1', 'max:1000'],
        ], [
            'packageIncome.*.exists' => 'Paket jasa tidak terdaftar!',
            'quantityIncome.*.min' => 'Jumlah minimal 1!',
        ]);

        $code = DB::transaction(function () use ($data, $request) {
            $code = $this->nextTransactionCode();
            $prices = Package::whereIn('id', $data['packageIncome'])->pluck('price', 'id');

            foreach ($data['packageIncome'] as $i => $packageId) {
                $quantity = (int) $data['quantityIncome'][$i];

                Transaction::create([
                    'user_id' => $request->user()->id,
                    'transaction_code' => $code,
                    'type' => Transaction::TYPE_INCOME,
                    'package_id' => $packageId,
                    'quantity' => $quantity,
                    // Total dihitung dari harga di database, bukan dari input client.
                    'total' => $prices[$packageId] * $quantity,
                ]);
            }

            return $code;
        });

        Alert::success('Berhasil', "Transaksi {$code} berhasil ditambahkan");

        return back();
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'itemExpense' => ['required', 'array', 'min:1', 'max:50'],
            'itemExpense.*' => ['required', 'integer', 'exists:items,id'],
            'quantityExpense' => ['required', 'array', 'size:'.count((array) $request->input('itemExpense'))],
            'quantityExpense.*' => ['required', 'integer', 'min:1', 'max:10000'],
            'subtotalExpense' => ['required', 'array', 'size:'.count((array) $request->input('itemExpense'))],
            'subtotalExpense.*' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ], [
            'itemExpense.*.exists' => 'Barang tidak terdaftar!',
            'quantityExpense.*.min' => 'Jumlah minimal 1!',
        ]);

        $code = DB::transaction(function () use ($data, $request) {
            $code = $this->nextTransactionCode();

            foreach ($data['itemExpense'] as $i => $itemId) {
                $quantity = (int) $data['quantityExpense'][$i];

                Transaction::create([
                    'user_id' => $request->user()->id,
                    'transaction_code' => $code,
                    'type' => Transaction::TYPE_EXPENSE,
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                    'total' => (int) $data['subtotalExpense'][$i],
                ]);

                Item::whereKey($itemId)->increment('stock', $quantity);
            }

            return $code;
        });

        Alert::success('Berhasil', "Transaksi {$code} berhasil ditambahkan");

        return back();
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeTransaction($request, $transaction);

        if ($transaction->type === Transaction::TYPE_INCOME) {
            $data = $request->validate([
                'package_id' => ['required', 'integer', 'exists:packages,id'],
                'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            ]);

            $transaction->update([
                'package_id' => $data['package_id'],
                'quantity' => $data['quantity'],
                'total' => Package::findOrFail($data['package_id'])->price * $data['quantity'],
            ]);

            Alert::success('Berhasil', 'Data pemasukan berhasil diubah');

            return back();
        }

        $data = $request->validate([
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'total' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ]);

        DB::transaction(function () use ($transaction, $data) {
            // Kembalikan stok lama, lalu tambahkan stok baru (barang bisa berganti).
            Item::whereKey($transaction->item_id)->decrement('stock', $transaction->quantity);
            Item::whereKey($data['item_id'])->increment('stock', $data['quantity']);

            $transaction->update($data);
        });

        Alert::success('Berhasil', 'Data pengeluaran berhasil diubah');

        return back();
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeTransaction($request, $transaction);

        DB::transaction(function () use ($transaction) {
            if ($transaction->type === Transaction::TYPE_EXPENSE) {
                Item::whereKey($transaction->item_id)->decrement('stock', $transaction->quantity);
            }

            $transaction->delete();
        });

        Alert::success('Berhasil', 'Data transaksi berhasil dihapus');

        return back();
    }

    public function getPackagePrice(Package $package): JsonResponse
    {
        return response()->json($package->formatted_price);
    }

    /**
     * Admin boleh mengubah semua transaksi; karyawan hanya transaksinya sendiri hari ini.
     */
    private function authorizeTransaction(Request $request, Transaction $transaction): void
    {
        $user = $request->user();

        abort_unless(
            $user->isAdmin() || ($transaction->user_id === $user->id && $transaction->created_at->isToday()),
            403
        );
    }

    private function nextTransactionCode(): string
    {
        $latest = Transaction::lockForUpdate()->latest('id')->value('transaction_code');
        $number = $latest ? (int) substr($latest, strpos($latest, '-') + 1) : 0;

        return 'TRX-'.str_pad((string) ($number + 1), 5, '0', STR_PAD_LEFT);
    }
}
