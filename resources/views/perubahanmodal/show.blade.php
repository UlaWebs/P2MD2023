<x-app-layout>
    @section('title')
        {{ $title }}
    @endsection

    @push('styles')
        @include('layouts.partials.print-styles')
    @endpush

    @include('layouts.partials.report-toolbar', ['back' => route('perubahanmodal')])

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    @include('layouts.partials.report-header', [
                        'reportTitle' => $title,
                        'periode' => 'Per ' . \Carbon\Carbon::parse($tgl)->format('d M Y'),
                    ])

                    <table class="table table-sm mb-0" width="100%">
                        <tbody>
                            <tr>
                                <td>Modal Awal</td>
                                <td class="text-end">{{ number_format($nominal_modal_awal, 2, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Laba Bersih</td>
                                <td class="text-end">{{ number_format($labarugi, 2, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Pengambilan Modal</td>
                                <td class="text-end">{{ number_format($pengambilan_modal, 2, ',', '.') }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="table-light border-top border-2">
                                <th>Modal Akhir</th>
                                <th class="text-end">{{ number_format($saldo_akhir, 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
