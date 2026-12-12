@extends('backend.layouts.master')

@section('title')
Security - CRM
@endsection

@section('admin-content')
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">Security</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li><span>Security</span></li>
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
        <span class="account-page-icon"><i class="fa fa-lock"></i></span>
        <div>
            <h2>Change password</h2>
            <p>Use a strong password to protect your administrator account.</p>
        </div>
    </section>

    <section class="account-form-card">
        @include('backend.layouts.partials.messages')

        <form action="{{ route('admin.security.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="account-form-grid">
                <div class="form-group account-form-full">
                    <label for="current_password">Current password</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                    @error('current_password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">New password</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm new password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="6" required>
                </div>
            </div>

            <div class="account-form-actions">
                <button type="submit" class="btn btn-primary">Update password</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </section>
</div>
@endsection
