<x-guest-layout>
    @section('title', 'Verifikasi Email')

    <div class="text-center mb-4">
        <h4 class="text-uppercase mt-0">Verifikasi Email</h4>
        <p class="text-muted mb-0">
            {{ __('Terima kasih telah mendaftar! Sebelum memulai, verifikasi alamat email Anda dengan mengklik tautan yang baru kami kirim. Jika belum menerima email, kami akan mengirim ulang dengan senang hati.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.') }}
        </div>
    @endif

    <div class="d-flex flex-column gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <div class="d-grid">
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <div class="d-grid">
                <button type="submit" class="btn btn-link text-muted">
                    {{ __('Log Out') }}
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
