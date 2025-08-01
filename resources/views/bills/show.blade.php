@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <h1>{{ $bill->name }} <span class="badge bg-secondary fs-6">Total: ₹{{ number_format($totalBillAmount, 2) }}</span></h1>
        
        <hr>

        <!-- Bill Overview -->
        <h3 class="mb-3">Bill Summary</h3>
        <div class="card p-3 mb-4 shadow-sm">
            <div class="row">
                <div class="col-md-4">
                    <h5>Friends</h5>
                    <ul class="list-group list-group-flush">
                        @foreach($bill->friends as $friend)
                            <li class="list-group-item">{{ $friend->name }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-md-8">
                    <h5>Final Balances</h5>
                    <ul class="list-group list-group-flush">
                        @foreach($bill->friends as $friend)
                            <li class="list-group-item">
                                <strong>{{ $friend->name }}</strong>: 
                                @if($balances[$friend->id] < 0)
                                    <span class="text-danger fw-bold">Owes ₹{{ number_format(abs($balances[$friend->id]), 2) }}</span>
                                @elseif($balances[$friend->id] > 0)
                                    <span class="text-success fw-bold">Is Owed ₹{{ number_format($balances[$friend->id], 2) }}</span>
                                @else
                                    <span class="text-muted">Settled Up</span>
                                @endif
                                <br>
                                <small class="text-muted">Paid: ₹{{ number_format($totalPaid[$friend->id] ?? 0, 2) }} | Owed: ₹{{ number_format($totalOwed[$friend->id] ?? 0, 2) }}</small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Balance Sheet -->
        <h3 class="mb-3">Who Pays Whom</h3>
        <div class="card p-3 mb-4 shadow-sm">
            @if(empty($balanceSheet))
                <div class="alert alert-info mb-0">The bill is settled!</div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($balanceSheet as $payment)
                        <li class="list-group-item">
                            <span class="fw-bold">{{ $payment['from'] }}</span> pays <span class="fw-bold">{{ $payment['to'] }}</span>
                            <span class="badge bg-success ms-2">₹{{ number_format($payment['amount'], 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Expenses List -->
        <h3 class="mb-3">Expenses</h3>
        <div class="list-group mb-4">
            @forelse($bill->expenses as $expense)
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">{{ $expense->title }}</h5>
                        <small>₹{{ number_format($expense->amount, 2) }}</small>
                    </div>
                    <p class="mb-1">Paid by: <strong>{{ $expense->paidBy->name }}</strong></p>
                    <small>Shared by:
                        @foreach($expense->sharedBy as $sharer)
                            <span class="badge bg-secondary">{{ $sharer->name }}</span>
                        @endforeach
                    </small>
                </div>
            @empty
                <div class="alert alert-info mb-0">No expenses added yet.</div>
            @endforelse
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Add Expense Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                Add Expense
            </div>
            <div class="card-body">
                <form action="{{ route('bills.addExpense', $bill) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Item Name</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" required>
                    </div>
                    <div class="mb-3">
                        <label for="paid_by" class="form-label">Paid By</label>
                        <select class="form-select" id="paid_by" name="paid_by" required>
                            <option value="">Select a friend</option>
                            @foreach($bill->friends as $friend)
                                <option value="{{ $friend->id }}">{{ $friend->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shared By</label>
                        <div class="d-flex flex-wrap">
                            @foreach($bill->friends as $friend)
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="checkbox" name="shared_by[]" value="{{ $friend->id }}" id="shared_by_{{ $friend->id }}">
                                    <label class="form-check-label" for="shared_by_{{ $friend->id }}">
                                        {{ $friend->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Add Expense</button>
                </form>
            </div>
        </div>

        <!-- Add Friend Form -->
        <div class="card shadow-sm">
            <div class="card-header">
                Add Friend
            </div>
            <div class="card-body">
                <form action="{{ route('bills.addFriend', $bill) }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" class="form-control" name="friend_name" placeholder="Friend's Name" required>
                        <button class="btn btn-secondary" type="submit">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
