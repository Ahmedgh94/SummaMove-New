<x-guest-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Oefening Bewerken') }}
        </h2>
    </x-slot>

    <div class="container mt-3">
        <a href="{{ route('oefeningen.index') }}" class="btn btn-black mb-3">&larr; Terug</a>
        <div class="card bg-black text-light shadow-sm">
            <div class="card-body">
                <h4 class="mb-4">Oefening Bewerken</h4>
                <form action="{{ route('oefeningen.update', $oefeningen->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="naam" class="form-label">Naam van de Oefening</label>
                        <input type="text" name="naam" id="naam" class="form-control" value="{{ old('naam', $oefeningen->naam) }}" placeholder="Voer de naam van de oefening in">
                        @error('naam')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categorie</label>
                        <select name="category_id" id="category_id" class="form-control bg-dark text-white">
                            <option value="">Geen categorie</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $oefeningen->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="beschrijving" class="form-label">Beschrijving</label>
                        <textarea name="beschrijving" id="beschrijving" class="form-control" rows="4" placeholder="Voer een beschrijving in">{{ old('beschrijving', $oefeningen->beschrijving) }}</textarea>
                        @error('beschrijving')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto URL (Optioneel)</label>
                        <input type="text" name="foto" id="foto" class="form-control" value="{{ old('foto', $oefeningen->foto) }}" placeholder="Voer de URL van de foto in">
                        @error('foto')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="image_file" class="form-label">Of upload een nieuwe afbeelding</label>
                        <input type="file" name="image_file" id="image_file" class="form-control">
                        @if($oefeningen->foto)
                            <div class="mt-2">
                                <p class="text-sm">Huidige afbeelding:</p>
                                <img src="{{ $oefeningen->foto }}" alt="{{ $oefeningen->naam }}" style="max-height: 100px;">
                            </div>
                        @endif
                        @error('image_file')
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
