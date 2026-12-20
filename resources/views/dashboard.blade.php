@extends('layouts.app')
@section('title', 'Přehled')

@section('content')
<h1>Moje cestování</h1>
<p class="sub">Tvůj cestovní přehled</p>

<div class="grid grid-4">
    <div class="card stat"><small>Můj rozpočet</small><strong>{{ number_format($budget, 0, ',', ' ') }} Kč</strong></div>
    <div class="card stat"><small>Plánované cesty</small><strong>{{ $plannedCount }}</strong></div>
    <div class="card stat"><small>Splněné cíle</small><strong>{{ $completedCount }}</strong></div>
    <div class="card stat">
        <small>Zbývající rozpočet</small>
        <strong class="{{ $remaining >= 0 ? 'green' : 'red' }}">{{ number_format($remaining, 0, ',', ' ') }} Kč</strong>
    </div>
</div>

<div class="card mt">
    <div class="row">
        <h2>Moje plánované cesty</h2>
        <a href="{{ route('trips.index') }}">Zobrazit všechny →</a>
    </div>

    @forelse ($trips as $trip)
        <div class="trip mini">
            <div class="avatar">{{ mb_strtoupper(mb_substr($trip->name, 0, 2)) }}</div>
            <div class="trip-info">
                <strong>{{ $trip->name }}</strong>
                <div class="sub tight">Plánovaný výlet • {{ number_format($trip->cost, 0, ',', ' ') }} Kč</div>
                <div class="sub tight">{{ $trip->date_from->format('j. n. Y') }} – {{ $trip->date_to->format('j. n. Y') }}</div>
            </div>
        </div>
    @empty
        <p class="sub">Zatím nemáš žádné plánované cesty.</p>
    @endforelse

    @include('partials.add-trip')
</div>
@endsection
