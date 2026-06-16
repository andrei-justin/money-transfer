<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferController extends Controller
{
    public function index()
    {
        $accounts = Account::all();
        $transactions = Transaction::latest()->get();
        
        return view('transfer', compact('accounts', 'transactions'));
    }

    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'from_account_id' => 'required|exists:accounts,id',
            'to_account_id' => 'required|exists:accounts,id|different:from_account_id',
            'amount' => 'required|numeric|min:0.01'

        ]);

        $amount = (int) round($validated['amount'] * 100);

        DB::transaction(function () use ($validated, $amount) {
            $from = Account::where('id', $validated['from_account_id'])->lockForUpdate()->first();
            $to = Account::where('id', $validated['to_account_id'])->lockForUpdate()->first();

            if($from->balance < $amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Insufficient nalance'
                ]);
            }

            $from->balance -= $amount;
            $from->save();

            $to->balance += $amount;
            $to->save();

            Transaction::create([
                'from_account_id' => $from->id,
                'to_account_id' => $to->id,
                'amount' => $amount
            ]);
        });

        return back()->with('success', 'Transfer complete');
    }
}
