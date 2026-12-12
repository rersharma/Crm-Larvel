@extends('backend.layouts.master')

@section('title')
{{ $menuItem->title }} - CRM
@endsection

@section('admin-content')
<div class="page-title-area">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <div class="breadcrumbs-area clearfix">
                <h4 class="page-title pull-left">{{ $menuItem->title }}</h4>
                <ul class="breadcrumbs pull-left">
                    <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li><span>{{ $menuItem->title }}</span></li>
                </ul>
            </div>
        </div>
        <div class="col-sm-6 clearfix">
            @include('backend.layouts.partials.logout')
        </div>
    </div>
</div>

<div class="main-content-inner modern-dashboard">
    <section class="account-form-card dynamic-page-content">
        <h2>{{ $menuItem->title }}</h2>
        @if ($menuItem->content)
            {!! nl2br(e($menuItem->content)) !!}
        @else
            <p class="text-muted">No content has been added to this page yet.</p>
        @endif
    </section>
</div>
@endsection
