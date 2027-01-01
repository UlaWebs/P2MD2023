<x-guest-layout>
    @section('title', 'Konfirmasi Password')

    <div class="text-center mb-4">
        <h4 class="text-uppercase mt-0">Konfirmasi Password</h4>
        <p class="text-muted mb-0">
            {{ __('Ini adalah area aman. Silakan konfirmasi password Anda sebelum melanjutkan.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required
                autocomplete="current-password" placeholder="Masukkan password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="d-grid mb-3">
            <x-primary-button>
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
