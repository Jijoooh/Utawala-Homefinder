@extends('layouts.app')

@section('title', 'Property Listings - Utawala Homefinder')

@section('content')
<div class="container">
    <h2>Property Listings</h2>
    <div class="filters">
        <select>
            <option>Price Range</option>
        </select>
        <select>
            <option>Location</option>
        </select>
        <button>Apply Filters</button>
    </div>
    <div class="property-list">
        <!-- Property listings will be populated here -->
    </div>
</div>
@endsection
