@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Welcome, {{ Auth::user()->name }}!</h2>
        </div>
        @if(Auth::user()->isAgent())
        <div class="col-md-4 text-end">
            <a href="{{ route('properties.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> List New Property
            </a>
        </div>
        @endif
    </div>

    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ Auth::user()->properties()->count() }}</h3>
                    <p class="text-muted">Properties Listed</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ Auth::user()->transactions()->sum('amount') > 0 ? 'KES ' . number_format(Auth::user()->transactions()->sum('amount')) : '0' }}</h3>
                    <p class="text-muted">Total Spent</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ Auth::user()->transactions()->where('status', 'completed')->count() }}</h3>
                    <p class="text-muted">Transactions</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <a href="{{ route('user.profile') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->isAgent())
    <h4 class="mb-3">Your Properties</h4>
    <div class="table-responsive mb-5">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Property</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($properties as $property)
                <tr>
                    <td>{{ $property->title }}</td>
                    <td>{{ $property->location }}</td>
                    <td>KES {{ number_format($property->price) }}</td>
                    <td>
                        <span class="badge bg-{{ $property->status === 'available' ? 'success' : 'warning' }}">
                            {{ ucfirst($property->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-secondary">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No properties listed yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    <h4 class="mb-3">Recent Transactions</h4>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Reference</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                    <td>KES {{ number_format($transaction->amount) }}</td>
                    <td>{{ $transaction->account_reference }}</td>
                    <td>
                        <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : ($transaction->status === 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No transactions yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
