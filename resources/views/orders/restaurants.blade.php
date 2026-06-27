@extends('layouts.app')

@section('title', 'Nuevo pedido')

@section('content')
<style>
    .order-restaurants-page {
        min-height: calc(100vh - 75px);
        background: #090909;
        color: #fff;
        padding: 34px 40px;
        box-sizing: border-box;
    }

    .order-restaurants-eyebrow {
        color: #ef1f27;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .order-restaurants-title {
        margin: 0;
        font-size: 42px;
        line-height: 1.1;
        font-weight: 950;
    }

    .order-restaurants-subtitle {
        margin: 10px 0 30px;
        color: #aeb4bf;
        font-size: 18px;
    }

    .order-restaurants-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
        gap: 20px;
    }

    .order-restaurant-card {
        background: #121212;
        border: 1px solid #2a2a2a;
        border-radius: 16px;
        overflow: hidden;
        transition: .2s ease;
    }

    .order-restaurant-card:hover {
        border-color: #ef1f27;
        transform: translateY(-2px);
        box-shadow: 0 24px 55px rgba(239, 31, 39, .12);
    }

    .order-restaurant-top {
        height: 110px;
        padding: 0 24px;
        background:
            linear-gradient(135deg, rgba(239, 31, 39, .28), rgba(18, 18, 18, .95)),
            #181818;
        display: flex;
        align-items: center;
    }

    .order-restaurant-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: #ef1f27;
        display: grid;
        place-items: center;
        font-size: 30px;
        box-shadow: 0 18px 40px rgba(239, 31, 39, .22);
    }

    .order-restaurant-body {
        padding: 22px 24px 24px;
    }

    .order-restaurant-name {
        margin: 0;
        font-size: 24px;
        font-weight: 950;
    }

    .order-restaurant-description {
        min-height: 48px;
        margin: 12px 0 18px;
        color: #c4c8cf;
        font-size: 16px;
        line-height: 1.45;
    }

    .order-restaurant-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .dish-count {
        color: #aeb4bf;
        font-size: 15px;
        font-weight: 800;
    }

    .order-menu-btn {
        min-height: 40px;
        padding: 0 16px;
        border-radius: 11px;
        background: #ef1f27;
        color: #fff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        font-weight: 950;
        white-space: nowrap;
    }

    .order-menu-btn:hover {
        background: #ff3038;
    }

    .empty-restaurants {
        min-height: 300px;
        border: 1px solid #2a2a2a;
        background: #121212;
        border-radius: 16px;
        display: grid;
        place-items: center;
        text-align: center;
        padding: 34px;
    }

    .empty-title {
        margin: 0;
        font-size: 25px;
        font-weight: 950;
    }

    .empty-text {
        margin: 10px 0 0;
        color: #aeb4bf;
        font-size: 17px;
    }

    @media (max-width: 700px) {
        .order-restaurants-page {
            padding: 26px 18px;
        }

        .order-restaurants-title {
            font-size: 34px;
        }

        .order-restaurant-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .order-menu-btn {
            justify-content: center;
        }
    }
</style>

<div class="order-restaurants-page">
    <div class="order-restaurants-eyebrow">Nuevo pedido</div>

    <h1 class="order-restaurants-title">¿De dónde quieres pedir?</h1>

    <p class="order-restaurants-subtitle">
        Elige un restaurante para ver su menú.
    </p>

    @forelse($restaurants as $restaurant)
        @if($loop->first)
            <div class="order-restaurants-grid">
        @endif

        <article class="order-restaurant-card">
            <div class="order-restaurant-top">
                <div class="order-restaurant-icon">🍽️</div>
            </div>

            <div class="order-restaurant-body">
                <h2 class="order-restaurant-name">{{ $restaurant->name }}</h2>

                <p class="order-restaurant-description">
                    {{ $restaurant->description ?: 'Dark kitchen disponible para recibir pedidos.' }}
                </p>

                <div class="order-restaurant-footer">
                    <div class="dish-count">
                        {{ $restaurant->dishes_count }} platos disponibles
                    </div>

                    <a href="{{ route('orders.menu', $restaurant) }}" class="order-menu-btn">
                        Ver menú
                    </a>
                </div>
            </div>
        </article>

        @if($loop->last)
            </div>
        @endif
    @empty
        <div class="empty-restaurants">
            <div>
                <h2 class="empty-title">No hay restaurantes disponibles</h2>
                <p class="empty-text">Cuando actives restaurantes, aparecerán aquí.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection