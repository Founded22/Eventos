<div class="event-card-ui">
    <div class="image-wrapper">
        <img src="{{ asset($evento['imagen']) }}" alt="{{ $evento['nombre'] }}">
        
        <div class="date-badge">
            <span class="icon">📅</span> {{ $evento['fecha'] }}
        </div>
    </div>
    
    <div class="card-info">
        <h3>{{ $evento['nombre'] }}</h3>
        <p>Entradas disponibles ahora</p>
        
        <button class="btn-buy">Buscar Boletos</button>
    </div>
</div>

{{-- Estilos encapsulados para el componente --}}
<style>
    .event-card-ui {
        background: #1a1a1a;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #333;
        display: flex;
        flex-direction: column;
    }
    .event-card-ui:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.8);
        border-color: #444;
    }
    
    .image-wrapper { position: relative; width: 100%; height: 250px; overflow: hidden; }
    .image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .event-card-ui:hover .image-wrapper img { transform: scale(1.08); } /* Efecto zoom al pasar el mouse */
    
    .date-badge {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 0.85em;
        font-weight: 700;
        color: #fff;
        border: 1px solid #444;
    }
    
    .card-info { padding: 25px 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
    .card-info h3 { margin: 0 0 10px 0; font-size: 1.4rem; font-weight: 900; line-height: 1.2; text-transform: uppercase;}
    .card-info p { color: #888; font-size: 0.9em; margin: 0 0 20px 0;}
    
    .btn-buy {
        width: 100%;
        padding: 15px;
        background: linear-gradient(90deg, #e50914, #b8060f); /* Gradiente Rojo */
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1em;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
    }
    .btn-buy:hover { background: linear-gradient(90deg, #ff0f1b, #e50914); transform: scale(1.02); }
</style>