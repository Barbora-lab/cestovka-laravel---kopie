@extends('layouts.app')
@section('title', 'Přihlášení')

@section('content')
<div class="card form-card">
    <h1>Přihlášení</h1>
    <p class="sub center">Vítej zpět! Přihlas se ke svému účtu.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field">
            <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}" required>
            @error('email')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <input type="password" name="password" placeholder="Heslo" required>
            @error('password')<div class="err">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary btn-block">Přihlásit se</button>
    </form>

    <p class="sub center mt">Nemáš účet? <a href="{{ route('register') }}">Registrovat se</a></p>
</div>
@endsection
