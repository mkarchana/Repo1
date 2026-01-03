@extends('admin.layouts.app')

@section('title', 'Inquiries')
@section('page-title', 'Manage Inquiries')

@section('content')
    <div class="rlk-admin-card">
        <div style="margin-bottom: 1.5rem;">
            <h2 style="margin-bottom: 1rem;">Filter Inquiries</h2>
            <form method="GET" action="{{ route('admin.inquiries.index') }}" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <select name="status" class="rlk-form-select" style="width: auto;">
                    <option value="">All Statuses</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="contacted" {{ request('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                
                <select name="priority" class="rlk-form-select" style="width: auto;">
                    <option value="">All Priorities</option>
                    <option value="hot" {{ request('priority') === 'hot' ? 'selected' : '' }}>Hot</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="cold" {{ request('priority') === 'cold' ? 'selected' : '' }}>Cold</option>
                </select>
                
                <select name="service_type" class="rlk-form-select" style="width: auto;">
                    <option value="">All Services</option>
                    <option value="legal" {{ request('service_type') === 'legal' ? 'selected' : '' }}>Legal</option>
                    <option value="it_consulting" {{ request('service_type') === 'it_consulting' ? 'selected' : '' }}>IT Consulting</option>
                </select>
                
                <button type="submit" class="rlk-admin-button rlk-admin-button-primary">Filter</button>
                <a href="{{ route('admin.inquiries.index') }}" class="rlk-admin-button rlk-admin-button-secondary">Clear</a>
            </form>
        </div>
        
        <table class="rlk-admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Service Type</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inquiry)
                <tr>
                    <td>{{ $inquiry->name }}</td>
                    <td>{{ $inquiry->email }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $inquiry->service_type)) }}</td>
                    <td>
                        <span style="padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem; background-color: 
                            @if($inquiry->status === 'new') #dbeafe
                            @elseif($inquiry->status === 'contacted') #fef3c7
                            @elseif($inquiry->status === 'in_progress') #ddd6fe
                            @else #d1fae5
                            @endif;">
                            {{ ucfirst(str_replace('_', ' ', $inquiry->status)) }}
                        </span>
                    </td>
                    <td>
                        <span style="padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem; background-color: 
                            @if($inquiry->priority === 'hot') #fee2e2
                            @elseif($inquiry->priority === 'medium') #fef3c7
                            @else #e0e7ff
                            @endif;">
                            {{ ucfirst($inquiry->priority) }}
                        </span>
                    </td>
                    <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="rlk-admin-button rlk-admin-button-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem;">No inquiries found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div style="margin-top: 1.5rem;">
            {{ $inquiries->links() }}
        </div>
    </div>
@endsection

