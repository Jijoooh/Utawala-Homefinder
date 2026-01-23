@extends('layouts.app')

@section('title', 'Manage Properties - Admin')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Manage Properties</h2>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Agent</th>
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
                    <td>{{ $property->agent->name }}</td>
                    <td>
                        <span class="badge bg-{{ $property->status === 'available' ? 'success' : 'warning' }}">
                            {{ ucfirst($property->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-info">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No properties found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($properties->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $properties->links() }}
        </div>
    @endif
</div>
@endsection
