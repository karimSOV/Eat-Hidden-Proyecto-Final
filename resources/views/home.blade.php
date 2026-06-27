@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<style>
    .home-page {
        min-height: calc(100vh - 75px);
        background: #090909;
        color: #fff;
        padding: 42px 40px;
        box-sizing: border-box;
    }

    .home-eyebrow {
        color: #ef1f27;
        font-size: 14px;
        font-weight: 900;
        letter-spacing: 5px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .home-title {
        margin: 0;
        font-size: 44px;
        line-height: 1.1;
        font-weight: 950;
    }

    .home-title span {
        color: #ef1f27;
    }

    .home-subtitle {
        margin: 14px 0 0;
        color: #aeb4bf;
        font-size: 21px;
    }

    .stats-grid,
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(180px, 1fr));
        gap: 20px;
    }

    .stats-grid {
        margin-top: 44px;
    }

    .stat-card,
    .quick-card,
    .recent-card {
        background: #121212;
        border: 1px solid #2a2a2a;
        border-radius: 14px;
    }

    .stat-card {
        min-height: 192px;
        padding: 26px;
        position: relative;
        box-sizing: border-box;
    }

    .stat-card.is-active {
        border-color: #d9232e;
        box-shadow: 0 28px 55px rgba(239, 31, 39, .17);
    }

    .stat-label {
        color: #aeb4bf;
        text-transform: uppercase;
        letter-spacing: 1.7px;
        font-size: 15px;
        line-height: 1.35;
        max-width: 120px;
    }

    .stat-value {
        margin-top: 14px;
        font-size: 39px;
        font-weight: 950;
        line-height: 1.08;
    }

    .stat-icon,
    .quick-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: #202020;
        display: grid;
        place-items: center;
        color: #fff;
        font-size: 25px;
        font-weight: 900;
    }

    .stat-icon {
        position: absolute;
        top: 25px;
        right: 24px;
    }

    .stat-card.is-active .stat-icon {
        background: #ef1f27;
    }

    .section-title {
        margin: 42px 0 22px;
        font-size: 25px;
        font-weight: 950;
    }

    .quick-card {
        min-height: 198px;
        padding: 25px;
        color: #fff;
        text-decoration: none;
        box-sizing: border-box;
        transition: .2s ease;
    }

    .quick-card:hover {
        border-color: #ef1f27;
        transform: translateY(-2px);
    }

    .quick-card h3 {
        margin: 24px 0 8px;
        font-size: 21px;
        font-weight: 950;
    }

    .quick-card p {
        margin: 0;
        color: #aeb4bf;
        font-size: 16px;
        line-height: 1.35;
    }

    .recent-card {
        overflow: hidden;
        margin-top: 22px;
    }

    .recent-row {
        display: grid;
        grid-template-columns: 1fr 1.4fr 1fr 1fr;
        gap: 16px;
        align-items: center;
        padding: 17px 22px;
        border-bottom: 1px solid #242424;
    }

    .recent-row:last-child {
        border-bottom: 0;
    }

    .recent-head {
        color: #9fa6b2;
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 1.3px;
    }

    .recent-code {
        font-weight: 950;
    }

    .recent-muted {
        color: #aeb4bf;
    }

    .status-badge {
        width: fit-content;
        padding: 7px 12px;
        border-radius: 999px;
        background: rgba(239, 31, 39, .14);
        color: #ff4a4f;
        font-size: 13px;
        font-weight: 900;
    }

    @media (max-width: 1050px) {
        .stats-grid,
        .quick-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 650px) {
        .home-page {
            padding: 28px 18px;
        }

        .home-title {
            font-size: 35px;
        }

        .stats-grid,
        .quick-grid {
            grid-template-columns: 1fr;
        }

        .recent-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="home-page">
    <div class="home-eyebrow">Bienvenido</div>

    <h1 class="home-title">
        Hola admin, tu cocina está <span>en línea.</span>
    </h1>

    <p class="home-subtitle">
        Esto es lo que está pasando ahora.
    </p>

    <div class="stats-grid">
        <div class="stat-card is-active">
            <div class="stat-label">Ingresos del día</div>
            <div class="stat-value">S/<br>{{ number_format($ingresosDia, 2) }}</div>
            <div class="stat-icon">$</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Pendientes</div>
            <div class="stat-value">{{ $pendientes }}</div>
            <div class="stat-icon">⏱</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Preparando</div>
            <div class="stat-value">{{ $preparando }}</div>
            <div class="stat-icon">♨</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Listos</div>
            <div class="stat-value">{{ $listos }}</div>
            <div class="stat-icon">↗</div>
        </div>
    </div>

    <h2 class="section-title">Accesos rápidos</h2>

    <div class="quick-grid">
        <a href="{{ route('menu') }}" class="quick-card">
            <div class="quick-icon">🍴</div>
            <h3>Abrir menú</h3>
            <p>Explora restaurantes y arma pedidos</p>
        </a>

        <a href="{{ route('orders.index') }}" class="quick-card">
            <div class="quick-icon">🛒</div>
            <h3>Pedidos</h3>
            <p>Revisa pedidos registrados</p>
        </a>

        <a href="{{ route('kitchen.index') }}" class="quick-card">
            <div class="quick-icon">♨</div>
            <h3>Cocina</h3>
            <p>Tablero de preparación</p>
        </a>

        <a href="{{ route('delivery.index') }}" class="quick-card">
            <div class="quick-icon">🚴</div>
            <h3>Delivery</h3>
            <p>Despacha pedidos listos</p>
        </a>
    </div>

    <h2 class="section-title">Pedidos recientes</h2>

    <div class="recent-card">
        <div class="recent-row recent-head">
            <div>Pedido</div>
            <div>Cliente</div>
            <div>Total</div>
            <div>Estado</div>
        </div>

        @forelse($pedidosRecientes as $pedido)
            <div class="recent-row">
                <div class="recent-code">#{{ $pedido->id }}</div>
                <div>{{ $pedido->client->name ?? 'Cliente' }}</div>
                <div class="recent-muted">S/ {{ number_format($pedido->total ?? 0, 2) }}</div>
                <div>
                    <span class="status-badge">{{ ucfirst($pedido->status ?? 'pendiente') }}</span>
                </div>
            </div>
        @empty
            <div class="recent-row">
                <div class="recent-muted">No hay pedidos recientes.</div>
                <div></div>
                <div></div>
                <div></div>
            </div>
        @endforelse
    </div>
</div>
@endsection