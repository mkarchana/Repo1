@extends('admin.layouts.app')

@section('title', 'Edit Service')
@section('page-title', 'Edit Service')

@section('content')
    <div class="rlk-admin-card">
        <h2 style="margin-bottom: 1.5rem;">Edit Service</h2>
        
        <form action="{{ route('admin.services.update', $service) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="rlk-form-group">
                <label for="category" class="rlk-form-label">Category *</label>
                <select name="category" id="category" class="rlk-form-select" required>
                    <option value="legal" {{ old('category', $service->category) === 'legal' ? 'selected' : '' }}>Legal</option>
                    <option value="it_consulting" {{ old('category', $service->category) === 'it_consulting' ? 'selected' : '' }}>IT Consulting</option>
                </select>
            </div>
            
            <div class="rlk-form-group">
                <label for="name" class="rlk-form-label">Name *</label>
                <input type="text" name="name" id="name" class="rlk-form-input" value="{{ old('name', $service->name) }}" required>
            </div>
            
            <div class="rlk-form-group">
                <label for="slug" class="rlk-form-label">Slug *</label>
                <input type="text" name="slug" id="slug" class="rlk-form-input" value="{{ old('slug', $service->slug) }}" required pattern="[a-z0-9-]+">
                <small style="color: var(--rlk-gray-600);">Lowercase letters, numbers, and hyphens only</small>
            </div>
            
            <div class="rlk-form-group">
                <label for="description" class="rlk-form-label">Description *</label>
                <textarea name="description" id="description" class="rlk-form-textarea" rows="3" required>{{ old('description', $service->description) }}</textarea>
            </div>
            
            <div class="rlk-form-group">
                <label for="full_description" class="rlk-form-label">Full Description</label>
                <textarea name="full_description" id="full_description" class="rlk-form-textarea" rows="5">{{ old('full_description', $service->full_description) }}</textarea>
            </div>
            
            <div class="rlk-form-group">
                <label for="icon" class="rlk-form-label">Icon (Emoji or Class)</label>
                <input type="text" name="icon" id="icon" class="rlk-form-input" value="{{ old('icon', $service->icon) }}" placeholder="⚖️ or fa-icon">
            </div>
            
            <div class="rlk-form-group">
                <label for="image" class="rlk-form-label">Image URL</label>
                <input type="url" name="image" id="image" class="rlk-form-input" value="{{ old('image', $service->image) }}">
            </div>
            
            <div class="rlk-form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                    Active
                </label>
            </div>
            
            <div class="rlk-form-group">
                <label for="order" class="rlk-form-label">Order</label>
                <input type="number" name="order" id="order" class="rlk-form-input" value="{{ old('order', $service->order) }}" min="0">
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <a href="{{ route('admin.services.index') }}" class="rlk-admin-button rlk-admin-button-secondary">Cancel</a>
                <button type="submit" class="rlk-admin-button rlk-admin-button-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

