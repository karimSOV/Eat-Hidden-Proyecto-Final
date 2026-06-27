@extends('layouts.app')

@section('title', 'Restaurantes')

@section('content')
<style>
    .restaurants-page {
        min-height: calc(100vh - 75px);
        background: #090909;
        color: #fff;
        padding: 34px 40px;
        box-sizing: border-box;
    }

    .restaurants-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
        margin-bottom: 30px;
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
        margin: 10px 0 0;
        color: #aeb4bf;
        font-size: 18px;
    }

    .restaurants-summary {
        min-width: 130px;
        padding: 14px 16px;
        border: 1px solid #2a2a2a;
        border-radius: 14px;
        background: #121212;
    }

    .summary-label {
        color: #9fa6b2;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 800;
    }

    .summary-value {
        margin-top: 6px;
        font-size: 28px;
        font-weight: 950;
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

    .restaurant-media {
        height: 118px;
        background:
            linear-gradient(135deg, rgba(239, 31, 39, .28), rgba(18, 18, 18, .96)),
            #181818;
        display: flex;
        align-items: center;
        padding: 0 24px;
        box-sizing: border-box;
    }

    .restaurant-icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: #ef1f27;
        display: grid;
        place-items: center;
        font-size: 30px;
        box-shadow: 0 18px 40px rgba(239, 31, 39, .24);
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
        margin: 12px 0 18px;
        color: #c4c8cf;
        font-size: 16px;
        line-height: 1.45;
    }

    .restaurant-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
    }

    .dish-count {
        color: #aeb4bf;
        font-size: 15px;
        font-weight: 800;
    }

    .menu-btn {
        min-height: 40px;
        padding: 0 15px;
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
        min-height: 330px;
        border: 1px solid #2a2a2a;
        background: #121212;
        border-radius: 16px;
        display: grid;
        place-items: center;
        text-align: center;
        padding: 34px;
    }

    .empty-icon {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        background: rgba(239, 31, 39, .14);
        color: #ff4a4f;
        display: grid;
        place-items: center;
        font-size: 30px;
        margin: 0 auto 18px;
    }

    .empty-title {
        margin: 0;
        font-size: 26px;
        font-weight: 950;
    }

    .empty-text {
        margin: 10px auto 0;
        max-width: 430px;
        color: #aeb4bf;
        font-size: 17px;
        line-height: 1.45;
    }

    @media (max-width: 700px) {
        .restaurants-page {
            padding: 26px 18px;
        }

        .restaurants-header {
            flex-direction: column;
        }

        .restaurants-title {
            font-size: 34px;
        }

        .restaurants-summary {
            width: 100%;
            box-sizing: border-box;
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
    <div class="restaurants-header">
        <div>
            <div class="restaurants-eyebrow">Menú</div>
            <h1 class="restaurants-title">Nuestros Restaurantes</h1>
            <p class="restaurants-subtitle">Elige una dark kitchen y explora su menú.</p>
        </div>

        <div class="restaurants-summary">
            <div class="summary-label">Disponibles</div>
            <div class="summary-value">{{ ($restaurants ?? collect())->count() }}</div>
        </div>
    </div>

    @if(($restaurants ?? collect())->count())
        <div class="restaurants-grid">
            @foreach($restaurants as $restaurant)
                <article class="restaurant-card">
                    <div class="restaurant-media">
                        <div class="restaurant-icon">🍽️</div>
                    </div>

                    <div class="restaurant-body">
                        <h2 class="restaurant-name">
                            {{ $restaurant->name ?? $restaurant->nombre ?? 'Restaurante' }}
                        </h2>

                        <p class="restaurant-description">
                            {{ $restaurant->description ?? $restaurant->descripcion ?? 'Dark kitchen especializada en platos preparados al momento.' }}
                        </p>

                        <div class="restaurant-footer">
                            <div class="dish-count">
                                {{ $restaurant->dishes_count ?? ($restaurant->dishes->count() ?? 0) }} platos
                            </div>

                            <a href="{{ route('orders.menu', $restaurant) }}" class="menu-btn">
                                Ver menú
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-restaurants">
            <div>
                <div class="empty-icon">🍽️</div>
                <h2 class="empty-title">No hay restaurantes disponibles</h2>
                <p class="empty-text">
                    Cuando se registren restaurantes activos, aparecerán aquí para iniciar un pedido.
                </p>
            </div>
        </div>
    @endif
</div>
@endsection