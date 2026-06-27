@extends('layouts.app')

@section('title', 'Panel de Cocina')

@section('content')
<style>
    .kitchen-page {
        min-height: calc(100vh - 75px);
        background: #090909;
        color: #fff;
        padding: 34px 40px;
        box-sizing: border-box;
    }

    .kitchen-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
        margin-bottom: 30px;
    }

    .kitchen-eyebrow {
        color: #ef1f27;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .kitchen-title {
        margin: 0;
        font-size: 42px;
        line-height: 1.1;
        font-weight: 950;
    }

    .kitchen-subtitle {
        margin: 10px 0 0;
        color: #aeb4bf;
        font-size: 18px;
    }

    .kitchen-summary {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .summary-pill {
        min-width: 118px;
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

    .order-card.is-urgent {
        border-color: rgba(239, 31, 39, .8);
        box-shadow: 0 24px 55px rgba(239, 31, 39, .12);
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
        font-size: 26px;
        font-weight: 950;
        margin: 0;
    }

    .order-status {
        margin-top: 8px;
        color: #ff4a4f;
        font-weight: 900;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
    }

    .order-time {
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(239, 31, 39, .14);
        color: #ff4a4f;
        font-weight: 900;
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

    .order-note {
        border-left: 3px solid #ef1f27;
        padding: 10px 12px;
        background: rgba(239, 31, 39, .08);
        color: #f1f1f1;
        margin-bottom: 18px;
        border-radius: 0 10px 10px 0;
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

    .kitchen-form {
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

    .empty-kitchen {
        border: 1px solid #2a2a2a;
        background: #121212;
        border-radius: 16px;
        padding: 34px;
        color: #aeb4bf;
        font-size: 18px;
    }

    @media (max-width: 700px) {
        .kitchen-page {
            padding: 26px 18px;
        }

        .kitchen-header {
            flex-direction: column;
        }

        .kitchen-title {
            font-size: 34px;
        }

        .order-meta {
            grid-template-columns: 1fr;
        }

        .kitchen-form {
            flex-direction: column;
        }
    }
</style>

<div class="kitchen-page">
    <div class="kitchen-header">
        <div>
            <div class="kitchen-eyebrow">Panel operativo</div>
            <h1 class="kitchen-title">Panel de Cocina</h1>
            <p class="kitchen-subtitle">Pedidos activos que requieren atención.</p>
        </div>

        <div class="kitchen-summary">
            <div class="summary-pill">
                <div class="summary-label">Activos</div>
                <div class="summary-value">{{ $orders->count() ?? 0 }}</div>
            </div>

            <div class="summary-pill">
                <div class="summary-label">En cocina</div>
                <div class="summary-value">{{ $orders->where('status', 'preparing')->count() ?? 0 }}</div>
            </div>
        </div>
    </div>

    @if(($orders ?? collect())->count())
        <div class="orders-grid">
            @foreach($orders as $order)
                <article class="order-card {{ $loop->first ? 'is-urgent' : '' }}">
                    <div class="order-top">
                        <div>
                            <h2 class="order-number">Pedido #{{ $order->id }}</h2>
                            <div class="order-status">
                                {{ $order->status ?? $order->estado ?? 'En cocina' }}
                            </div>
                        </div>

                        <div class="order-time">
                            {{ optional($order->created_at)->diffForHumans(null, true) ?? 'Nuevo' }}
                        </div>
                    </div>

                    <div class="order-body">
                        <div class="order-meta">
                            <div class="meta-box">
                                <div class="meta-label">Cliente</div>
                                <div class="meta-value">
                                    {{ $order->client->name ?? 'Cliente' }}
                                </div>
                            </div>

                            <div class="meta-box">
                                <div class="meta-label">Platos</div>
                                <div class="meta-value">
                                    {{ $order->items->sum('quantity') ?? $order->items->sum('cantidad') ?? 0 }}
                                </div>
                            </div>
                        </div>

                        @if(!empty($order->notes) || !empty($order->nota))
                            <div class="order-note">
                                <strong>Nota:</strong> {{ $order->notes ?? $order->nota }}
                            </div>
                        @endif

                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Plato</th>
                                    <th>Cantidad</th>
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

                        <form method="POST" action="{{ route('kitchen.update-status', $order) }}" class="kitchen-form">
                            @csrf
                            @method('PATCH')

                            <select name="status" class="status-select">
                                <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmado</option>
                                <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>En preparación</option>
                                <option value="ready" {{ $order->status === 'ready' ? 'selected' : '' }}>Listo</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                            </select>

                            <button type="submit" class="update-btn">Actualizar</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="empty-kitchen">
            No hay pedidos activos en cocina.
        </div>
    @endif
</div>
@endsection