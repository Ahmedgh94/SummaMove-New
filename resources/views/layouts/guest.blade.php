

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Language" content="en">
    <title>{{ config('app.name', 'Laravel') }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
     <link href="https://cdn.datatables.net/v/dt/dt-2.1.8/datatables.min.css" rel="stylesheet">
     <link href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">

     <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

     <link href="{{ asset('css/app.css') }}" rel="stylesheet" />



</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" >Distributiecentrum Bart</a>
            <button class="navbar-toggler " type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon "></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link   @if (request()->routeIs('gebruikers.index') || request()->routeIs('gebruikers.show') || request()->routeIs('gebruikers.create')  ) active  @endif" href="{{ route('gebruikers.index') }}">Gebruikers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link   @if (request()->routeIs('oefeningen.index') || request()->routeIs('oefeningen.show') || request()->routeIs('oefeningen.create')  ) active  @endif"  href="{{ route('oefeningen.index') }}">Oefeningen</a>

                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if (request()->routeIs('prestaties.index') ) active  @endif"  href="{{ route('prestaties.index') }}">Prestaties</a>


                    </li>




                </ul>
            </div>
        </div>
    </nav>


    @isset($header)
    <div class="py-5 text-white hero bg-hero">
        <div class="container text-center">
            <h1 class="display-4"> {{ $header }} </h1>
            <p class="lead"></p>
        </div>
    </div>

    @endisset

    <main>
        {{ $slot }}
    </main>


<footer class="py-3 mt-5 text-center bg-light">
    <p class="mb-0">&copy; 2024 Your Company Name. All rights reserved.</p>
  </footer>

<script src="https://cdn.datatables.net/v/dt/dt-2.1.8/datatables.min.js"></script>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>





</body>
</html>
