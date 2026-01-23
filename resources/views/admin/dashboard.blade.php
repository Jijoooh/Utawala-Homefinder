@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Admin Dashboard</h2>

    <!-- Stats Row -->
    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h2>{{ $total_users }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Properties</h5>
                    <h2>{{ $total_properties }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Total Revenue</h5>
                    <h2>KES {{ number_format($total_revenue) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Quick Links</h5>
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-light btn-sm">Manage Users</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <h4 class="mb-3">Recent Transactions</h4>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recent_transactions as $transaction)
                        <tr>
                            <td>{{ $transaction->user?->name ?? 'Guest' }}</td>
                            <td>KES {{ number_format($transaction->amount) }}</td>
                            <td>
                                <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : 'warning' }}">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td>{{ $transaction->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No transactions</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-4">
            <h4 class="mb-3">Admin Actions</h4>
            <div class="list-group">
                <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-users"></i> Manage Users
                </a>
                <a href="{{ route('admin.properties') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-home"></i> Manage Properties
                </a>
                <a href="{{ route('admin.transactions') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-money-bill"></i> View Transactions
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
