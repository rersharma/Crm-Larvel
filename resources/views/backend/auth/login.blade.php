@extends('backend.auth.auth_master')

@section('auth_title')
    CRM by Pankaj Sharma
@endsection

@section('auth-content')
    <div class="login-area modern-login">
        <div class="modern-login-shell">
            <aside class="modern-login-brand">
                <div>
                    <div class="modern-brand-mark"><i class="fa fa-shield"></i></div>
                    <h1>CRM by Pankaj Sharma</h1>
                    <p>A secure workspace for managing customers, roles, permissions and administrators.</p>
                </div>
                <div class="modern-brand-features">
                    <span><i class="fa fa-check"></i> Role based access</span>
                    <span><i class="fa fa-check"></i> Secure login</span>
                </div>
            </aside>

            <section class="modern-login-card">
                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div class="login-form-head">
                        <h4>Welcome back</h4>
                        <p>Sign in with your email address or username.</p>
                    </div>
                    <div class="login-form-body">
                        @include('backend.layouts.partials.messages')
                        <div class="form-gp">
                            <label for="exampleInputEmail1">Email address or Username</label>
                            <input type="text" id="exampleInputEmail1" name="email" value="{{ old('email', $email) }}">
                            <i class="ti-email"></i>
                            <div class="text-danger"></div>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-gp">
                            <label for="exampleInputPassword1">Password</label>
                            <input type="password" id="exampleInputPassword1" name="password" value="{{ $password }}">
                            <i class="ti-lock"></i>
                            <div class="text-danger"></div>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="row mb-4 rmber-area">
                            <div class="col-6">
                                <div class="custom-control custom-checkbox mr-sm-2">
                                    <input type="checkbox" class="custom-control-input" id="customControlAutosizing" name="remember">
                                    <label class="custom-control-label" for="customControlAutosizing">Remember Me</label>
                                </div>
                            </div>
                            {{-- <div class="col-6 text-right">
                                <a href="#">Forgot Password?</a>
                            </div> --}}
                        </div>
                        <div class="submit-btn-area">
                            <button id="form_submit" type="submit">Sign in to dashboard <i class="ti-arrow-right"></i></button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection