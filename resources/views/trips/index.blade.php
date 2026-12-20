@extends('layouts.app')
@section('title', 'Moje cesty')

@section('content')
<h1>Moje plánované a absolvované cesty</h1>
<p class="sub">Spravuj své výlety a označuj, co už jsi navštívil.</p>

<div class="tabs">
    <a href="{{ route('trips.index', ['tab' => 'planned']) }}" @class(['active' => $tab === 'planned'])>Plánované ({{ $planned->count() }})</a>
    <a href="{{ route('trips.index', ['tab' => 'completed']) }}" @class(['active' => $tab === 'completed'])>Absolvované ({{ $completed->count() }})</a>
</div>

@forelse (($tab === 'planned' ? $planned : $completed) as $trip)
    <div class="card trip">
        <div class="avatar">{{ mb_strtoupper(mb_substr($trip->name, 0, 2)) }}</div>
        <div class="trip-info">
            <strong>{{ $trip->name }}</strong>
            <span class="badge">{{ $trip->status === 'planned' ? 'Plánováno' : 'Absolvováno' }}</span>
            <div class="sub tight">📅 {{ $trip->date_from->format('j. n. Y') }} – {{ $trip->date_to->format('j. n. Y') }}</div>
            <strong>{{ number_format($trip->cost, 0, ',', ' ') }} Kč</strong>
        </div>
        <div class="trip-actions">
            @if ($trip->status === 'planned')
                <form method="POST" action="{{ route('trips.complete', $trip) }}">
                    @csrf
                    @method('PATCH')
                    <button class="icon-btn ok" title="Označit jako absolvované">✓</button>
                </form>
            @endif
            <form method="POST" action="{{ route('trips.destroy', $trip) }}" onsubmit="return confirm('Opravdu smazat cestu?')">
                @csrf
                @method('DELETE')
                <button class="icon-btn" title="Smazat">🗑</button>
            </form>
        </div>
    </div>
@empty
    <p class="sub">V této záložce zatím nic není.</p>
@endforelse

@include('partials.add-trip')
@endsection
