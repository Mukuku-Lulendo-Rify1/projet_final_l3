<!DOCTYPE html>
<html>
<head>
    <title>Medicenter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/superhero/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">Medicenter</a>

        <div>
            <a href="/" class="text-white me-2">Accueil</a>
            <a href="/rendezvous" class="text-white me-2">Rendez-vous</a>
            <a href="/services" class="text-white me-2">Services</a>
           
              @if(session('role') == 'admin')

    <a href="/dashboard/admin">
        Dashboard
    </a>

@elseif(session('role') == 'medecin')

    <a href="/dashboard/medecin">
        Dashboard
    </a>

@elseif(session('role') == 'patient')

    <a href="/dashboard/patient">
        Dashboard
    </a>

@endif
        </div>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>