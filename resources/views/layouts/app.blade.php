<!DOCTYPE html> 
<html lang="en"> 
    <head> 
        <meta charset="UTF-8"> 
        <title>@yield('title','Anouar GYM')</title> 
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> 
        <style> 
        html, 
        body { height: 100%; } 
        body { display: flex; flex-direction: column; } 
        .content { flex: 1 0 auto; } 
        footer { flex-shrink: 0;
                transition: all 0.3s ease; 
                box-shadow: 0 -3px 10px rgba(0,0,0,0.2); }
        
        </style> 
        
    </head> 
        <body class="bg-light"> <!-- Navbar --> <!-- Navbar --> 
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4"> 
                <div class="container"> 
                    <a class="navbar-brand fw-bold" href="{{ route('home') }}">🏋️‍♂️ Gestionnaire Gym </a> 
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"> 
                        <span class="navbar-toggler-icon"></span> 
                    </button> 
                    <div class="collapse navbar-collapse" id="navbarNav"> 
                       <ul class="navbar-nav ms-auto">

    {{-- إذا كان admin داخل --}}
    @if(Auth::guard('web')->check())

        <p class="text-white mt-2 me-3">Bonjour, {{ auth()->user()->name }}</p>

        {{-- روابط admin --}}
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">📊 Statistiques</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.members.index') }}" class="nav-link">Membres</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('offres.index') }}" class="nav-link">Offers</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('competitions.index') }}" class="nav-link">Compétitions</a>
        </li>

        {{-- logout admin --}}
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger ms-3">Déconnexion</button>
        </form>

    {{-- إذا كان member داخل --}}
    @elseif(Auth::guard('member')->check())

        <p class="text-white mt-2 me-3">
            Bonjour, {{ Auth::guard('member')->user()->name }}
        </p>

        {{-- صفحة member --}}
        <li class="nav-item">
            <a href="{{ route('members.show') }}" class="btn btn-success me-2">
                Mon Espace
            </a>
        </li>

        {{-- logout member --}}
        <form method="POST" action="{{ route('members.logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger">Déconnexion</button>
        </form>

    {{-- إذا ما داخل حتى واحد --}}
    @else

        <li class="nav-item me-2">
            <a href="{{ route('login') }}" class="btn btn-primary">Espace Admin</a>
        </li>

        <li class="nav-item me-2">
            <a href="{{ route('members.login') }}" class="btn btn-warning">Espace Membre</a>
        </li>

    @endif

</ul>


                         </div> 
                        </div> 
                    </nav> <!-- Page Content --> <div class="container content mb-5"> @yield('content') 

                        </div> <!-- Footer --> 
                        <footer class="bg-dark text-white text-center py-3">
    <small>
        © {{ date('Y') }} Gym Manager developper by 
        <a href="https://bilal-boulanouar.vercel.app/" target="_blank" style="color: inherit; text-decoration: none;">
            Boulanouar Bilal
        </a>
    </small>
</footer>

                     </footer> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
                    </body> 
                    </html>