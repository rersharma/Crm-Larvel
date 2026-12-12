@extends('backend.layouts.master')

@section('title')
Edit Menu Page - CRM
@endsection

@section('admin-content')
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Edit Menu Page</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ route('admin.menu-items.index') }}">Menu Pages</a></li>
                    <li><span>Edit</span></li>
                </ul>
            </div>
        </div>
        <div class="col-sm-6 clearfix">
            @include('backend.layouts.partials.logout')
        </div>
    </div>
</div>

<div class="main-content-inner modern-dashboard">
    <section class="account-form-card">
        @include('backend.layouts.partials.messages')
        <form action="{{ route('admin.menu-items.update', $menuItem->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('backend.pages.menu-items.form', ['roles' => $roles, 'menuItem' => $menuItem])
            <div class="account-form-actions">
                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="{{ route('admin.menu-items.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </section>
</div>
@endsection
