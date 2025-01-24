<x-guest-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gebruiker bijwerking') }}
        </h2>
    </x-slot>

    <div class="container mt-3">
        <a href="{{ route('gebruikers.index') }}" class="btn btn-black mb-3">&larr; Terug</a>
        <div class="card bg-black text-light shadow-sm">
            <div class="card-body">
                <h4 class="mb-4">Gebruiker Bijwerken</h4>
                <form action="{{ route('gebruikers.update', $gebruiker->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Naam</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $gebruiker->name }}" placeholder="Voer de naam in">
                        @error('name')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ $gebruiker->email }}" placeholder="Voer het emailadres in">
                        @error('email')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Bijwerken
                    </button>
                </form>
            </div>
        </div>
    </div>

</x-guest-layout>
