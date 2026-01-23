@extends('layouts.app')

@section('title', 'Properties')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Browse Properties</h2>
        </div>
        <div class="col-md-4 text-end">
            @auth
                @if(Auth::user()->isAgent())
                    <a href="{{ route('properties.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> List Property
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('properties.search') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="location" class="form-control" placeholder="Location" value="{{ $filters['location'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select name="property_type" class="form-select">
                        <option value="">Property Type</option>
                        <option value="apartment" {{ ($filters['property_type'] ?? '') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                        <option value="house" {{ ($filters['property_type'] ?? '') == 'house' ? 'selected' : '' }}>House</option>
                        <option value="land" {{ ($filters['property_type'] ?? '') == 'land' ? 'selected' : '' }}>Land</option>
                        <option value="commercial" {{ ($filters['property_type'] ?? '') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="min_price" class="form-control" placeholder="Min Price" value="{{ $filters['min_price'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <input type="number" name="max_price" class="form-control" placeholder="Max Price" value="{{ $filters['max_price'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Properties Grid -->
    <div class="row">
        @forelse($properties as $property)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($property->featured_image)
                        <img src="{{ asset('storage/' . $property->featured_image) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 250px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200?text={{ urlencode($property->title) }}" class="card-img-top" alt="{{ $property->title }}" style="height: 250px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $property->title }}</h5>
                        <p class="text-muted small">
                            <i class="fas fa-map-marker-alt"></i> {{ $property->location }}
                        </p>
                        <div class="mb-3">
                            <span class="badge bg-info">{{ ucfirst($property->property_type) }}</span>
                            @if($property->bedrooms > 0)
                                <span class="badge bg-secondary">{{ $property->bedrooms }} Bed</span>
                            @endif
                            @if($property->bathrooms > 0)
                                <span class="badge bg-secondary">{{ $property->bathrooms }} Bath</span>
                            @endif
                        </div>
                        <h6 class="text-primary mb-0">KES {{ number_format($property->price) }}</h6>
                    </div>
                    <div class="card-footer bg-light">
                        <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted text-center">No properties found. Try adjusting your search filters.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($properties->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $properties->links() }}
        </div>
    @endif
</div>
@endsection
