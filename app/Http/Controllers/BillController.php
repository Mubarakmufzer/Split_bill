<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Friend;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BillController extends Controller
{
    /**
     * Display a listing of all bills.
     */
    public function index(): View
    {
        $bills = Bill::withCount('friends')->latest()->get();
        return view('bills.index', compact('bills'));
    }

    /**
     * Show the form for creating a new bill.
     */
    public function create(): View
    {
        return view('bills.create');
    }

    /**
     * Store a newly created bill and its initial friends.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'bill_name' => 'required|string|max:255',
            'friends' => 'required|string',
        ]);

        $bill = Bill::create(['name' => $request->bill_name]);

        $friendNames = array_map('trim', explode(',', $request->friends));

        foreach ($friendNames as $name) {
            if (!empty($name)) {
                $bill->friends()->create(['name' => $name]);
            }
        }

        return redirect()->route('bills.show', $bill->id)->with('success', 'Bill created successfully!');
    }

    /**
     * Display the specified bill, including all friends, expenses, and the final split calculation.
     */
    public function show(Bill $bill): View
    {
        $bill->load('friends', 'expenses.paidBy', 'expenses.sharedBy');

        $balances = [];
        $totalPaid = [];
        $totalOwed = [];
        $totalBillAmount = 0;

        foreach ($bill->friends as $friend) {
            $balances[$friend->id] = 0;
            $totalPaid[$friend->id] = 0;
            $totalOwed[$friend->id] = 0;
        }

        foreach ($bill->expenses as $expense) {
            $numberOfSharers = $expense->sharedBy->count();
            if ($numberOfSharers > 0) {
                $shareAmount = $expense->amount / $numberOfSharers;
                $totalBillAmount += $expense->amount;

                $paidByFriendId = $expense->paidBy->id;
                $totalPaid[$paidByFriendId] += $expense->amount;
                $balances[$paidByFriendId] += $expense->amount;

                foreach ($expense->sharedBy as $sharer) {
                    $balances[$sharer->id] -= $shareAmount;
                    $totalOwed[$sharer->id] += $shareAmount;
                }
            }
        }

        $balanceSheet = [];
        $debtors = collect($balances)->filter(fn($balance) => $balance < 0)->sort()->keys()->toArray();
        $creditors = collect($balances)->filter(fn($balance) => $balance > 0)->sortDesc()->keys()->toArray();

        foreach ($debtors as $debtorId) {
            foreach ($creditors as $creditorId) {
                $debtorBalance = abs($balances[$debtorId]);
                $creditorBalance = abs($balances[$creditorId]);

                if ($debtorBalance > 0 && $creditorBalance > 0) {
                    $transferAmount = min($debtorBalance, $creditorBalance);

                    $debtorName = $bill->friends->firstWhere('id', $debtorId)->name;
                    $creditorName = $bill->friends->firstWhere('id', $creditorId)->name;

                    $balanceSheet[] = [
                        'from' => $debtorName,
                        'to' => $creditorName,
                        'amount' => $transferAmount,
                    ];

                    $balances[$debtorId] += $transferAmount;
                    $balances[$creditorId] -= $transferAmount;
                }
            }
        }

        return view('bills.show', compact('bill', 'totalPaid', 'totalOwed', 'balances', 'balanceSheet', 'totalBillAmount'));
    }

    /**
     * Add a new friend to an existing bill.
     */
    public function addFriend(Request $request, Bill $bill): RedirectResponse
    {
        $request->validate([
            'friend_name' => 'required|string|max:255',
        ]);

        $bill->friends()->create(['name' => $request->friend_name]);

        return redirect()->route('bills.show', $bill->id)->with('success', 'Friend added successfully!');
    }

    /**
     * Add a new expense to an existing bill.
     */
    public function addExpense(Request $request, Bill $bill): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'paid_by' => 'required|exists:friends,id',
            'shared_by' => 'required|array|min:1',
            'shared_by.*' => 'exists:friends,id',
        ]);

        $expense = Expense::create([
            'bill_id' => $bill->id,
            'title' => $request->title,
            'amount' => $request->amount,
            'paid_by' => $request->paid_by,
        ]);

        $expense->sharedBy()->attach($request->shared_by);

        return redirect()->route('bills.show', $bill->id)->with('success', 'Expense added successfully!');
    }
}
