<x-guest-layout>
    @section('title', 'Masuk')

    <div class="text-center mb-4">
        <h4 class="text-uppercase mt-0">Selamat Datang, Silakan Masuk</h4>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                autocomplete="username" placeholder="Masukkan email" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required
                autocomplete="current-password" placeholder="Masukkan password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="mb-3">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label class="form-check-label" for="remember_me">{{ __('Remember me') }}</label>
            </div>
        </div>

        <div class="d-grid mb-3">
            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <div class="row mt-3">
        <div class="col-12 text-center">
            @if (Route::has('password.request'))
                <p class="text-muted mb-1">
                    <a href="{{ route('password.request') }}" class="text-muted ms-1">
                        <i class="fe-lock me-1"></i>{{ __('Lupa Password? Klik disini!') }}
                    </a>
                </p>
            @endif
            <p class="text-muted">Belum punya akun?
                <a href="{{ route('register') }}" class="text-primary fw-medium ms-1">Daftar</a>
            </p>
        </div>
    </div>
</x-guest-layout>
