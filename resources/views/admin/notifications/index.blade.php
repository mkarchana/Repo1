@extends('admin.layouts.app')

@section('title', 'Notifications')
@section('page-title', 'Manage Notifications')

@section('content')
    <div class="rlk-admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0;">Notifications</h2>
            <a href="{{ route('admin.notifications.create') }}" class="rlk-admin-button rlk-admin-button-primary">Add New</a>
        </div>
        
        <table class="rlk-admin-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $notification)
                <tr>
                    <td>{{ $notification->order }}</td>
                    <td>{{ $notification->title }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $notification->type)) }}</td>
                    <td>
                        @if($notification->is_active)
                            <span style="color: var(--rlk-success);">Active</span>
                        @else
                            <span style="color: var(--rlk-gray-500);">Inactive</span>
                        @endif
                    </td>
                    <td>{{ $notification->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.notifications.edit', $notification) }}" class="rlk-admin-button rlk-admin-button-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; margin-right: 0.5rem;">Edit</a>
                        <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rlk-admin-button rlk-admin-button-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem;">No notifications found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

