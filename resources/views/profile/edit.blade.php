<x-app-layout>
    @section('title')
        {{ __('Profile') }}
    @endsection

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>
    </div>
</x-app-layout>
