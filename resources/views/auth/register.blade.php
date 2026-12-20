@extends('layouts.app')
@section('title', 'Registrace')

@section('content')
<div class="card form-card">
    <h1>Registrace</h1>
    <p class="sub center">Vytvoř si svůj účet a začni plánovat své cesty.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="field">
            <input type="text" name="name" placeholder="Jméno" value="{{ old('name') }}" required>
            @error('name')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required>
            @error('email')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <input type="password" name="password" placeholder="Heslo" required>
            @error('password')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <input type="password" name="password_confirmation" placeholder="Potvrzení hesla" required>
        </div>
        <button class="btn btn-primary btn-block">Registrovat se</button>
    </form>

    <p class="sub center mt">Už máš účet? <a href="{{ route('login') }}">Přihlas se</a></p>
</div>
@endsection
