
<x-guest-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($gebruiker->name .' info') }}
        </h2>
    </x-slot>


    <div class="container mt-3">
        <a href="{{ route('gebruikers.index') }}" class="btn btn-black mb-3">&larr; Terug</a>
        <div class="card bg-black text-light">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Gebruiker ID</h5>
                        <p>{{$gebruiker->id }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Naam</h5>
                        <p>{{ $gebruiker->name }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Email</h5>
                        <p>{{ $gebruiker->email}}</p>
                    </div>
                </div>


            </div>
        </div>
    </div>



</x-guest-layout>



