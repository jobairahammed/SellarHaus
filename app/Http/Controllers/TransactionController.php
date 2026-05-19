<?php

namespace App\Http\Controllers;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class TransactionController extends Controller
{
    public function create()
{
    $user = Auth::user();

    $transactions = Transaction::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

    return view('transactions.index', compact('transactions'));
}

    public function store(Request $request)
{
    try {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'wallet_name'     => 'required|string|max:255',
            'transaction_id'  => 'required|unique:transactions',
            'amount'          => 'required|numeric|min:0.01',
            'type'            => 'required|in:deposit,withdrawal',
            'wallet_number'   => 'nullable|string',
        ]);

        if ($request->type === 'deposit') {
            $wname = $request->wallet_name;
            $wadd = $request->myWallet;
            $tid = $request->transaction_id;
            $am = $request->amount;
        }

        if ($request->type === 'withdrawal') {
            $wname = $request->wallet_name;
            $wadd = $user->withdraw_address;
            $tid = $request->transaction_id;
            $am = $request->amount;
        }
       
        $entered = trim((string) $request->withdrawal_password);
$stored  = trim((string) $user->withdrawal_password);

// Break into arrays of char codes
$enteredCodes = implode(',', array_map('ord', str_split($entered)));
$storedCodes  = implode(',', array_map('ord', str_split($stored)));

if (($request->type === 'withdrawal' && $entered === $stored) || $request->type === 'deposit') {
            Transaction::create([
            'user_id'         => $user->id,
            'wallet_name'     => $wname,
            'wallet_number'   => $wadd,
            'transaction_id'  => $tid,
            'amount'          => $am,
            'type'            => $request->type,
            'status'          => 'pending',
            'date'            => now(),
        ]);

        return redirect()->route('user.profile')->with('status', '✅ Transaction submitted and is pending.');
} else {
    return redirect()->route('transactions.index')
        ->with('error', '❌ Wrong Withdrawal Password');
}

    } catch (\Exception $e) {
        // Optionally log error: Log::error($e);
        return redirect()->route('transactions.index')->with('error', '⚠️ Transaction not submitted! Please try again.');
    }
}





public function adminIndex(Request $request)
{
    $transactions = Transaction::query()
        ->with('user')
        ->when($request->input('user'), function ($q) use ($request) {
            $q->whereHas('user', function ($u) use ($request) {
                $u->where('name', 'like', '%' . $request->user . '%');
            });
        })
        ->when($request->filled('user_id'), function ($q) use ($request) {
            $q->where('user_id', $request->user_id);
        })
        ->when($request->filled('type'), function ($q) use ($request) {
            $q->where('type', $request->type);
        })
        ->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        })
        ->latest()
        ->paginate(15);

    return view('admin.transactions.index', compact('transactions'));
}

public function index()
{
    $user = Auth::user();

    $transactions = \App\Models\Transaction::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

    return view('transactions', compact('transactions'));
}

public function approve(Transaction $transaction)
{
    $transaction->update(['status' => 'accepted']);
    return back()->with('status', 'Transaction Approved.');
}

public function reject(Transaction $transaction)
{
    $transaction->update(['status' => 'rejected']);
    return back()->with('status', 'Transaction Rejected.');
}

public function remarks(Request $request, Transaction $transaction)
{
    $transaction->remarks = $request->remarks;
    $transaction->save();
    return back();
}
}
