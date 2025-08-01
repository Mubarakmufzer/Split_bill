@extends('layouts.app')

@section('content')
<h1>Create New Bill</h1>
<p class="text-muted">Enter the bill name and the names of the friends involved, separated by commas.</p>
<div class="card p-4 shadow-sm">
    <form action="{{ route('bills.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="bill_name" class="form-label">Bill Name</label>
            <input type="text" class="form-control" id="bill_name" name="bill_name" value="{{ old('bill_name') }}" required>
        </div>
        <div class="mb-3">
            <label for="friends" class="form-label">Friends (comma-separated names)</label>
            <input type="text" class="form-control" id="friends" name="friends" placeholder="e.g., Alice, Bob, Charlie" value="{{ old('friends') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Create Bill</button>
    </form>
</div>
@endsection
