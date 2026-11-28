<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Package;
use App\Models\Transaction;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(): View
    {
        return view('app.pages.journal', [
            'transactions' => Transaction::with(['package', 'item', 'user'])->latest()->get(),
            'items' => Item::all(),
            'packages' => Package::all(),
        ]);
    }
}
