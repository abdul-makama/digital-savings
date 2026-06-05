<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(): View
    {
        $user         = Auth::user();
        $recentTxns   = $user->transactions()->latest()->limit(5)->get();
        $totalSavings = $user->totalSuccessfulDeposits();

        return view('user.dashboard', compact('user', 'recentTxns', 'totalSavings'));
    }

    public function depositPage(): View
    {
        return view('user.deposit');
    }

    public function submitDeposit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount'  => ['required', 'numeric', 'min:100'],
            'receipt' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:4096'],
        ]);

        $path = $request->file('receipt')->store('receipts', 'public');

        Transaction::create([
            'user_id'      => Auth::id(),
            'type'         => 'deposit',
            'amount'       => $validated['amount'],
            'status'       => 'pending',
            'receipt_path' => $path,
        ]);

        return redirect()->route('user.transactions')
            ->with('success', 'Deposit request submitted! The admin will verify your receipt and credit your account.');
    }

    public function withdrawPage(): View
    {
        $user = Auth::user();
        return view('user.withdraw', compact('user'));
    }

    public function submitWithdraw(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'amount'       => ['required', 'numeric', 'min:500'],
            'bank_name'    => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:20'],
            'account_name' => ['required', 'string', 'max:255'],
        ]);

        if ($validated['amount'] > $user->balance) {
            return back()
                ->withInput()
                ->withErrors(['amount' => 'Insufficient balance. Your current balance is ₦' . number_format($user->balance, 2)]);
        }

        $bankDetails = json_encode([
            'bank_name'      => $validated['bank_name'],
            'account_number' => $validated['account_number'],
            'account_name'   => $validated['account_name'],
        ]);

        Transaction::create([
            'user_id'     => Auth::id(),
            'type'        => 'withdrawal',
            'amount'      => $validated['amount'],
            'status'      => 'pending',
            'bank_details'=> $bankDetails,
        ]);

        return redirect()->route('user.transactions')
            ->with('success', 'Withdrawal request submitted! The admin will process your payment manually.');
    }

    public function transactions(): View
    {
        $user         = Auth::user();
        $transactions = $user->transactions()->latest()->paginate(15);

        return view('user.transactions', compact('user', 'transactions'));
    }

    public function updateSavingsSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'savings_amount'    => ['required', 'numeric', 'min:1'],
            'savings_frequency' => ['required', 'in:daily,weekly,bi-weekly,monthly,6-months,yearly'],
        ]);

        Auth::user()->update($validated);

        return back()->with('success', 'Your savings plan has been updated successfully!');
    }
}
