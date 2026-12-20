@extends('layouts.app')
@section('title', 'Přidat cestu')

@section('content')
<div class="card form-card">
    <h1>Přidat cestu</h1>
    <p class="sub center">Vyber destinaci, nastav datum a rozpočet.</p>

    <form method="POST" action="{{ route('trips.store') }}">
        @csrf
        <div class="field">
            <label for="destination_id">Destinace</label>
            <select name="destination_id" id="destination_id">
                <option value="">— vlastní cíl —</option>
                @foreach ($destinations as $d)
                    <option value="{{ $d->id }}" @selected(old('destination_id', $selected?->id) == $d->id)>
                        {{ $d->name }} ({{ number_format($d->price, 0, ',', ' ') }} Kč)
                    </option>
                @endforeach
            </select>
            @error('destination_id')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="name">Název vlastní cesty</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="vyplň jen u vlastního cíle">
            @error('name')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="date_from">Od</label>
            <input type="date" name="date_from" id="date_from" value="{{ old('date_from') }}" required>
            @error('date_from')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="date_to">Do</label>
            <input type="date" name="date_to" id="date_to" value="{{ old('date_to') }}" required>
            @error('date_to')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="cost">Rozpočet cesty (Kč)</label>
            <input type="number" name="cost" id="cost" min="0" value="{{ old('cost', $selected?->price) }}" required>
            @error('cost')<div class="err">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary btn-block">Přidat do plánu</button>
    </form>
</div>
@endsection
