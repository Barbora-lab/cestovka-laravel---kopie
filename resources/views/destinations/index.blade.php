@extends('layouts.app')
@section('title', 'Destinace')

@section('content')
<h1>Vyber si svou další cestu</h1>
<p class="sub">Přednastavené destinace pro studenty.</p>

@php
    $images = [
        'Řím' => 'rim.jpg',
        'Budapešť' => 'budapest.jpg',
        'Vídeň' => 'viden.jpg',
        'Vysoké Tatry' => 'vysoke_tatry.jpg',
    ];
@endphp

<div class="grid grid-2">
    @foreach ($destinations as $d)
        <div class="card dest">
            @if (isset($images[$d->name]))
                <img
                    class="dest-img"
                    src="{{ asset('images/' . $images[$d->name]) }}"
                    alt="Obrázek destinace {{ $d->name }}"
                >
            @else
                <div class="dest-img"></div>
            @endif

            <div class="dest-body">
                <h2>{{ $d->name }}</h2>
                <div class="sub tight">{{ $d->category }}</div>
                <div class="price">{{ number_format($d->price, 0, ',', ' ') }} Kč</div>
                <a href="{{ route('trips.create', ['destination' => $d->id]) }}" class="btn btn-primary btn-block">Přidat do plánu</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
