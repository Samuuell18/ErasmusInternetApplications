<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankAccount;
use Illuminate\Support\Facades\Auth;

class BankAccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $bankAccounts = BankAccount::with('user')->paginate(15);
        } else {
            $bankAccounts = BankAccount::where('user_id', $user->id)->paginate(15);
        }

        return view('bank-accounts.index', ['bankAccounts' => $bankAccounts]);
    }

    public function adminIndex()
    {
        $bankAccounts = BankAccount::with('user')->paginate(15);
        return view('admin.bank-accounts', ['bankAccounts' => $bankAccounts]);
    }

    public function create()
    {
        return view('bank-accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();

        BankAccount::create($validated);

        return redirect()->route('bank-account.index')->with('success', 'Bank account created successfully');
    }

    public function show(BankAccount $bankAccount)
    {
        $this->authorize($bankAccount);
        return view('bank-accounts.show', ['bankAccount' => $bankAccount]);
    }

    public function edit(BankAccount $bankAccount)
    {
        $this->authorize($bankAccount);
        return view('bank-accounts.edit', ['bankAccount' => $bankAccount]);
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $this->authorize($bankAccount);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $bankAccount->update($validated);

        return redirect()->route('bank-account.show', $bankAccount->id)->with('success', 'Bank account updated successfully');
    }

    public function destroy(BankAccount $bankAccount)
    {
        $this->authorize($bankAccount);
        $bankAccount->delete();
        return redirect()->route('bank-account.index')->with('success', 'Bank account deleted successfully');
    }

    private function authorize(BankAccount $bankAccount)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $bankAccount->user_id !== $user->id) {
            abort(403);
        }
    }
}
