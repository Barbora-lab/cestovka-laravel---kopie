@extends('layouts.app')

@section('content')
<section class="hero">
    <h1>Tvé cesty,<br>tvůj rozpočet,<br><span class="accent">tvoje zážitky</span></h1>
    <p class="sub">Plánuj své výlety, objevuj nová místa a měj přehled o svém rozpočtu bez zbytečného stresu.</p>
    <a href="{{ route('register') }}" class="btn btn-primary">Začít zdarma</a>
    <a href="{{ route('destinations.index') }}" class="btn btn-outline">Více informací</a>
</section>

<div class="grid grid-3">
    <div class="card"><strong>Přednastavené cesty</strong><p class="sub">4 výchozí destinace připravené pro rychlý výběr.</p></div>
    <div class="card"><strong>Přehledný rozpočet</strong><p class="sub">Průběžná kontrola výdajů a vkladů na cesty.</p></div>
    <div class="card"><strong>Plány do budoucna</strong><p class="sub">Přidej si vlastní cesty s termínem a rozpočtem.</p></div>
</div>
@endsection
