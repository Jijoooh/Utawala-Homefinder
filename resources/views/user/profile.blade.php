@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">User Profile</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.profile') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" value="{{ Auth::user()->phone }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Account Type</label>
                            <input type="text" class="form-control" value="{{ ucfirst(Auth::user()->role) }}" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Member Since</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->created_at->format('M d, Y') }}" disabled>
                        </div>

                        <div class="mt-4">
                            <p class="text-muted">To update your information, please contact support.</p>
                            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
        <p><strong>Phone:</strong> +1234567890</p>
    </div>
    <div class="saved-properties">
        <h3>Saved Properties</h3>
        <!-- Saved properties will be listed here -->
    </div>
    <a href="{{ route('edit-profile') }}">Edit Profile</a>
</div>
@endsection
