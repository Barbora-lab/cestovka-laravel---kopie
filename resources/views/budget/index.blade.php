@extends('layouts.app')
@section('title', 'Rozpočet')

@section('content')
<h1>Můj rozpočet</h1>
<p class="sub">Sleduj své výdaje a měj přehled o zbývajících penězích.</p>

@if ($errors->any())
    <div class="alert alert-err">
        @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif

<div class="card">
    <div class="row">
        <div class="row gap">
            <div class="stat"><small>Celkový rozpočet</small><strong>{{ number_format($budget, 0, ',', ' ') }} Kč</strong></div>
            <div class="stat">
                <small>Zbývá</small>
                <strong class="{{ $remaining >= 0 ? 'green' : 'red' }}">{{ number_format($remaining, 0, ',', ' ') }} Kč</strong>
            </div>
        </div>
        <button type="button" class="btn btn-primary" data-modal-open>⊕ Přidat vklad do rozpočtu</button>
    </div>
    <div class="progress"><span style="width: {{ $percent }}%"></span></div>
    <div class="row">
        <small>Využito: <strong>{{ number_format($used, 0, ',', ' ') }} Kč</strong></small>
        <small class="blue">{{ $percent }} % využito</small>
    </div>
</div>

<div class="card mt">
    <div class="row">
        <h2>Plánované cesty</h2>
        <a href="{{ route('trips.create') }}">Přidat cestu</a>
    </div>
    @foreach ($planned as $trip)
        <div class="row line">
            <div>
                <strong>{{ $trip->name }}</strong>
                <div class="sub tight">{{ $trip->date_from->format('j. n. Y') }}</div>
            </div>
            <strong>{{ number_format($trip->cost, 0, ',', ' ') }} Kč</strong>
        </div>
    @endforeach
    <div class="row line">
        <strong>Celkové náklady</strong>
        <strong>{{ number_format($used, 0, ',', ' ') }} Kč</strong>
    </div>
</div>

@if ($remaining >= 0)
    <div class="alert alert-ok mt"><strong>Rozpočet je v pořádku!</strong><br>Zbývající částka je dostatečná pro tvé plánované cesty.</div>
@else
    <div class="alert alert-err mt"><strong>Pozor!</strong><br>Plánované cesty překračují tvůj rozpočet.</div>
@endif

<dialog id="budgetModal" @if ($errors->any()) data-open @endif>
    <div class="row">
        <h2>Správa rozpočtu</h2>
        <button type="button" class="icon-btn" data-modal-close>✕</button>
    </div>

    <form method="POST" action="{{ route('budget.deposit') }}">
        @csrf
        <label for="amount">Přidat vklad do rozpočtu (Kč)</label>
        <div class="inline">
            <input type="number" id="amount" name="amount" min="1" placeholder="např. 2000" required>
            <button class="btn btn-green">+ Vložit</button>
        </div>
    </form>

    <div class="divider">NEBO NASTAV PŘÍMO</div>

    <form method="POST" action="{{ route('budget.update') }}">
        @csrf
        <label for="budget">Celkový rozpočet (Kč)</label>
        <div class="inline">
            <input type="number" id="budget" name="budget" min="0" placeholder="např. 10000" required>
            <button class="btn btn-primary">Uložit</button>
        </div>
    </form>

    <div class="right"><button type="button" class="btn btn-light btn-sm" data-modal-close>Zavřít</button></div>
</dialog>
@endsection
