@extends('admin.layouts.app')

@section('title', 'Services')
@section('page-title', 'Manage Services')

@section('content')
    <div class="rlk-admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0;">Services</h2>
            <a href="{{ route('admin.services.create') }}" class="rlk-admin-button rlk-admin-button-primary">Add New</a>
        </div>
        
        <table class="rlk-admin-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $service->category)) }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->slug }}</td>
                    <td>
                        @if($service->is_active)
                            <span style="color: var(--rlk-success);">Active</span>
                        @else
                            <span style="color: var(--rlk-gray-500);">Inactive</span>
                        @endif
                    </td>
                    <td>{{ $service->order }}</td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service) }}" class="rlk-admin-button rlk-admin-button-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; margin-right: 0.5rem;">Edit</a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rlk-admin-button rlk-admin-button-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem;">No services found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

