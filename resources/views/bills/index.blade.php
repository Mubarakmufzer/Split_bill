@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>All Bills</h1>
    <a href="{{ route('bills.create') }}" class="btn btn-primary">Create New Bill</a>
</div>

@if($bills->isEmpty())
    <div class="alert alert-info">
        No bills found. Create a new one to get started!
    </div>
@else
    <div class="list-group">
        @foreach($bills as $bill)
            <a href="{{ route('bills.show', $bill) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span>{{ $bill->name }}</span>
                <span class="badge bg-primary rounded-pill">{{ $bill->friends_count }} friends</span>
            </a>
        @endforeach
    </div>
@endif
@endsection
