<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    <div class="row">
        <div class="col-lg-8 col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title mb-0">{{ $title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('perubahanmodal.show') }}" method="get">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="tgl" class="form-label">Per Tanggal <span class="text-danger">*</span></label>
                                    <input class="form-control @error('tgl') is-invalid @enderror" id="tgl"
                                        name="tgl" type="date" value="{{ old('tgl') }}">
                                    @error('tgl')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-file-search-outline me-1"></i> Tampilkan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
