@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="hero-section bg-primary text-white py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold">Find Your Dream Home</h1>
                <p class="lead">Discover the perfect property in Utawala with our comprehensive real estate platform.</p>
                @auth
                    <a href="{{ route('properties.index') }}" class="btn btn-light btn-lg">Browse Properties</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg">Get Started</a>
                @endauth
            </div>
            <div class="col-md-6">
                <img src="https://via.placeholder.com/400x300" alt="Hero" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<!-- Search Section -->
<div class="container mb-5">
    <div class="card shadow">
        <div class="card-body">
            <h3>Quick Search</h3>
            <form action="{{ route('properties.search') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="location" class="form-control" placeholder="Location">
                </div>
                <div class="col-md-3">
                    <select name="property_type" class="form-select">
                        <option value="">Property Type</option>
                        <option value="apartment">Apartment</option>
                        <option value="house">House</option>
                        <option value="land">Land</option>
                        <option value="commercial">Commercial</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="min_price" class="form-control" placeholder="Min Price">
                </div>
                <div class="col-md-2">
                    <input type="number" name="max_price" class="form-control" placeholder="Max Price">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Featured Properties -->
<div class="container mb-5">
    <h2 class="mb-4">Featured Properties</h2>
    <div class="row">
        @forelse($featured ?? [] as $property)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $property->featured_image ? asset('storage/' . $property->featured_image) : 'https://via.placeholder.com/300x200' }}" class="card-img-top" alt="{{ $property->title }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $property->title }}</h5>
                        <p class="text-muted">{{ $property->location }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="text-primary mb-0">KES {{ number_format($property->price) }}</h6>
                            <span class="badge bg-info">{{ ucfirst($property->property_type) }}</span>
                        </div>
                    </div>
                    <div class="card-footer bg-light">
                        <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No featured properties available.</p>
        @endforelse
    </div>
</div>

<!-- Why Choose Us -->
<div class="bg-light py-5 mb-5">
    <div class="container">
        <h2 class="mb-4 text-center">Why Choose Utawala Homefinder?</h2>
        <div class="row">
            <div class="col-md-4 text-center">
                <i class="fas fa-search fa-3x text-primary mb-3"></i>
                <h5>Easy Search</h5>
                <p>Find properties quickly with advanced filters and search tools.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-lock fa-3x text-primary mb-3"></i>
                <h5>Secure Transactions</h5>
                <p>Safe and secure M-Pesa payment integration for all transactions.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                <h5>Expert Support</h5>
                <p>Get support from our experienced real estate professionals.</p>
            </div>
        </div>
    </div>
</div>
@endsection
