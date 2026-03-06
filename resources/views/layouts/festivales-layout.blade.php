<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') - TicketApp</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background-color: #0a0a0a; color: white; margin: 0; }
        
        /* Navegación uniforme */
        nav { background: #111; padding: 20px 50px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; }
        .logo { font-size: 1.5em; font-weight: 900; color: #fff; text-decoration: none; letter-spacing: 2px; }
        .logo span { color: #e50914; }
        .nav-links a { color: #ccc; text-decoration: none; margin-left: 20px; font-weight: 700; font-size: 0.9em; text-transform: uppercase; transition: color 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: #fff; }

        /* Cabecera de la sección */
        .section-header {
            padding: 60px 20px;
            text-align: center;
            background: linear-gradient(45deg, #1a1a1a, #0a0a0a);
            border-bottom: 1px solid #222;
        }
        .section-header h1 { font-size: 3rem; font-weight: 900; text-transform: uppercase; margin: 0; letter-spacing: -1px; color: #e50914;}

        /* Contenedor y Grid de Eventos */
        .container { padding: 50px 5vw; max-width: 1400px; margin: 0 auto; }
        .events-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 40px; }
    </style>
</head>
<body>
    <nav>
        <a href="/" class="logo">TICKET<span>APP</span></a>
        <div class="nav-links">
            <a href="{{ route('festivales.index') }}" class="active">Festivales</a>
            <a href="{{ route('giras.index') }}">Giras</a>
            <a href="{{ route('locales.index') }}">Locales</a>
        </div>
    </nav>

    <header class="section-header">
        <h1>@yield('cabecera')</h1>
    </header>

    <main class="container">
        {{-- Aquí se inyectará el contenido de secciones/festivales.blade.php --}}
        @yield('contenido')
    </main>
</body>
</html>