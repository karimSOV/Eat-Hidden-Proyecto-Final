@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
<style>
    .profile-page {
        max-width: 980px;
        margin: 0 auto;
        padding: 46px 34px;
    }

    .profile-kicker {
        color: #ef2229;
        text-transform: uppercase;
        letter-spacing: 4px;
        font-weight: 800;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .profile-title {
        font-size: 42px;
        line-height: 1;
        margin: 0;
        color: #fff;
    }

    .profile-subtitle {
        color: #aeb4bf;
        margin-top: 12px;
        font-size: 17px;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 22px;
        margin-top: 34px;
    }

    .profile-card {
        background: #141414;
        border: 1px solid #292929;
        border-radius: 14px;
        padding: 24px;
    }

    .profile-photo-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 16px;
    }

    .profile-photo,
    .profile-photo-placeholder {
        width: 136px;
        height: 136px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(239, 34, 41, .75);
        box-shadow: 0 0 30px rgba(239, 34, 41, .18);
    }

    .profile-photo-placeholder {
        display: grid;
        place-items: center;
        background: #202126;
        color: #fff;
        font-size: 42px;
        font-weight: 900;
    }

    .profile-name {
        color: #fff;
        font-size: 24px;
        font-weight: 900;
        margin: 0;
    }

    .profile-role {
        color: #aeb4bf;
        margin: 4px 0 0;
        text-transform: capitalize;
    }

    .profile-form {
        display: grid;
        gap: 12px;
        margin-top: 18px;
        width: 100%;
    }

    .profile-label {
        color: #aeb4bf;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .profile-input {
        width: 100%;
        background: #0d0d0d;
        border: 1px solid #303030;
        color: #fff;
        border-radius: 10px;
        padding: 12px 14px;
        outline: none;
    }

    .profile-input:focus {
        border-color: #ef2229;
    }

    .profile-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 4px;
    }

    .profile-btn {
        border: 0;
        border-radius: 10px;
        padding: 11px 16px;
        font-weight: 900;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .profile-btn-red {
        background: #ef2229;
        color: #fff;
    }

    .profile-btn-dark {
        background: #202020;
        color: #fff;
        border: 1px solid #343434;
    }

    .profile-btn-ghost {
        background: transparent;
        color: #aeb4bf;
        border: 1px solid #343434;
    }

    .profile-info-list {
        display: grid;
        gap: 14px;
    }

    .profile-info-item {
        display: grid;
        grid-template-columns: 160px 1fr;
        gap: 16px;
        padding: 16px 0;
        border-bottom: 1px solid #262626;
    }

    .profile-info-item:last-child {
        border-bottom: 0;
    }

    .profile-info-label {
        color: #aeb4bf;
        font-weight: 800;
    }

    .profile-info-value {
        color: #fff;
        font-weight: 700;
    }

    .profile-edit-box {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #262626;
    }

    .profile-edit-title {
        color: #fff;
        font-size: 20px;
        margin: 0 0 14px;
    }

    .profile-alert {
        background: rgba(22, 163, 74, .12);
        border: 1px solid rgba(22, 163, 74, .35);
        color: #86efac;
        padding: 12px 14px;
        border-radius: 10px;
        margin-top: 22px;
        font-weight: 700;
    }

    .profile-error {
        color: #fb7185;
        font-size: 13px;
        margin-top: -4px;
    }

    @media (max-width: 900px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }

        .profile-page {
            padding: 32px 18px;
        }

        .profile-title {
            font-size: 34px;
        }

        .profile-info-item {
            grid-template-columns: 1fr;
            gap: 6px;
        }
    }
</style>

<div class="profile-page">
    <div class="profile-kicker">Perfil</div>
    <h1 class="profile-title">Mi cuenta</h1>
    <p class="profile-subtitle">Gestiona tus datos sin afectar el resto del sistema.</p>

    @if(session('status'))
        <div class="profile-alert">{{ session('status') }}</div>
    @endif

    <div class="profile-grid">
        <aside class="profile-card profile-photo-wrap">
            @if($user->profile_photo_path)
                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Foto de perfil" class="profile-photo">
            @else
                <div class="profile-photo-placeholder">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
            @endif

            <div>
                <h2 class="profile-name">{{ $user->name }}</h2>
                <p class="profile-role">{{ $user->role ?? 'usuario' }}</p>
            </div>

            <form method="POST" action="{{ route('profile.update-photo') }}" enctype="multipart/form-data" class="profile-form">
                @csrf
                @method('PATCH')

                <label class="profile-label" for="profile_photo">Cambiar foto</label>
                <input class="profile-input" id="profile_photo" name="profile_photo" type="file" accept="image/*">

                @error('profile_photo')
                    <div class="profile-error">{{ $message }}</div>
                @enderror

                <button type="submit" class="profile-btn profile-btn-red">Subir foto</button>
            </form>

            @if($user->profile_photo_path)
                <form method="POST" action="{{ route('profile.delete-photo') }}" class="profile-form">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="profile-btn profile-btn-ghost">Eliminar foto</button>
                </form>
            @endif
        </aside>

        <section class="profile-card">
            <div class="profile-info-list">
                <div class="profile-info-item">
                    <div class="profile-info-label">Nombre</div>
                    <div class="profile-info-value">{{ $user->name }}</div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-label">Correo</div>
                    <div class="profile-info-value">{{ $user->email }}</div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-label">Rol</div>
                    <div class="profile-info-value">{{ $user->role ?? 'usuario' }}</div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-label">Registrado</div>
                    <div class="profile-info-value">{{ $user->created_at?->format('d/m/Y') }}</div>
                </div>
            </div>

            <div class="profile-edit-box">
                <h3 class="profile-edit-title">Editar nombre</h3>

                <form method="POST" action="{{ route('profile.update-name') }}" class="profile-form">
                    @csrf
                    @method('PATCH')

                    <input class="profile-input" name="name" type="text" value="{{ old('name', $user->name) }}">

                    @error('name')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror

                    <div class="profile-actions">
                        <button type="submit" class="profile-btn profile-btn-red">Guardar nombre</button>
                        <a href="{{ route('profile.edit') }}" class="profile-btn profile-btn-dark">Cancelar</a>
                    </div>
                </form>
            </div>

            <div class="profile-edit-box">
                <h3 class="profile-edit-title">Editar correo</h3>

                <form method="POST" action="{{ route('profile.update-email') }}" class="profile-form">
                    @csrf
                    @method('PATCH')

                    <input class="profile-input" name="email" type="email" value="{{ old('email', $user->email) }}">

                    @error('email')
                        <div class="profile-error">{{ $message }}</div>
                    @enderror

                    <div class="profile-actions">
                        <button type="submit" class="profile-btn profile-btn-red">Guardar correo</button>
                        <a href="{{ route('profile.edit') }}" class="profile-btn profile-btn-dark">Cancelar</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection