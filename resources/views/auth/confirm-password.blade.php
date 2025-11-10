<x-guest-layout>
    <p class="text-muted mb-3">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </p>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" />
        </div>

        <div class="d-flex justify-content-end">
            <button class="btn btn-primary">{{ __('Confirm') }}</button>
        </div>
    </form>
</x-guest-layout>
