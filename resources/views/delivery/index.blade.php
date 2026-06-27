@extends('layouts.app')

@section('title', 'Panel de Entregas')

@section('content')
<style>
    .delivery-page {
        min-height: calc(100vh - 75px);
        background: #090909;
        color: #fff;
        padding: 34px 40px;
        box-sizing: border-box;
    }

    .delivery-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
        margin-bottom: 30px;
    }

    .delivery-eyebrow {
        color: #ef1f27;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .delivery-title {
        margin: 0;
        font-size: 42px;
        line-height: 1.1;
        font-weight: 950;
    }

    .delivery-subtitle {
        margin: 10px 0 0;
        color: #aeb4bf;
        font-size: 18px;
    }

    .delivery-summary {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .summary-pill {
        min-width: 128px;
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

    .delivery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
        gap: 20px;
    }

    .delivery-card {
        background: #121212;
        border: 1px solid #2a2a2a;
        border-radius: 16px;
        overflow: hidden;
    }

    .delivery-card.is-ready {
        border-color: rgba(239, 31, 39, .8);
        box-shadow: 0 24px 55px rgba(239, 31, 39, .12);
    }

    .delivery-top {
        padding: 22px 24px;
        border-bottom: 1px solid #242424;
        display: flex;
        justify-content: space-between;
        gap: 18px;
        align-items: flex-start;
    }

    .delivery-number {
        margin: 0;
        font-size: 25px;
        font-weight: 950;
    }

    .delivery-status {
        margin-top: 8px;
        color: #ff4a4f;
        font-weight: 900;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
    }

    .delivery-tag {
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(239, 31, 39, .14);
        color: #ff4a4f;
        font-weight: 900;
        white-space: nowrap;
    }

    .delivery-body {
        padding: 22px 24px 24px;
    }

    .delivery-meta {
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

    .delivery-address {
        border-left: 3px solid #ef1f27;
        padding: 10px 12px;
        background: rgba(239, 31, 39, .08);
        color: #f1f1f1;
        margin-bottom: 18px;
        border-radius: 0 10px 10px 0;
        line-height: 1.45;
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

    .delivery-form {
        display: flex;
        gap: 10px;
    }

    .status-select {
        flex: 1;
        min-height: 42px;
        border-radius: 11px;
        border: 1px solid #333;
        background: #181818;
        color: #fff;
        padding: 0 12px;
        font-weight: 800;
    }

    .update-btn {
        min-height: 42px;
        border: 0;
        border-radius: 11px;
        background: #ef1f27;
        color: #fff;
        padding: 0 18px;
        font-weight: 950;
        cursor: pointer;
    }

    .empty-delivery {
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
        max-width: 460px;
        color: #aeb4bf;
        font-size: 17px;
        line-height: 1.45;
    }

    @media (max-width: 700px) {
        .delivery-page {
            padding: 26px 18px;
        }

        .delivery-header {
            flex-direction: column;
        }

        .delivery-title {
            font-size: 34px;
        }

        .delivery-meta {
            grid-template-columns: 1fr;
        }

        .delivery-form {
            flex-direction: column;
        }
    }
</style>

<div class="delivery-page">
    <div class="delivery-header">
        <div>
            <div class="delivery-eyebrow">Reparto</div>
            <h1 class="delivery-title">Panel de Entregas</h1>
            <p class="delivery-subtitle">Gestiona pedidos listos para recoger y entregas en camino.</p>
        </div>

        <div class="delivery-summary">
            <div class="summary-pill">
                <div class="summary-label">Pendientes</div>
                <div class="summary-value">{{ $orders->count() ?? 0 }}</div>
            </div>

            <div class="summary-pill">
                <div class="summary-label">En camino</div>
                <div class="summary-value">{{ $orders->where('status', 'delivering')->count() ?? 0 }}</div>
            </div>
        </div>
    </div>

    @if(($orders ?? collect())->count())
        <div class="delivery-grid">
            @foreach($orders as $order)
                <article class="delivery-card {{ $loop->first ? 'is-ready' : '' }}">
                    <div class="delivery-top">
                        <div>
                            <h2 class="delivery-number">Pedido #{{ $order->id }}</h2>
                            <div class="delivery-status">
                                {{ $order->status ?? $order->estado ?? 'Listo para recoger' }}
                            </div>
                        </div>

                        <div class="delivery-tag">
                            {{ optional($order->created_at)->diffForHumans(null, true) ?? 'Nuevo' }}
                        </div>
                    </div>

                    <div class="delivery-body">
                        <div class="delivery-meta">
                            <div class="meta-box">
                                <div class="meta-label">Cliente</div>
                                <div class="meta-value">
                                    {{ $order->client->name ?? 'Cliente' }}
                                </div>
                            </div>

                            <div class="meta-box">
                                <div class="meta-label">Total</div>
                                <div class="meta-value">
                                    S/ {{ number_format($order->total ?? 0, 2) }}
                                </div>
                            </div>
                        </div>

                        <div class="delivery-address">
                            <strong>Dirección:</strong>
                            {{ $order->delivery_address ?? 'Dirección pendiente' }}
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

                        <form method="POST" action="{{ route('delivery.update-status', $order) }}">
                            @csrf
                            @method('PATCH')

                            <select name="status">
                                <option value="delivering" {{ $order->status === 'delivering' ? 'selected' : '' }}>
                                    En camino
                                </option>

                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>
                                    Entregado
                                </option>
                            </select>

                            <button type="submit">Actualizar</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-delivery">
            <div>
                <div class="empty-icon">🚴</div>
                <h2 class="empty-title">No hay entregas pendientes</h2>
                <p class="empty-text">
                    Cuando cocina marque un pedido como listo, aparecerá aquí para gestionar su despacho.
                </p>
            </div>
        </div>
    @endif
</div>
@endsection