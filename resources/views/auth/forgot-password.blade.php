<x-guest-layout>
    <p class="text-muted mb-3">
        {{ __('Forgot your password? No problem. Provide your email and we will send a reset link.') }}
    </p>

    @if (session('status'))
        <div class="alert alert-success mb-3" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-end">
            <button class="btn btn-primary">{{ __('Email Password Reset Link') }}</button>
        </div>
    </form>
</x-guest-layout>
