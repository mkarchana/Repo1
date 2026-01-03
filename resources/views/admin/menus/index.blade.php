@extends('admin.layouts.app')

@section('title', 'Menus')
@section('page-title', 'Manage Menus')

@section('content')
    <div class="rlk-admin-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0;">Menu Items</h2>
            <button type="button" class="rlk-admin-button rlk-admin-button-primary" onclick="showAddMenuModal()">Add New</button>
        </div>
        
        <div style="margin-bottom: 2rem;">
            @foreach($menus as $menu)
                <div style="background-color: var(--rlk-gray-50); padding: 1rem; border-radius: var(--rlk-radius-md); margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong>{{ $menu->label }}</strong> - {{ $menu->url ?: 'Dropdown' }}
                            @if($menu->children->count() > 0)
                                <span style="color: var(--rlk-gray-600); font-size: 0.875rem;">({{ $menu->children->count() }} children)</span>
                            @endif
                        </div>
                        <div>
                            <button onclick="editMenu({{ $menu->id }})" class="rlk-admin-button rlk-admin-button-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; margin-right: 0.5rem;">Edit</button>
                            <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rlk-admin-button rlk-admin-button-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </div>
                    
                    @if($menu->children->count() > 0)
                        <div style="margin-top: 1rem; padding-left: 1.5rem; border-left: 2px solid var(--rlk-primary);">
                            @foreach($menu->children as $child)
                                <div style="padding: 0.5rem 0;">
                                    <strong>{{ $child->label }}</strong> - {{ $child->url ?: 'Dropdown' }}
                                    @if($child->children->count() > 0)
                                        <span style="color: var(--rlk-gray-600); font-size: 0.875rem;">({{ $child->children->count() }} children)</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    
    <!-- Add/Edit Menu Modal -->
    <div id="menuModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div class="rlk-admin-card" style="max-width: 500px; margin: 2rem;">
            <h2 id="modalTitle" style="margin-bottom: 1.5rem;">Add Menu Item</h2>
            <form id="menuForm" method="POST">
                @csrf
                <div id="methodField"></div>
                
                <div class="rlk-form-group">
                    <label for="modal_label" class="rlk-form-label">Label *</label>
                    <input type="text" name="label" id="modal_label" class="rlk-form-input" required>
                </div>
                
                <div class="rlk-form-group">
                    <label for="modal_url" class="rlk-form-label">URL</label>
                    <input type="text" name="url" id="modal_url" class="rlk-form-input">
                </div>
                
                <div class="rlk-form-group">
                    <label for="modal_type" class="rlk-form-label">Type *</label>
                    <select name="type" id="modal_type" class="rlk-form-select" required>
                        <option value="link">Link</option>
                        <option value="dropdown">Dropdown</option>
                    </select>
                </div>
                
                <div class="rlk-form-group">
                    <label for="modal_parent_id" class="rlk-form-label">Parent Menu</label>
                    <select name="parent_id" id="modal_parent_id" class="rlk-form-select">
                        <option value="">None (Root Item)</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->id }}">{{ $menu->label }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="rlk-form-group">
                    <label>
                        <input type="checkbox" name="is_active" id="modal_is_active" value="1" checked>
                        Active
                    </label>
                </div>
                
                <div class="rlk-form-group">
                    <label for="modal_order" class="rlk-form-label">Order</label>
                    <input type="number" name="order" id="modal_order" class="rlk-form-input" value="0" min="0">
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="button" onclick="closeMenuModal()" class="rlk-admin-button rlk-admin-button-secondary">Cancel</button>
                    <button type="submit" class="rlk-admin-button rlk-admin-button-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function showAddMenuModal() {
    document.getElementById('menuModal').style.display = 'flex';
    document.getElementById('modalTitle').textContent = 'Add Menu Item';
    document.getElementById('menuForm').action = '{{ route("admin.menus.store") }}';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('menuForm').reset();
}

function editMenu(id) {
    // In a real implementation, you would fetch menu data via AJAX
    // For now, this is a placeholder
    alert('Edit functionality would fetch menu data and populate the form');
}

function closeMenuModal() {
    document.getElementById('menuModal').style.display = 'none';
}

document.getElementById('menuForm').addEventListener('submit', function(e) {
    e.preventDefault();
    // Submit via AJAX or let form submit normally
    this.submit();
});
</script>
@endpush

