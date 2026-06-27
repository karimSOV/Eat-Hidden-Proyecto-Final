@extends('layouts.app')

@section('title', 'Mis pedidos')

@section('content')
<style>
    .orders-page {
        min-height: calc(100vh - 75px);
        background: #090909;
        color: #fff;
        padding: 34px 40px;
        box-sizing: border-box;
    }

    .orders-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
        margin-bottom: 30px;
    }

    .orders-eyebrow {
        color: #ef1f27;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .orders-title {
        margin: 0;
        font-size: 42px;
        line-height: 1.1;
        font-weight: 950;
    }

    .orders-subtitle {
        margin: 10px 0 0;
        color: #aeb4bf;
        font-size: 18px;
    }

    .new-order-btn {
        min-height: 46px;
        padding: 0 18px;
        border-radius: 999px;
        background: #ef1f27;
        color: #fff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 15px;
        font-weight: 950;
        border: 1px solid #ef1f27;
        box-shadow: 0 18px 40px rgba(239, 31, 39, .18);
    }

    .new-order-btn:hover {
        background: #ff3038;
    }

    .orders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
        gap: 20px;
    }

    .order-card {
        background: #121212;
        border: 1px solid #2a2a2a;
        border-radius: 16px;
        overflow: hidden;
    }

    .order-top {
        padding: 22px 24px;
        border-bottom: 1px solid #242424;
        display: flex;
        justify-content: space-between;
        gap: 18px;
        align-items: flex-start;
    }

    .order-number {
        margin: 0;
        font-size: 25px;
        font-weight: 950;
    }

    .order-date {
        margin-top: 8px;
        color: #9fa6b2;
        font-size: 14px;
    }

    .order-status {
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(239, 31, 39, .14);
        color: #ff4a4f;
        font-size: 13px;
        font-weight: 950;
        text-transform: uppercase;
        letter-spacing: 1px;
        white-space: nowrap;
    }

    .order-body {
        padding: 22px 24px 24px;
    }

    .order-meta {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }

    .meta-box {
        background: #181818;
        border: 1px solid #262626;
        border-radius: 12px;
        padding: 12px;
    }

    .meta-label {
        color: #9fa6b2;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
    }

    .meta-value {
        margin-top: 5px;
        font-size: 17px;
        font-weight: 900;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .items-table th {
        color: #9fa6b2;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        text-align: left;
        padding: 10px 0;
        border-bottom: 1px solid #2a2a2a;
    }

    .items-table td {
        padding: 12px 0;
        border-bottom: 1px solid #202020;
        font-size: 16px;
    }

    .items-table td:last-child,
    .items-table th:last-child {
        text-align: right;
        font-weight: 900;
    }

    .order-actions {
        display: flex;
        justify-content: flex-end;
    }

    .detail-btn {
        min-height: 40px;
        padding: 0 15px;
        border-radius: 11px;
        border: 1px solid #333;
        background: #1a1a1a;
        color: #fff;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        font-weight: 900;
    }

    .detail-btn:hover {
        border-color: #ef1f27;
        color: #ff4a4f;
    }

    .empty-orders {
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
        margin: 10px auto 22px;
        max-width: 430px;
        color: #aeb4bf;
        font-size: 17px;
        line-height: 1.45;
    }

    @media (max-width: 700px) {
        .orders-page {
            padding: 26px 18px;
        }

        .orders-header {
            flex-direction: column;
        }

        .orders-title {
            font-size: 34px;
        }

        .order-meta {
            grid-template-columns: 1fr;
        }

        .new-order-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="orders-page">
    <div class="orders-header">
        <div>
            <div class="orders-eyebrow">Pedidos</div>
            <h1 class="orders-title">Mis pedidos</h1>
            <p class="orders-subtitle">Consulta tus pedidos activos y el estado de preparación.</p>
        </div>

        <a href="{{ route('orders.restaurants') }}" class="new-order-btn">
            <span>+</span>
            <span>Nuevo pedido</span>
        </a>
    </div>

    @if(($orders ?? collect())->count())
        <div class="orders-grid">
            @foreach($orders as $order)
                <article class="order-card">
                    <div class="order-top">
                        <div>
                            <h2 class="order-number">Pedido #{{ $order->id }}</h2>
                            <div class="order-date">
                                {{ optional($order->created_at)->format('d/m/Y H:i') ?? 'Fecha no disponible' }}
                            </div>
                        </div>

                        <div class="order-status">
                            {{ $order->status ?? $order->estado ?? 'Pendiente' }}
                        </div>
                    </div>

                    <div class="order-body">
                        <div class="order-meta">
                            <div class="meta-box">
                                <div class="meta-label">Restaurante</div>
                                <div class="meta-value">
                                    {{ $order->restaurant->name ?? $order->restaurant->nombre ?? 'Eat-Hidden' }}
                                </div>
                            </div>

                            <div class="meta-box">
                                <div class="meta-label">Total</div>
                                <div class="meta-value">
                                    S/ {{ number_format($order->total ?? 0, 2) }}
                                </div>
                            </div>
                        </div>

                        @if(isset($order->items) && $order->items->count())
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th>Plato</th>
                                        <th>Cant.</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>{{ $item->dish->name ?? $item->dish->nombre ?? $item->name ?? 'Plato' }}</td>
                                            <td>{{ $item->quantity ?? $item->cantidad ?? 1 }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif

                        <div class="order-actions">
                            <a href="{{ route('orders.show', $order) }}" class="detail-btn">
                                Ver detalle
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-orders">
            <div>
                <div class="empty-icon">🛒</div>
                <h2 class="empty-title">Aún no tienes pedidos</h2>
                <p class="empty-text">
                    Cuando registres un pedido, aparecerá aquí con su estado, total y detalle de platos.
                </p>

                <a href="{{ route('orders.restaurants') }}" class="new-order-btn">
                    <span>+</span>
                    <span>Hacer mi primer pedido</span>
                </a>
            </div>
        </div>
    @endif
</div>
@endsection