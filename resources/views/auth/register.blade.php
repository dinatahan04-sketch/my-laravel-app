@extends('layouts.app')

@section('content')

<style>
body {
    background: linear-gradient(135deg, #10b981 0%, #8b5cf6 50%, #059669 100%);
    min-height: 100vh;
    font-family: 'Inter', 'Segoe UI', sans-serif;
}

/* Container */
.container {
    padding-top: 90px;
}

/* Card */
.card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2);
    animation: fadeIn 0.6s ease;
}

/* Header */
.card-header {
    background: linear-gradient(135deg, #10b981 0%, #8b5cf6 50%, #059669 100%);
    color: #ffffff;
    font-weight: 700;
    font-size: 1.3rem;
    text-align: center;
    border-bottom: none;
    padding: 1.3rem;
}

/* Body */
.card-body {
    padding: 2.5rem;
    background-color: #ffffff;
}

/* Label */
.col-form-label {
    font-weight: 600;
    color: #374151;
}

/* Input */
.form-control {
    border-radius: 14px;
    border: 2px solid #e5e7eb;
    padding: 0.7rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.2);
}

/* Error Input */
.form-control.is-invalid {
    border-color: #ef4444;
}

.invalid-feedback {
    font-size: 0.85rem;
    font-weight: 500;
}

/* Button */
.btn-primary {
    background: linear-gradient(135deg, #10b981 0%, #8b5cf6 50%, #059669 100%);
    border: none;
    border-radius: 14px;
    padding: 0.65rem 2rem;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(34, 197, 94, 0.4);
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 35px rgba(34, 197, 94, 0.6);
}

/* Alignment Fix */
.text-md-end {
    text-align: left !important;
}

/* Animation */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Mobile */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }

    .container {
        padding-top: 60px;
    }
}
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
