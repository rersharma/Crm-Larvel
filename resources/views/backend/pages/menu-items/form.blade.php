@php
    $selectedRoleIds = old('roles', isset($menuItem) ? $menuItem->roles->pluck('id')->all() : []);
    $selectedRoleIds = is_array($selectedRoleIds) ? $selectedRoleIds : [$selectedRoleIds];
@endphp

<div class="account-form-grid">
    <div class="form-group">
        <label for="title">Menu title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $menuItem->title ?? '') }}" required>
        @error('title')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="slug">Page URL name</label>
        <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $menuItem->slug ?? '') }}" placeholder="customer-report" required>
        <small class="text-muted">Lowercase letters, numbers and hyphens only.</small>
        @error('slug')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="icon">Icon class</label>
        <input type="text" class="form-control" id="icon" name="icon" value="{{ old('icon', $menuItem->icon ?? '') }}" placeholder="fa fa-file-text-o">
        @error('icon')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="sort_order">Menu order</label>
        <input type="number" class="form-control" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $menuItem->sort_order ?? 0) }}" required>
        @error('sort_order')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group account-form-full">
        <label for="content">Page content</label>
        <textarea class="form-control" id="content" name="content" rows="8">{{ old('content', $menuItem->content ?? '') }}</textarea>
        @error('content')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group account-form-full">
        <label>Roles that can see this menu page</label>
        <div class="role-menu-checkboxes">
            @foreach ($roles as $role)
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="roles[]" id="role{{ $role->id }}" value="{{ $role->id }}" {{ in_array($role->id, $selectedRoleIds) ? 'checked' : '' }}>
                    <label class="form-check-label" for="role{{ $role->id }}">{{ $role->name }}</label>
                </div>
            @endforeach
        </div>
        @error('roles')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group account-form-full">
        <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $menuItem->is_active ?? true) ? 'checked' : '' }}>
            <label class="custom-control-label" for="is_active">Page is active and visible to assigned roles</label>
        </div>
    </div>
</div>
