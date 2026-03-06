<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketApp - Los Mejores Eventos</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Montserrat', sans-serif; 
            background-color: #0a0a0a; /* Fondo ultra oscuro */
            color: #ffffff; 
            margin: 0; 
            overflow-x: hidden;
        }
        
        /* Menú de Navegación Transparente */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to bottom, rgba(0,0,0,0.9), transparent);
            z-index: 1000;
            box-sizing: border-box;
        }
        .logo { font-size: 1.8em; font-weight: 900; color: #fff; text-decoration: none; letter-spacing: 2px; }
        .logo span { color: #e50914; /* Rojo estilo ticket */ }
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 30px;
            font-weight: 700;
            font-size: 0.9em;
            text-transform: uppercase;
            transition: color 0.3s;
        }
        .nav-links a:hover { color: #e50914; }

        /* Banner Principal (Hero) */
        .hero {
            height: 100vh;
            /* Usamos una imagen de concierto de Unsplash de fondo */
            background: linear-gradient(to top, #0a0a0a 0%, rgba(0,0,0,0.4) 100%), url('https://images.unsplash.com/photo-1540039155732-d68f7607a602?q=80&w=2000&auto=format&fit=crop') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
        }
        .hero h1 { font-size: 4.5rem; font-weight: 900; margin-bottom: 10px; text-transform: uppercase; letter-spacing: -2px; text-shadow: 2px 4px 10px rgba(0,0,0,0.5); }
        .hero p { font-size: 1.5rem; font-weight: 400; color: #d2dae2; margin-bottom: 40px; }

        /* Contenedor de Categorías */
        .categories-section { padding: 80px 5vw; }
        .section-title { font-size: 2.5rem; font-weight: 900; margin-bottom: 40px; text-transform: uppercase; border-left: 5px solid #e50914; padding-left: 15px; }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        /* Tarjetas de Categorías */
        .category-card {
            height: 350px;
            border-radius: 12px;
            text-decoration: none;
            color: white;
            display: flex;
            align-items: flex-end;
            padding: 30px;
            position: relative;
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .category-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(229, 9, 20, 0.4); /* Resplandor rojo */
        }
        
        /* Capa oscura sobre las imágenes */
        .category-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, #000000 10%, transparent 80%);
            z-index: 1;
        }
        
        .category-card h2 { position: relative; z-index: 2; font-size: 2rem; margin: 0; font-weight: 900; text-transform: uppercase; }
        .category-card span { position: relative; z-index: 2; font-size: 1rem; color: #e50914; font-weight: 700; display: block; margin-top: 5px; opacity: 0; transform: translateY(10px); transition: all 0.3s; }
        .category-card:hover span { opacity: 1; transform: translateY(0); }

        /* Fondos específicos */
        .bg-festivales { background: url('https://images.unsplash.com/photo-1459749411175-04bf5292ceea?q=80&w=1000&auto=format&fit=crop') center/cover; }
        .bg-giras { background: url('https://images.unsplash.com/photo-1545128485-c400e7702796?q=80&w=1000&auto=format&fit=crop') center/cover; }
        .bg-locales { background: url('https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?q=80&w=1000&auto=format&fit=crop') center/cover; }
    </style>
</head>
<body>

    <nav>
        <a href="/" class="logo">TICKET<span>APP</span></a>
        <div class="nav-links">
            <a href="{{ route('festivales.index') }}">Festivales</a>
            <a href="{{ route('giras.index') }}">Giras</a>
            <a href="{{ route('locales.index') }}">Locales</a>
        </div>
    </nav>

    <header class="hero">
        <h1>Vive la Música</h1>
        <p>Los mejores conciertos y festivales a un clic de distancia.</p>
    </header>

    <main class="categories-section">
        <h2 class="section-title">Explora por Categoría</h2>
        
        <div class="grid">
            <a href="{{ route('festivales.index') }}" class="category-card bg-festivales">
                <div>
                    <h2>Festivales</h2>
                    <span>Ver cartelera →</span>
                </div>
            </a>
            
            <a href="{{ route('giras.index') }}" class="category-card bg-giras">
                <div>
                    <h2>Giras Internacionales</h2>
                    <span>Ver cartelera →</span>
                </div>
            </a>
            
            <a href="{{ route('locales.index') }}" class="category-card bg-locales">
                <div>
                    <h2>Eventos Locales</h2>
                    <span>Ver cartelera →</span>
                </div>
            </a>
        </div>
    </main>

</body>
</html>