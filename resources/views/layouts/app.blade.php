<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Enquetes') · Sistema de Enquetes</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=2">
    <link rel="icon" type="image/svg+xml" sizes="any" href="{{ asset('favicon.svg') }}">
    @if (request()->routeIs('register', 'password.*', 'verification.*'))
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    @endif
    <link rel="stylesheet" href="{{ asset('polls.css') }}">
</head>
<body>
    <a class="skip button" href="#conteudo">Pular para o conteúdo</a>
    <header class="topbar">
        <div class="wrap topbar-inner">
            <a class="brand" href="{{ route('polls.index') }}">
                <span class="brand-mark" aria-hidden="true"></span>
                Sistema de Enquetes
            </a>
            <nav class="nav-actions" aria-label="Menu principal">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a class="button button-quiet" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.*')) aria-current="page" @endif>Painel</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="button button-quiet">Sair</button>
                    </form>
                @else
                    <a class="button" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Entrar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="conteudo" class="wrap main" tabindex="-1">
        @if (session('success'))
            <p class="notice" role="status">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="notice notice-error" role="alert">{{ session('error') }}</p>
        @endif
        @yield('content')
    </main>

    <footer class="footer"><div class="wrap"><a class="text-link" href="{{ route('polls.index') }}">Enquetes públicas</a></div></footer>
    @stack('scripts')
</body>
</html>
