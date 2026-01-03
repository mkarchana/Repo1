@extends('admin.layouts.app')

@section('title', 'View Inquiry')
@section('page-title', 'View Inquiry')

@section('content')
    <div class="rlk-admin-card">
        <h2 style="margin-bottom: 1.5rem;">Inquiry Details</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
            <div>
                <strong>Name:</strong><br>
                {{ $inquiry->name }}
            </div>
            <div>
                <strong>Email:</strong><br>
                <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>
            </div>
            <div>
                <strong>Phone:</strong><br>
                {{ $inquiry->phone ?: 'N/A' }}
            </div>
            <div>
                <strong>Service Type:</strong><br>
                {{ ucfirst(str_replace('_', ' ', $inquiry->service_type)) }}
            </div>
            <div>
                <strong>Issue Type:</strong><br>
                {{ $inquiry->issue_type ?: 'N/A' }}
            </div>
            <div>
                <strong>Date:</strong><br>
                {{ $inquiry->created_at->format('F d, Y h:i A') }}
            </div>
        </div>
        
        <div style="margin-bottom: 2rem;">
            <strong>Message:</strong><br>
            <div style="background-color: var(--rlk-gray-50); padding: 1rem; border-radius: var(--rlk-radius-md); margin-top: 0.5rem;">
                {{ $inquiry->message }}
            </div>
        </div>
        
        <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="rlk-form-group">
                    <label for="status" class="rlk-form-label">Status *</label>
                    <select name="status" id="status" class="rlk-form-select" required>
                        <option value="new" {{ old('status', $inquiry->status) === 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ old('status', $inquiry->status) === 'contacted' ? 'selected' : '' }}>Contacted</option>
                        <option value="in_progress" {{ old('status', $inquiry->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="closed" {{ old('status', $inquiry->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>
                
                <div class="rlk-form-group">
                    <label for="priority" class="rlk-form-label">Priority *</label>
                    <select name="priority" id="priority" class="rlk-form-select" required>
                        <option value="hot" {{ old('priority', $inquiry->priority) === 'hot' ? 'selected' : '' }}>Hot</option>
                        <option value="medium" {{ old('priority', $inquiry->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="cold" {{ old('priority', $inquiry->priority) === 'cold' ? 'selected' : '' }}>Cold</option>
                    </select>
                </div>
            </div>
            
            <div class="rlk-form-group">
                <label for="assigned_to" class="rlk-form-label">Assign To</label>
                <select name="assigned_to" id="assigned_to" class="rlk-form-select">
                    <option value="">Unassigned</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('assigned_to', $inquiry->assigned_to) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="rlk-form-group">
                <label for="admin_notes" class="rlk-form-label">Admin Notes</label>
                <textarea name="admin_notes" id="admin_notes" class="rlk-form-textarea" rows="5">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <a href="{{ route('admin.inquiries.index') }}" class="rlk-admin-button rlk-admin-button-secondary">Back</a>
                <button type="submit" class="rlk-admin-button rlk-admin-button-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

