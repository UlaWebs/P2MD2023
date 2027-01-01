<x-guest-layout>
    @section('title', 'Lupa Password')

    <div class="text-center mb-4">
        <h4 class="text-uppercase mt-0">Lupa Password</h4>
        <p class="text-muted mb-0">
            {{ __('Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                placeholder="Masukkan email" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="d-grid mb-3">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>

    <div class="row mt-3">
        <div class="col-12 text-center">
            <p class="text-muted">
                <a href="{{ route('login') }}" class="text-muted ms-1">
                    <i class="fe-arrow-left me-1"></i>Kembali ke halaman Masuk
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>
