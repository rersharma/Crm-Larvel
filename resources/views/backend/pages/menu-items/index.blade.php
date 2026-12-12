@extends('backend.layouts.master')

@section('title')
Menu Pages - CRM
@endsection

@section('admin-content')
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Menu Pages</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li><span>Menu Pages</span></li>
                </ul>
            </div>
        </div>
        <div class="col-sm-6 clearfix">
            @include('backend.layouts.partials.logout')
        </div>
    </div>
</div>

<div class="main-content-inner modern-dashboard">
    <section class="account-page-heading">
        <span class="account-page-icon"><i class="fa fa-bars"></i></span>
        <div>
            <h2>Dynamic menu pages</h2>
            <p>Create pages and decide which roles can see them in the sidebar.</p>
        </div>
    </section>

    <section class="account-form-card">
        @include('backend.layouts.partials.messages')
        <div class="mb-4 text-right">
            <a href="{{ route('admin.menu-items.create') }}" class="btn btn-primary">Create Menu Page</a>
        </div>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>URL</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menuItems as $menuItem)
                        <tr>
                            <td>
                                <strong>{{ $menuItem->title }}</strong>
                                <small class="d-block text-muted">Order: {{ $menuItem->sort_order }}</small>
                            </td>
                            <td>/admin/pages/{{ $menuItem->slug }}</td>
                            <td>{{ $menuItem->roles->pluck('name')->join(', ') ?: 'No roles assigned' }}</td>
                            <td>
                                <span class="badge {{ $menuItem->is_active ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $menuItem->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.menu-items.edit', $menuItem->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.menu-items.destroy', $menuItem->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this menu page?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dashboard-empty">No menu pages have been created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
