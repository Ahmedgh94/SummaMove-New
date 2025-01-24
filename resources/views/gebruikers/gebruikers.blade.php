<x-guest-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gebruikers') }}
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
                    <h3 class="text-secondary">Overzicht van Gebruikers</h3>
                    <a href="{{ route('gebruikers.create') }}" class="btn btn-success btn-sm">Nieuwe Gebruiker Aanmaken</a>
                </div>

                <div class="table-responsive shadow-lg rounded bg-white p-4">
                    <table class="table table-bordered table-hover table-striped align-middle w-100 table-dark">
                        <thead class="bg-secondary text-white">
                            <tr>
                                <th>Gebruiker ID</th>
                                <th>Naam</th>
                                <th>Email</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($gebruikers->count() == 0)
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Geen Gebruikers gevonden</td>
                                </tr>
                            @else
                                @foreach ($gebruikers as $gebruiker)
                                    <tr>
                                        <td>{{ $gebruiker->id }}</td>
                                        <td>{{ $gebruiker->name }}</td>
                                        <td>{{ $gebruiker->email }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('gebruikers.edit', $gebruiker->id) }}" class="btn btn-primary btn-sm me-2">Bewerken</a>
                                            <a href="{{ route('gebruikers.show', $gebruiker->id) }}" class="btn btn-info btn-sm me-2">Inzien</a>
                                            <form action="{{ route('gebruikers.destroy', $gebruiker->id) }}" method="POST" class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Verwijderen</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-center">
                                    {{ $gebruikers->links('pagination::bootstrap-5') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>
