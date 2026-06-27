@php
    use App\Models\Order;

    $sidebarKitchenCount = Order::whereIn('status', ['pending', 'confirmed', 'preparing'])->count();

    $sidebarDeliveryCount = Order::whereIn('status', ['ready', 'delivering'])->count();
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Eat Hidden')</title>

    <style>
        body {
            margin: 0;
            background: #090909;
            color: #fff;
            font-family: Inter, Arial, sans-serif;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
            background: #090909;
        }

        .admin-sidebar {
            width: 312px;
            min-height: 100vh;
            background: #111111;
            border-right: 1px solid #2a2a2a;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
        }

        .brand-box {
            height: 101px;
            padding: 0 13px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #262626;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: #ef1f27;
            display: grid;
            place-items: center;
            font-size: 23px;
        }

        .brand-title {
            color: #fff;
            font-size: 20px;
            font-weight: 900;
            line-height: 1;
        }

        .brand-subtitle {
            margin-top: 6px;
            color: #b9b9b9;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .sidebar-section-title {
            margin: 22px 13px 10px;
            color: #9fa6b2;
            font-size: 15px;
            font-weight: 800;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 0 10px;
        }

        .sidebar-link {
            position: relative;
            height: 40px;
            padding: 0 13px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-radius: 11px;
            color: #f4f4f4;
            text-decoration: none;
            font-size: 19px;
            font-weight: 800;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #242424;
        }

        .sidebar-link-icon {
            width: 20px;
            display: inline-flex;
            justify-content: center;
            font-size: 18px;
        }

        .sidebar-badge {
            margin-left: auto;
            width: 25px;
            height: 25px;
            border-radius: 999px;
            background: #ef1f27;
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 13px;
            font-weight: 900;
        }

        .sidebar-user {
            margin-top: auto;
            height: 64px;
            padding: 0 13px;
            border-top: 1px solid #262626;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            background: #202124;
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 14px;
            font-weight: 900;
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            font-size: 18px;
            font-weight: 900;
            color: #fff;
        }

        .user-status {
            margin-top: 2px;
            color: #b0b0b0;
            font-size: 12px;
        }

        .logout-btn {
            border: 0;
            background: transparent;
            color: #a7a7a7;
            font-size: 25px;
            cursor: pointer;
        }

        .admin-main {
            margin-left: 312px;
            width: calc(100% - 312px);
            min-height: 100vh;
            background: #090909;
        }

        .admin-topbar {
            height: 75px;
            border-bottom: 1px solid #2a2a2a;
            background: #111111;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            box-sizing: border-box;
        }

        .kitchen-status {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #9e9e9e;
            letter-spacing: 4px;
            font-size: 15px;
            font-weight: 700;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #178f46;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-pill {
            border: 1px solid #b51d24;
            color: #ff333b;
            border-radius: 999px;
            padding: 8px 13px;
            font-size: 14px;
            letter-spacing: 1.5px;
            font-weight: 800;
        }

        .topbar-date {
            color: #9e9e9e;
            font-size: 16px;
        }

        @media (max-width: 850px) {
            .admin-layout {
                flex-direction: column;
            }

            .admin-sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .admin-main {
                margin-left: 0;
                width: 100%;
            }

            .admin-topbar {
                padding: 0 18px;
            }
        }
        .sidebar-user {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 16px;
    border-top: 1px solid #242424;
}

.sidebar-user-profile {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #fff;
    text-decoration: none;
    min-width: 0;
}

.sidebar-user-profile:hover strong {
    color: #ef2229;
}

.sidebar-user-photo,
.sidebar-user-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
}

.sidebar-user-avatar {
    display: grid;
    place-items: center;
    background: #202126;
    color: #fff;
    font-weight: 800;
}

.sidebar-user strong {
    display: block;
    font-size: 18px;
    line-height: 1.1;
}

.sidebar-user span {
    display: block;
    color: #b6bac3;
    font-size: 13px;
    margin-top: 3px;
}

.sidebar-logout {
    border: 0;
    background: transparent;
    color: #b6bac3;
    font-size: 24px;
    cursor: pointer;
    padding: 4px;
}

.sidebar-logout:hover {
    color: #ef2229;
}
    </style>
</head>

<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="brand-box">
                <div class="brand-icon">🍔</div>

                <div>
                    <div class="brand-title">Eat Hidden</div>
                    <div class="brand-subtitle">DARK KITCHEN PERÚ</div>
                </div>
            </div>

            <div class="sidebar-section-title">Operaciones</div>

            <nav class="sidebar-nav">
                <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <span class="sidebar-link-icon">▦</span>
                    <span>Inicio</span>
                </a>

                <a href="{{ route('menu') }}" class="sidebar-link {{ request()->routeIs('menu') ? 'active' : '' }}">
                    <span class="sidebar-link-icon">🍴</span>
                    <span>Menú</span>
                </a>

                <a href="{{ route('orders.index') }}" class="sidebar-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    <span class="sidebar-link-icon">🛒</span>
                    <span>Pedido</span>
                </a>

                <a href="{{ route('kitchen.index') }}" class="sidebar-link {{ request()->routeIs('kitchen.*') ? 'active' : '' }}">
                    <span class="sidebar-link-icon">♨</span>
                    <span>Cocina</span>
                    @if($sidebarKitchenCount > 0)
                    <span class="sidebar-badge">{{ $sidebarKitchenCount }}</span>
                    @endif
                </a>

                <a href="{{ route('delivery.index') }}" class="sidebar-link {{ request()->routeIs('delivery.*') ? 'active' : '' }}">
                    <span class="sidebar-link-icon">🚴</span>
                    <span>Delivery</span>
                    @if($sidebarDeliveryCount > 0)
                    <span class="sidebar-badge">{{ $sidebarDeliveryCount }}</span>
                    @endif
                </a>
            </nav>

            <div class="sidebar-user">
    <a href="{{ route('profile.edit') }}" class="sidebar-user-profile">
        @if(auth()->user()->profile_photo_path)
            <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="Perfil" class="sidebar-user-photo">
        @else
            <div class="sidebar-user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
        @endif

        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <span>En línea</span>
        </div>
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="sidebar-logout">↪</button>
    </form>
</div>
        </aside>

        <main class="admin-main">
            <header class="admin-topbar">
                <div class="kitchen-status">
                    <span class="status-dot"></span>
                    <span>COCINA ACTIVA</span>
                </div>

                <div class="topbar-right">
                    <div class="admin-pill">ADMINISTRADOR</div>
                    <div class="topbar-date">viernes, 26 de junio</div>
                </div>
            </header>

            @yield('content')
        </main>
    </div>
</body>
</html>