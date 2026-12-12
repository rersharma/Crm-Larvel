
@extends('backend.layouts.master')

@section('title')
Dashboard Page - Admin Panel
@endsection


@section('admin-content')

<!-- page title area start -->
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Dashboard</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="index.html">Home</a></li>
                    <li><span>Dashboard</span></li>
                </ul>
            </div>
        </div>
        <div class="col-sm-6 clearfix">
            @include('backend.layouts.partials.logout')
        </div>
    </div>
</div>
<!-- page title area end -->

<div class="main-content-inner modern-dashboard">
    <section class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <h2>Hello, {{ Auth::guard('admin')->user()->name }}</h2>
            <p>Here is a quick overview of your access management workspace.</p>
        </div>
        <div class="dashboard-hero-icon"><i class="ti-dashboard"></i></div>
    </section>

    @php
        $dashboardAdmin = Auth::guard('admin')->user();
    @endphp

    <div class="dashboard-stat-grid">
        <article class="dashboard-stat-card">
            @if ($dashboardAdmin->can('role.view'))
                <a href="{{ route('admin.roles.index') }}">
            @endif
                <div class="dashboard-stat-label">
                    <span class="dashboard-stat-icon"><i class="fa fa-users"></i></span>
                    Roles
                </div>
                <div class="dashboard-stat-value">{{ $total_roles }}</div>
                <span class="dashboard-stat-action">Manage roles <i class="ti-arrow-right"></i></span>
            @if ($dashboardAdmin->can('role.view'))
                </a>
            @endif
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-label">
                <span class="dashboard-stat-icon"><i class="fa fa-users"></i></span>
                Users
            </div>
            <div class="dashboard-stat-value">{{ $total_users }}</div>
            <span class="dashboard-stat-action">Registered application users</span>
        </article>

        <article class="dashboard-stat-card">
            @if ($dashboardAdmin->can('admin.view'))
                <a href="{{ route('admin.admins.index') }}">
            @endif
                <div class="dashboard-stat-label">
                    <span class="dashboard-stat-icon"><i class="fa fa-user"></i></span>
                    Administrators
                </div>
                <div class="dashboard-stat-value">{{ $total_admins }}</div>
                <span class="dashboard-stat-action">Manage admins <i class="ti-arrow-right"></i></span>
            @if ($dashboardAdmin->can('admin.view'))
                </a>
            @endif
        </article>

        <article class="dashboard-stat-card">
            <div class="dashboard-stat-label">
                <span class="dashboard-stat-icon"><i class="fa fa-key"></i></span>
                Permissions
            </div>
            <div class="dashboard-stat-value">{{ $total_permissions }}</div>
            <span class="dashboard-stat-action">Available access rules</span>
        </article>
    </div>

    @if ($dashboardAdmin->can('admin.create') || $dashboardAdmin->can('admin.view') || $dashboardAdmin->can('role.create') || $dashboardAdmin->can('role.view'))
        <section class="dashboard-panel dashboard-quick-actions">
            <div class="dashboard-panel-heading">
                <div>
                    <h3>Quick actions</h3>
                    <p>Common tasks for managing your workspace.</p>
                </div>
            </div>
            <div class="quick-action-grid">
                @if ($dashboardAdmin->can('admin.create'))
                    <a href="{{ route('admin.admins.create') }}" class="quick-action-card">
                        <span class="quick-action-icon"><i class="fa fa-user-plus"></i></span>
                        <span>
                            <strong>Create administrator</strong>
                            <small>Add a new admin account</small>
                        </span>
                        <i class="ti-arrow-right quick-action-arrow"></i>
                    </a>
                @endif

                @if ($dashboardAdmin->can('admin.view'))
                    <a href="{{ route('admin.admins.index') }}" class="quick-action-card">
                        <span class="quick-action-icon"><i class="fa fa-users"></i></span>
                        <span>
                            <strong>Manage administrators</strong>
                            <small>View and edit admin accounts</small>
                        </span>
                        <i class="ti-arrow-right quick-action-arrow"></i>
                    </a>
                @endif

                @if ($dashboardAdmin->can('role.create'))
                    <a href="{{ route('admin.roles.create') }}" class="quick-action-card">
                        <span class="quick-action-icon"><i class="fa fa-plus-circle"></i></span>
                        <span>
                            <strong>Create role</strong>
                            <small>Define a role and permissions</small>
                        </span>
                        <i class="ti-arrow-right quick-action-arrow"></i>
                    </a>
                @endif

                @if ($dashboardAdmin->can('role.view'))
                    <a href="{{ route('admin.roles.index') }}" class="quick-action-card">
                        <span class="quick-action-icon"><i class="fa fa-shield"></i></span>
                        <span>
                            <strong>Manage roles</strong>
                            <small>Review role access rules</small>
                        </span>
                        <i class="ti-arrow-right quick-action-arrow"></i>
                    </a>
                @endif
            </div>
        </section>
    @endif

    @if ($dashboardAdmin->can('admin.view'))
        <section class="dashboard-panel">
            <div class="dashboard-panel-heading">
                <div>
                    <h3>Recently added administrators</h3>
                    <p>The latest accounts created in the workspace.</p>
                </div>
                <a href="{{ route('admin.admins.index') }}" class="dashboard-panel-link">View all <i class="ti-arrow-right"></i></a>
            </div>

            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Administrator</th>
                            <th>Username</th>
                            <th>Added</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recent_admins as $recentAdmin)
                            <tr>
                                <td>
                                    <div class="dashboard-user-cell">
                                        <span class="dashboard-avatar">{{ strtoupper(substr($recentAdmin->name, 0, 1)) }}</span>
                                        <span>
                                            <strong>{{ $recentAdmin->name }}</strong>
                                            <small>{{ $recentAdmin->email }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td>{{ $recentAdmin->username }}</td>
                                <td>{{ optional($recentAdmin->created_at)->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="dashboard-empty">No administrators have been added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection