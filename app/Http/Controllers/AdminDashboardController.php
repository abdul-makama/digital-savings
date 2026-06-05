<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers           = User::where('is_admin', false)->count();
        $totalCapital         = User::where('is_admin', false)->sum('balance');
        $pendingDeposits      = Transaction::where('type', 'deposit')->where('status', 'pending')->count();
        $pendingWithdrawals   = Transaction::where('type', 'withdrawal')->where('status', 'pending')->count();
        $pendingDepositAmount = Transaction::where('type', 'deposit')->where('status', 'pending')->sum('amount');
        $pendingWithdrawAmount= Transaction::where('type', 'withdrawal')->where('status', 'pending')->sum('amount');

        $depositedToday = Transaction::where('type', 'deposit')
            ->where('status', 'success')
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');

        $withdrawnToday = Transaction::where('type', 'withdrawal')
            ->where('status', 'success')
            ->whereDate('created_at', Carbon::today())
            ->sum('amount');

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCapital',
            'pendingDeposits',
            'pendingWithdrawals',
            'pendingDepositAmount',
            'pendingWithdrawAmount',
            'depositedToday',
            'withdrawnToday'
        ));
    }

    public function users(Request $request): View
    {
        $search = $request->input('search');

        $users = User::where('is_admin', false)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('phone_number', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', compact('users', 'search'));
    }

    public function userProfile(User $user): View
    {
        $transactions = $user->transactions()->latest()->paginate(10);
        return view('admin.user-profile', compact('user', 'transactions'));
    }

    public function adjustBalance(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:1'],
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        $amount = (float) $validated['amount'];
        $action = $validated['action'];

        if ($action === 'debit' && $amount > $user->balance) {
            return back()->withErrors(['amount' => 'Debit amount exceeds user balance of ₦' . number_format($user->balance, 2)]);
        }

        $type = $action === 'credit' ? 'deposit' : 'withdrawal';

        if ($action === 'credit') {
            $user->increment('balance', $amount);
        } else {
            $user->decrement('balance', $amount);
        }

        Transaction::create([
            'user_id' => $user->id,
            'type'    => $type,
            'amount'  => $amount,
            'status'  => 'success',
            'note'    => 'Admin manual ' . $action . ($validated['note'] ? ': ' . $validated['note'] : ''),
        ]);

        return back()->with('success', "Balance {$action}ed successfully by ₦" . number_format($amount, 2));
    }

    public function transactions(): View
    {
        $pendingDeposits    = Transaction::with('user')
            ->where('type', 'deposit')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $pendingWithdrawals = Transaction::with('user')
            ->where('type', 'withdrawal')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.transactions', compact('pendingDeposits', 'pendingWithdrawals'));
    }

    public function approveTransaction(Transaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending' || $transaction->type !== 'deposit') {
            return back()->withErrors(['error' => 'Invalid transaction state.']);
        }

        $transaction->user->increment('balance', $transaction->amount);
        $transaction->update(['status' => 'success']);

        return back()->with('success', "Deposit of ₦" . number_format($transaction->amount, 2) . " approved for {$transaction->user->name}.");
    }

    public function declineTransaction(Transaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending') {
            return back()->withErrors(['error' => 'Transaction is no longer pending.']);
        }

        $transaction->update(['status' => 'failed']);

        return back()->with('success', "Transaction declined for {$transaction->user->name}.");
    }

    public function markWithdrawalPaid(Transaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'pending' || $transaction->type !== 'withdrawal') {
            return back()->withErrors(['error' => 'Invalid transaction state.']);
        }

        if ($transaction->amount > $transaction->user->balance) {
            return back()->withErrors(['error' => "User {$transaction->user->name} has insufficient balance."]);
        }

        $transaction->user->decrement('balance', $transaction->amount);
        $transaction->update(['status' => 'success']);

        return back()->with('success', "Withdrawal of ₦" . number_format($transaction->amount, 2) . " marked as paid for {$transaction->user->name}.");
    }

    public function manualFunding(Request $request): View
    {
        $search = $request->input('search');
        $user = null;

        if ($search) {
            $user = User::where('is_admin', false)
                ->where(function ($q) use ($search) {
                    $q->where('email', $search)
                      ->orWhere('phone_number', $search);
                })->first();
        }

        return view('admin.funding', compact('user', 'search'));
    }

    public function processManualFunding(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id'           => ['required', 'exists:users,id'],
            'action'            => ['required', 'in:credit,debit'],
            'amount'            => ['required', 'numeric', 'min:1'],
            'note'              => ['nullable', 'string', 'max:255'],
            'savings_amount'    => ['nullable', 'numeric', 'min:0'],
            'savings_frequency' => ['nullable', 'in:daily,weekly,bi-weekly,monthly,6-months,yearly'],
        ]);

        $user = User::findOrFail($validated['user_id']);
        $amount = (float) $validated['amount'];
        $action = $validated['action'];

        if ($action === 'debit' && $amount > $user->balance) {
            return back()->withErrors(['amount' => 'Debit amount exceeds user balance.']);
        }

        $type = $action === 'credit' ? 'deposit' : 'withdrawal';

        if ($action === 'credit') {
            $user->increment('balance', $amount);
        } else {
            $user->decrement('balance', $amount);
        }

        // Update savings plan if provided
        $savingsUpdate = array_filter([
            'savings_amount'    => $validated['savings_amount'] ?? null,
            'savings_frequency' => $validated['savings_frequency'] ?? null,
        ], fn($v) => $v !== null);

        if (!empty($savingsUpdate)) {
            $user->update($savingsUpdate);
        }

        Transaction::create([
            'user_id' => $user->id,
            'type'    => $type,
            'amount'  => $amount,
            'status'  => 'success',
            'note'    => 'Admin manual ' . $action . ($validated['note'] ? ': ' . $validated['note'] : ''),
        ]);

        return back()->with('success', "Balance {$action}ed successfully by ₦" . number_format($amount, 2));
    }

    public function createUser(): View
    {
        return view('admin.create-user');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'phone_number'      => ['required', 'string', 'max:20', 'unique:users,phone_number'],
            'email'             => ['required', 'email', 'max:255', 'unique:users,email'],
            'address'           => ['required', 'string', 'max:500'],
            'next_of_kin'       => ['required', 'string', 'max:255'],
            'password'          => ['required', 'string', 'min:8', 'confirmed'],
            'savings_amount'    => ['nullable', 'numeric', 'min:0'],
            'savings_frequency' => ['nullable', 'in:daily,weekly,bi-weekly,monthly,6-months,yearly'],
            'initial_deposit'   => ['nullable', 'numeric', 'min:0'],
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'phone_number'      => $validated['phone_number'],
            'email'             => $validated['email'],
            'address'           => $validated['address'],
            'next_of_kin'       => $validated['next_of_kin'],
            'password'          => Hash::make($validated['password']),
            'savings_amount'    => $validated['savings_amount'] ?? null,
            'savings_frequency' => $validated['savings_frequency'] ?? null,
            'status'            => 'active',
        ]);

        // Credit initial deposit if provided
        if (!empty($validated['initial_deposit']) && (float)$validated['initial_deposit'] > 0) {
            $deposit = (float) $validated['initial_deposit'];
            $user->increment('balance', $deposit);
            Transaction::create([
                'user_id' => $user->id,
                'type'    => 'deposit',
                'amount'  => $deposit,
                'status'  => 'success',
                'note'    => 'Initial deposit by admin at account creation',
            ]);
        }

        return redirect()->route('admin.users.show', $user)
            ->with('success', "Account for {$user->name} created successfully.");
    }

    public function transactionHistory(Request $request): View
    {
        $query = Transaction::with('user')->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(20)->withQueryString();

        return view('admin.history', compact('transactions'));
    }

    public function exportTransactionHistory(Request $request): StreamedResponse
    {
        $query = Transaction::with('user')->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        $transactions = $query->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=transaction_history_" . date('Y-m-d_H-i-s') . ".csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($transactions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'User Name', 'User Email', 'Type', 'Amount', 'Status', 'Note', 'Date']);

            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->id,
                    $transaction->user->name ?? 'N/A',
                    $transaction->user->email ?? 'N/A',
                    ucfirst($transaction->type),
                    $transaction->amount,
                    ucfirst($transaction->status),
                    $transaction->note,
                    $transaction->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
