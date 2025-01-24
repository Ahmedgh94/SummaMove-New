<x-guest-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Prestaties Overzicht') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="container-fluid mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="text-secondary">Prestaties</h3>
                </div>

                <div class="table-responsive shadow-lg rounded bg-white p-4">
                    <table class="table table-bordered table-hover table-striped align-middle w-100 table-dark">
                        <thead class="bg-secondary text-white">
                            <tr>
                                <th>Gebruiker</th>
                                <th>Oefening </th>
                                <th>Datum</th>
                                <th>Starttijd</th>
                                <th>Eindtijd</th>
                                <th>Aantal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($prestaties->count() == 0)
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Geen prestaties gevonden</td>
                                </tr>
                            @else
                                @foreach ($prestaties as $prestatie)
                                    <tr>
                                        <td>{{ $prestatie->gebruiker->name }}</td>
                                        <td>{{ $prestatie->oefening->naam }}</td>
                                        <td>{{ $prestatie->Datum }}</td>
                                        <td>{{ $prestatie->Starttijd }}</td>
                                        <td>{{ $prestatie->Eindtijd }}</td>
                                        <td>{{ $prestatie->aantal }}</td>
                                        
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7" class="text-center">
                                    {{ $prestaties->links() }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>

</x-guest-layout>
