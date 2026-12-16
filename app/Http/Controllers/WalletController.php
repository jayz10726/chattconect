<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function show(Request $request)
    {
        return view('wallet', [
            'earningsKobo' => (int) $request->user()->earnings_kobo,
            'transactions' => Transaction::where('user_id', $request->user()->id)
                ->latest('id')
                ->limit(50)
                ->get(),
        ]);
    }
}
