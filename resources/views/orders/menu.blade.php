@extends('layouts.app')

@section('title', 'Menú — ' . $restaurant->name)

@section('content')
<style>
    .order-menu-page {
        min-height: calc(100vh - 75px);
        background: #090909;
        color: #fff;
        padding: 34px 40px;
        box-sizing: border-box;
    }

    .back-link {
        color: #ff4a4f;
        text-decoration: none;
        font-weight: 900;
        display: inline-flex;
        margin-bottom: 22px;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .order-menu-header {
        margin-bottom: 30px;
    }

    .order-menu-eyebrow {
        color: #ef1f27;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .order-menu-title {
        margin: 0;
        font-size: 42px;
        line-height: 1.1;
        font-weight: 950;
    }

    .order-menu-subtitle {
        margin: 10px 0 0;
        color: #aeb4bf;
        font-size: 18px;
        line-height: 1.45;
    }

    .order-menu-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 24px;
        align-items: start;
    }

    .category-block {
        margin-bottom: 32px;
    }

    .category-title {
        margin: 0 0 16px;
        font-size: 25px;
        font-weight: 950;
    }

    .dishes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(285px, 1fr));
        gap: 18px;
    }

    .dish-card,
    .cart-card {
        background: #121212;
        border: 1px solid #2a2a2a;
        border-radius: 16px;
    }

    .dish-card {
        padding: 22px;
        box-sizing: border-box;
    }

    .dish-name {
        margin: 0;
        font-size: 21px;
        font-weight: 950;
    }

    .dish-description {
        min-height: 44px;
        margin: 10px 0 18px;
        color: #c4c8cf;
        font-size: 15px;
        line-height: 1.45;
    }

    .dish-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .dish-price {
        color: #fff;
        font-size: 22px;
        font-weight: 950;
    }

    .qty-control {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #181818;
        border: 1px solid #2d2d2d;
        border-radius: 999px;
        padding: 6px;
    }

    .qty-btn {
        width: 31px;
        height: 31px;
        border: 0;
        border-radius: 999px;
        background: #242424;
        color: #fff;
        font-size: 18px;
        font-weight: 950;
        cursor: pointer;
    }

    .qty-btn:hover {
        background: #333;
    }

    .qty-btn.plus {
        background: #ef1f27;
    }

    .qty-btn.plus:hover {
        background: #ff3038;
    }

    .qty-number {
        min-width: 22px;
        text-align: center;
        font-weight: 950;
    }

    .cart-card {
        position: sticky;
        top: 95px;
        padding: 24px;
        box-sizing: border-box;
    }

    .cart-title {
        margin: 0 0 16px;
        font-size: 26px;
        font-weight: 950;
    }

    #cart-items {
        min-height: 60px;
        display: grid;
        gap: 10px;
        margin-bottom: 18px;
    }

    #cart-empty {
        color: #aeb4bf;
        font-size: 15px;
        margin: 0;
    }

    .cart-line {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #d7dbe1;
        font-size: 14px;
    }

    .cart-total-box {
        border-top: 1px solid #2a2a2a;
        padding-top: 16px;
        margin-bottom: 18px;
    }

    .cart-total-row {
        display: flex;
        justify-content: space-between;
        color: #fff;
        font-size: 21px;
        font-weight: 950;
    }

    .cash-note {
        margin: 6px 0 0;
        color: #aeb4bf;
        font-size: 12px;
    }

    .field-group {
        display: grid;
        gap: 12px;
        margin-bottom: 16px;
    }

    .field-label {
        display: block;
        color: #c4c8cf;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .field-input {
        width: 100%;
        border: 1px solid #333;
        border-radius: 11px;
        background: #181818;
        color: #fff;
        padding: 11px 12px;
        box-sizing: border-box;
        outline: none;
    }

    .field-input:focus {
        border-color: #ef1f27;
    }

    .submit-order-btn {
        width: 100%;
        min-height: 46px;
        border: 0;
        border-radius: 12px;
        background: #ef1f27;
        color: #fff;
        font-size: 15px;
        font-weight: 950;
        cursor: pointer;
    }

    .submit-order-btn:hover {
        background: #ff3038;
    }

    .submit-order-btn:disabled {
        background: #333;
        color: #8f8f8f;
        cursor: not-allowed;
    }

    .empty-menu {
        border: 1px solid #2a2a2a;
        background: #121212;
        border-radius: 16px;
        padding: 34px;
        color: #aeb4bf;
        font-size: 18px;
    }

    @media (max-width: 1000px) {
        .order-menu-layout {
            grid-template-columns: 1fr;
        }

        .cart-card {
            position: static;
        }
    }

    @media (max-width: 700px) {
        .order-menu-page {
            padding: 26px 18px;
        }

        .order-menu-title {
            font-size: 34px;
        }

        .dish-bottom {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="order-menu-page">
    <a href="{{ route('orders.restaurants') }}" class="back-link">← Volver a restaurantes</a>

    <div class="order-menu-header">
        <div class="order-menu-eyebrow">Carta</div>

        <h1 class="order-menu-title">{{ $restaurant->name }}</h1>

        @if($restaurant->description)
            <p class="order-menu-subtitle">{{ $restaurant->description }}</p>
        @else
            <p class="order-menu-subtitle">Elige tus platos y arma tu pedido.</p>
        @endif
    </div>

    @if($dishes->isEmpty())
        <div class="empty-menu">
            Este restaurante no tiene platos disponibles.
        </div>
    @else
        <form action="{{ route('orders.store') }}" method="POST" id="order-form">
            @csrf

            <div class="order-menu-layout">
                <div>
                    @foreach($dishes as $categoryName => $categoryDishes)
                        <section class="category-block">
                            <h2 class="category-title">{{ $categoryName ?? 'Sin categoría' }}</h2>

                            <div class="dishes-grid">
                                @foreach($categoryDishes as $dish)
                                    <article class="dish-card">
                                        <h3 class="dish-name">{{ $dish->name }}</h3>

                                        @if($dish->description)
                                            <p class="dish-description">{{ $dish->description }}</p>
                                        @else
                                            <p class="dish-description">Plato preparado al momento.</p>
                                        @endif

                                        <div class="dish-bottom">
                                            <div class="dish-price">
                                                S/ {{ number_format($dish->price, 2) }}
                                            </div>

                                            <div class="qty-control">
                                                <button type="button" onclick="changeQty({{ $dish->id }}, -1)" class="qty-btn">−</button>
                                                <span id="qty-{{ $dish->id }}" class="qty-number">0</span>
                                                <button type="button" onclick="changeQty({{ $dish->id }}, 1)" class="qty-btn plus">+</button>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>

                <aside class="cart-card">
                    <h2 class="cart-title">Tu pedido</h2>

                    <div id="cart-items">
                        <p id="cart-empty">Agrega platos para comenzar.</p>
                    </div>

                    <div class="cart-total-box">
                        <div class="cart-total-row">
                            <span>Total</span>
                            <span>S/ <span id="cart-total">0.00</span></span>
                        </div>

                        <p class="cash-note">Pago en efectivo al repartidor</p>
                    </div>

                    <div class="field-group">
                        <div>
                            <label class="field-label">Dirección de entrega *</label>
                            <input
                                type="text"
                                name="delivery_address"
                                required
                                value="{{ auth()->user()->address }}"
                                placeholder="Tu dirección completa"
                                class="field-input"
                            >
                        </div>

                        <div>
                            <label class="field-label">Notas (opcional)</label>
                            <textarea
                                name="notes"
                                rows="2"
                                placeholder="Sin cebolla, extra salsa..."
                                class="field-input"
                            ></textarea>
                        </div>
                    </div>

                    <div id="cart-inputs"></div>

                    <button type="submit" id="submit-btn" disabled class="submit-order-btn">
                        Realizar Pedido
                    </button>
                </aside>
            </div>
        </form>
    @endif
</div>

<script>
const prices = {
    @foreach($dishes->flatten() as $dish)
    {{ $dish->id }}: {{ $dish->price }},
    @endforeach
};

const names = {
    @foreach($dishes->flatten() as $dish)
    {{ $dish->id }}: "{{ addslashes($dish->name) }}",
    @endforeach
};

const quantities = {};

function changeQty(id, delta) {
    quantities[id] = Math.max(0, (quantities[id] || 0) + delta);
    document.getElementById('qty-' + id).textContent = quantities[id];
    updateCart();
}

function updateCart() {
    let total = 0;
    let html = '';
    let inputsHtml = '';
    let index = 0;

    for (const [id, qty] of Object.entries(quantities)) {
        if (qty > 0) {
            const subtotal = prices[id] * qty;
            total += subtotal;

            html += `<div class="cart-line">
                        <span>${names[id]} x${qty}</span>
                        <span>S/ ${subtotal.toFixed(2)}</span>
                     </div>`;

            inputsHtml += `<input type="hidden" name="items[${index}][dish_id]" value="${id}">
                           <input type="hidden" name="items[${index}][quantity]" value="${qty}">`;

            index++;
        }
    }

    const cartItems = document.getElementById('cart-items');

    if (html) {
        cartItems.innerHTML = html;
    } else {
        cartItems.innerHTML = '<p id="cart-empty">Agrega platos para comenzar.</p>';
    }

    document.getElementById('cart-inputs').innerHTML = inputsHtml;
    document.getElementById('cart-total').textContent = total.toFixed(2);
    document.getElementById('submit-btn').disabled = index === 0;
}
</script>
@endsection