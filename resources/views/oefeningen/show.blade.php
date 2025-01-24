<x-guest-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Oefening Details') }}
        </h2>
    </x-slot>

    <div class="container mt-3">
        <a href="{{ route('oefeningen.index') }}" class="btn btn-black mb-3">&larr; Terug</a>
        <div class="card bg-black text-light shadow-sm">
            <div class="card-body">
                <h4 class="mb-4">Oefening Details</h4>
                <div class="mb-3">
                    <label class="form-label">Naam van de Oefening:</label>
                    <p class="form-control bg-dark text-light">{{ $oefeningen->naam }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Beschrijving:</label>
                    <p class="form-control bg-dark text-light">{{ $oefeningen->beschrijving }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto:</label>
                    <div class="text-center">
                        <img src="{{ $oefeningen->foto }}" alt="Oefening Foto" class="img-fluid rounded shadow">
                    </div>
                </div>
                <a href="{{ route('oefeningen.edit', $oefeningen->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Bewerken
                </a>
            </div>
        </div>
    </div>

</x-guest-layout>
