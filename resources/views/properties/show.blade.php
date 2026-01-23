@extends('layouts.app')

@section('title', $property->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <!-- Image Gallery -->
            @if($property->featured_image)
                <img src="{{ asset('storage/' . $property->featured_image) }}" class="img-fluid rounded mb-3" alt="{{ $property->title }}">
            @endif

            @if($property->images && count($property->images) > 0)
                <div class="row mb-4">
                    @foreach($property->images as $image)
                        <div class="col-md-3 mb-2">
                            <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded" alt="Gallery">
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Property Details -->
            <h1 class="mb-2">{{ $property->title }}</h1>
            <p class="text-muted mb-4">
                <i class="fas fa-map-marker-alt"></i>
                @auth
                    @if($property->userHasLocationAccess(Auth::id()))
                        {{ $property->location }}
                    @else
                        <span class="text-warning">Location access requires payment of KES 10</span>
                        <div class="mt-3">
                            <h6>Scan QR Code to Pay via M-Pesa</h6>
                            <div class="text-center">
                                {!! QrCode::size(200)->generate('Pay KES 10 for location access to ' . $property->title . ' via M-Pesa STK Push') !!}
                            </div>
                            <form action="{{ route('properties.payForLocation', $property) }}" method="POST" class="mt-3">
                                @csrf
                                <div class="mb-3">
                                    <label for="phone_number" class="form-label">M-Pesa Phone Number</label>
                                    <input type="text" name="phone_number" class="form-control" id="phone_number" placeholder="254XXXXXXXXX" required>
                                </div>
                                <button type="submit" class="btn btn-success">Pay KES 10 to View Location</button>
                            </form>
                        </div>
                    @endif
                @else
                    <span class="text-warning">Login to view location</span>
                @endauth
            </p>

            <h3 class="text-primary mb-4">KES {{ number_format($property->price) }}</h3>

            <div class="row mb-4">
                <div class="col-md-3 text-center">
                    <h5>{{ $property->bedrooms }}</h5>
                    <p class="text-muted">Bedrooms</p>
                </div>
                <div class="col-md-3 text-center">
                    <h5>{{ $property->bathrooms }}</h5>
                    <p class="text-muted">Bathrooms</p>
                </div>
                <div class="col-md-3 text-center">
                    <h5>{{ $property->square_feet }}</h5>
                    <p class="text-muted">Sq. Feet</p>
                </div>
                <div class="col-md-3 text-center">
                    <h5>{{ ucfirst($property->property_type) }}</h5>
                    <p class="text-muted">Type</p>
                </div>
            </div>

            <!-- Description -->
            <h4>Description</h4>
            <p>{{ $property->description }}</p>

            <!-- Amenities -->
            @if($property->amenities && count($property->amenities) > 0)
                <h4 class="mt-4">Amenities</h4>
                <ul class="list-group mb-4">
                    @foreach($property->amenities as $amenity)
                        <li class="list-group-item">
                            <i class="fas fa-check text-success"></i> {{ $amenity }}
                        </li>
                    @endforeach
                </ul>
            @endif

            <!-- Agent Info -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Listing Agent</h5>
                </div>
                <div class="card-body">
                    <h6>{{ $property->agent->name }}</h6>
                    <p class="text-muted mb-1">
                        <i class="fas fa-phone"></i> {{ $property->agent->phone }}
                    </p>
                    <p class="text-muted">
                        <i class="fas fa-envelope"></i> {{ $property->agent->email }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title mb-3">Interested in this property?</h5>
                    
                    @auth
                        <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#contactModal">
                            <i class="fas fa-envelope"></i> Contact Agent
                        </button>
                        
                        @if(Auth::user()->isAgent() && Auth::id() === $property->user_id)
                            <a href="{{ route('properties.edit', $property) }}" class="btn btn-secondary w-100 mb-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            @if(!$property->advertising_paid && $property->advertising_type !== 'none')
                                <button class="btn btn-warning w-100 mb-2" data-bs-toggle="modal" data-bs-target="#advertisingModal">
                                    <i class="fas fa-credit-card"></i> Pay Advertising Fee (KES {{ $property->getAdvertisingFee() }})
                                </button>
                            @endif

                            @if($property->transactionFeeRequired())
                                <button class="btn btn-info w-100 mb-2" data-bs-toggle="modal" data-bs-target="#transactionFeeModal">
                                    <i class="fas fa-money-bill"></i> Pay Transaction Fee (KES {{ number_format($property->getTransactionFee()) }})
                                </button>
                            @endif

                            <form action="{{ route('properties.destroy', $property) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        @endif
                    @else
                        <p class="text-muted mb-3">
                            <a href="{{ route('login') }}">Login</a> or <a href="{{ route('register') }}">register</a> to contact the agent.
                        </p>
                    @endauth

                    <hr>
                    <h6>Quick Information</h6>
                    <p class="mb-1">
                        <strong>Status:</strong> <span class="badge bg-success">{{ ucfirst($property->status) }}</span>
                    </p>
                    <p class="mb-1">
                        <strong>Type:</strong> {{ ucfirst($property->property_type) }}
                    </p>
                    <p class="mb-0">
                        <strong>Listed:</strong> {{ $property->created_at->format('M d, Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contact Modal -->
<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Contact Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Your Email</label>
                        <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="4" placeholder="Tell the agent about your interest..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Send Message</button>
            </div>
        </div>
    </div>
</div>

<!-- Advertising Fee Modal -->
<div class="modal fade" id="advertisingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pay Advertising Fee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Pay KES {{ $property->getAdvertisingFee() }} to advertise your property with {{ ucfirst($property->advertising_type) }}.</p>
                <form action="{{ route('properties.payForAdvertising', $property) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="advertising_phone" class="form-label">M-Pesa Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" id="advertising_phone" placeholder="254XXXXXXXXX" required>
                    </div>
                    <div class="mb-3">
                        <input type="hidden" name="advertising_type" value="{{ $property->advertising_type }}">
                    </div>
                    <button type="submit" class="btn btn-success">Pay KES {{ $property->getAdvertisingFee() }}</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Fee Modal -->
<div class="modal fade" id="transactionFeeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pay Transaction Fee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Pay transaction fee of KES {{ number_format($property->getTransactionFee()) }} (1% of property price) for completing the {{ $property->status }} transaction.</p>
                <form action="{{ route('properties.payTransactionFee', $property) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="transaction_phone" class="form-label">M-Pesa Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" id="transaction_phone" placeholder="254XXXXXXXXX" required>
                    </div>
                    <button type="submit" class="btn btn-info">Pay KES {{ number_format($property->getTransactionFee()) }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
