@extends('admin.layouts.app')

@section('title', 'Edit Notification')
@section('page-title', 'Edit Notification')

@section('content')
    <div class="rlk-admin-card">
        <h2 style="margin-bottom: 1.5rem;">Edit Notification</h2>
        
        <form action="{{ route('admin.notifications.update', $notification) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="rlk-form-group">
                <label for="title" class="rlk-form-label">Title *</label>
                <input type="text" name="title" id="title" class="rlk-form-input" value="{{ old('title', $notification->title) }}" required>
            </div>
            
            <div class="rlk-form-group">
                <label for="content" class="rlk-form-label">Content</label>
                <textarea name="content" id="content" class="rlk-form-textarea" rows="3">{{ old('content', $notification->content) }}</textarea>
            </div>
            
            <div class="rlk-form-group">
                <label for="type" class="rlk-form-label">Type *</label>
                <select name="type" id="type" class="rlk-form-select" required>
                    <option value="announcement" {{ old('type', $notification->type) === 'announcement' ? 'selected' : '' }}>Announcement</option>
                    <option value="legal_update" {{ old('type', $notification->type) === 'legal_update' ? 'selected' : '' }}>Legal Update</option>
                    <option value="it_highlight" {{ old('type', $notification->type) === 'it_highlight' ? 'selected' : '' }}>IT Highlight</option>
                </select>
            </div>
            
            <div class="rlk-form-group">
                <label for="link" class="rlk-form-label">Link (Optional)</label>
                <input type="url" name="link" id="link" class="rlk-form-input" value="{{ old('link', $notification->link) }}">
            </div>
            
            <div class="rlk-form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $notification->is_active) ? 'checked' : '' }}>
                    Active
                </label>
            </div>
            
            <div class="rlk-form-group">
                <label for="order" class="rlk-form-label">Order</label>
                <input type="number" name="order" id="order" class="rlk-form-input" value="{{ old('order', $notification->order) }}" min="0">
            </div>
            
            <div class="rlk-form-group">
                <label for="scheduled_at" class="rlk-form-label">Scheduled At (Optional)</label>
                <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="rlk-form-input" value="{{ old('scheduled_at', $notification->scheduled_at ? $notification->scheduled_at->format('Y-m-d\TH:i') : '') }}">
            </div>
            
            <div class="rlk-form-group">
                <label for="expires_at" class="rlk-form-label">Expires At (Optional)</label>
                <input type="datetime-local" name="expires_at" id="expires_at" class="rlk-form-input" value="{{ old('expires_at', $notification->expires_at ? $notification->expires_at->format('Y-m-d\TH:i') : '') }}">
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <a href="{{ route('admin.notifications.index') }}" class="rlk-admin-button rlk-admin-button-secondary">Cancel</a>
                <button type="submit" class="rlk-admin-button rlk-admin-button-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

