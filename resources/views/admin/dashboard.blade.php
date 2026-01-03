@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="rlk-admin-stats-grid">
        <div class="rlk-admin-stat-card">
            <div class="rlk-admin-stat-number">{{ $stats['total_inquiries'] }}</div>
            <div class="rlk-admin-stat-label">Total Inquiries</div>
        </div>
        
        <div class="rlk-admin-stat-card">
            <div class="rlk-admin-stat-number">{{ $stats['new_inquiries'] }}</div>
            <div class="rlk-admin-stat-label">New Inquiries</div>
        </div>
        
        <div class="rlk-admin-stat-card">
            <div class="rlk-admin-stat-number">{{ $stats['total_services'] }}</div>
            <div class="rlk-admin-stat-label">Total Services</div>
        </div>
        
        <div class="rlk-admin-stat-card">
            <div class="rlk-admin-stat-number">{{ $stats['active_services'] }}</div>
            <div class="rlk-admin-stat-label">Active Services</div>
        </div>
        
        <div class="rlk-admin-stat-card">
            <div class="rlk-admin-stat-number">{{ $stats['active_notifications'] }}</div>
            <div class="rlk-admin-stat-label">Active Notifications</div>
        </div>
        
        <div class="rlk-admin-stat-card">
            <div class="rlk-admin-stat-number">{{ $stats['hot_leads'] }}</div>
            <div class="rlk-admin-stat-label">Hot Leads</div>
        </div>
    </div>
    
    <div class="rlk-admin-card">
        <h2 style="margin-bottom: 1.5rem;">Recent Inquiries</h2>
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
                @forelse($recentInquiries as $inquiry)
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
                    <td colspan="7" style="text-align: center; padding: 2rem;">No inquiries yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

