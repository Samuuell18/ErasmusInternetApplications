<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Subscription;
use App\Models\BankAccount;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $transactions = Transaction::with(['user', 'subscription', 'bankAccount'])->paginate(15);
        } else {
            $transactions = Transaction::where('user_id', $user->id)
                ->with(['subscription', 'bankAccount'])
                ->paginate(15);
        }

        return view('transactions.index', ['transactions' => $transactions]);
    }

    public function adminIndex()
    {
        $transactions = Transaction::with(['user', 'subscription', 'bankAccount'])->paginate(15);
        return view('admin.transactions', ['transactions' => $transactions]);
    }

    public function create()
    {
        $user = Auth::user();
        $subscriptions = Subscription::where('user_id', $user->id)->get();
        $bankAccounts = BankAccount::where('user_id', $user->id)->get();

        return view('transactions.create', [
            'subscriptions' => $subscriptions,
            'bankAccounts' => $bankAccounts
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subscription_id' => 'nullable|exists:subscriptions,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'description' => 'required|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();

        Transaction::create($validated);

        return redirect()->route('transaction.index')->with('success', 'Transaction created successfully');
    }

    public function show(Transaction $transaction)
    {
        $this->authorize($transaction);
        return view('transactions.show', ['transaction' => $transaction]);
    }

    public function edit(Transaction $transaction)
    {
        $this->authorize($transaction);

        $user = Auth::user();
        $subscriptions = Subscription::where('user_id', $user->id)->get();
        $bankAccounts = BankAccount::where('user_id', $user->id)->get();

        return view('transactions.edit', [
            'transaction' => $transaction,
            'subscriptions' => $subscriptions,
            'bankAccounts' => $bankAccounts
        ]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->authorize($transaction);

        $validated = $request->validate([
            'subscription_id' => 'nullable|exists:subscriptions,id',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'description' => 'required|string|max:255',
        ]);

        $transaction->update($validated);

        return redirect()->route('transaction.show', $transaction->id)->with('success', 'Transaction updated successfully');
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorize($transaction);
        $transaction->delete();
        return redirect()->route('transaction.index')->with('success', 'Transaction deleted successfully');
    }

    private function authorize(Transaction $transaction)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $transaction->user_id !== $user->id) {
            abort(403);
        }
    }
}
