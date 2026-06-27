@extends('layouts.app')

@section('title', 'Menú')

@section('content')
<style>
    .restaurants-page {
        min-height: calc(100vh - 75px);
        background: #090909;
        color: #fff;
        padding: 34px 40px;
        box-sizing: border-box;
    }

    .restaurants-eyebrow {
        color: #ef1f27;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .restaurants-title {
        margin: 0;
        font-size: 42px;
        line-height: 1.1;
        font-weight: 950;
    }

    .restaurants-subtitle {
        margin: 10px 0 30px;
        color: #aeb4bf;
        font-size: 18px;
    }

    .restaurants-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
        gap: 20px;
    }

    .restaurant-card {
        background: #121212;
        border: 1px solid #2a2a2a;
        border-radius: 16px;
        overflow: hidden;
        transition: .2s ease;
    }

    .restaurant-card:hover {
        border-color: #ef1f27;
        transform: translateY(-2px);
        box-shadow: 0 24px 55px rgba(239, 31, 39, .12);
    }

    .restaurant-top {
        height: 110px;
        padding: 0 24px;
        background:
            linear-gradient(135deg, rgba(239, 31, 39, .28), rgba(18, 18, 18, .95)),
            #181818;
        display: flex;
        align-items: center;
    }

    .restaurant-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: #ef1f27;
        display: grid;
        place-items: center;
        font-size: 30px;
        box-shadow: 0 18px 40px rgba(239, 31, 39, .22);
    }

    .restaurant-body {
        padding: 22px 24px 24px;
    }

    .restaurant-name {
        margin: 0;
        font-size: 24px;
        font-weight: 950;
    }

    .restaurant-description {
        min-height: 48px;
        margin: 12px 0 18px;
        color: #c4c8cf;
        font-size: 16px;
        line-height: 1.45;
    }

    .restaurant-footer {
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

    .menu-btn {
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

    .menu-btn:hover {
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
        .restaurants-page {
            padding: 26px 18px;
        }

        .restaurants-title {
            font-size: 34px;
        }

        .restaurant-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .menu-btn {
            justify-content: center;
        }
    }
</style>

<div class="restaurants-page">
    <div class="restaurants-eyebrow">Menú</div>

    <h1 class="restaurants-title">Nuestros Restaurantes</h1>

    <p class="restaurants-subtitle">
        Elige una dark kitchen y explora su menú.
    </p>

    @forelse($restaurants as $restaurant)
        @if($loop->first)
            <div class="restaurants-grid">
        @endif

        <article class="restaurant-card">
            <div class="restaurant-top">
                <div class="restaurant-icon">🍽️</div>
            </div>

            <div class="restaurant-body">
                <h2 class="restaurant-name">{{ $restaurant->name }}</h2>

                <p class="restaurant-description">
                    {{ $restaurant->description ?: 'Dark kitchen disponible para recibir pedidos.' }}
                </p>

                <div class="restaurant-footer">
                    <div class="dish-count">
                        {{ $restaurant->dishes_count }} platos
                    </div>

                    <a href="{{ route('orders.menu', $restaurant) }}" class="menu-btn">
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