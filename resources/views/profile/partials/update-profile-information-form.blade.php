<section>
    <div class="card-header">
        <h4 class="header-title mb-1">{{ __('Profile Information') }}</h4>
        <p class="text-muted mb-0">{{ __("Update your account's profile information and email address.") }}</p>
    </div>

    <div class="card-body">
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <i class="mdi mdi-check-all me-1"></i> {{ __('Saved.') }}
            </div>
        @endif

        <form method="post" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required
                            autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required
                            autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" />

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                            <div class="mt-2">
                                <p class="text-muted mb-1">
                                    {{ __('Your email address is unverified.') }}
                                    <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">
                                        {{ __('Click here to re-send the verification email.') }}
                                    </button>
                                </p>

                                @if (session('status') === 'verification-link-sent')
                                    <p class="text-success mb-0">
                                        {{ __('A new verification link has been sent to your email address.') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <x-primary-button>
                <i class="mdi mdi-content-save me-1"></i> {{ __('Save') }}
            </x-primary-button>
        </form>
    </div>
</section>
