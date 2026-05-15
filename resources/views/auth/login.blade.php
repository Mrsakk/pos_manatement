@extends('layouts.main')

@section('title', 'Login')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100" 
     style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);">
    <div class="card shadow-xl border-0 animate-fade-in" style="width: 440px; border-radius: 24px;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <div class="login-logo mb-3">
                    <i class="fas fa-cash-register"></i>
                </div>
                <h3 class="fw-bold mb-1" style="color: var(--dark);">Welcome Back</h3>
                <p class="text-muted">Sign in to your POS System</p>
            </div>
            
            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label class="form-label fw-semibold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0" style="border-color: var(--gray-200);">
                            <i class="fas fa-envelope" style="color: var(--gray-500);"></i>
                        </span>
                        <input type="email" name="email" class="form-control" required autofocus 
                               placeholder="Enter your email" style="border-color: var(--gray-200);">
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0" style="border-color: var(--gray-200);">
                            <i class="fas fa-lock" style="color: var(--gray-500);"></i>
                        </span>
                        <input type="password" name="password" class="form-control" required 
                               placeholder="Enter your password" style="border-color: var(--gray-200);">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-3 fw-semibold">
                    <i class="fas fa-sign-in-alt me-2"></i> Sign In
                </button>
            </form>
            
            <div class="text-center mt-4 pt-3 border-top" style="border-color: var(--gray-200) !important;">
                <div class="login-hint">
                    <i class="fas fa-info-circle me-1"></i>
                    <small class="text-muted">Demo Account:</small>
                    <code class="d-block mt-1" style="background: var(--gray-100); padding: 8px 16px; border-radius: 8px; font-size: 13px; color: var(--dark);">admin@pos.com / password</code>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.login-logo {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    border-radius: 24px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 12px 32px rgba(99, 102, 241, 0.4);
}

.login-logo i {
    font-size: 36px;
    color: #fff;
}

.input-group-text {
    border-radius: 12px 0 0 12px;
}

.form-control {
    border-radius: 0 12px 12px 0;
}

.shadow-xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}
</style>
@endsection
