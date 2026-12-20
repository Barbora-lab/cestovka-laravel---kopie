<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = $request->query('tab') === 'completed' ? 'completed' : 'planned';

        return view('trips.index', [
            'tab'       => $tab,
            'planned'   => $user->trips()->where('status', 'planned')->orderBy('date_from')->get(),
            'completed' => $user->trips()->where('status', 'completed')->orderByDesc('date_from')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return view('trips.create', [
            'destinations' => Destination::orderBy('name')->get(),
            'selected'     => Destination::find($request->query('destination')),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'name'           => ['required_without:destination_id', 'nullable', 'string', 'max:255'],
            'date_from'      => ['required', 'date'],
            'date_to'        => ['required', 'date', 'after_or_equal:date_from'],
            'cost'           => ['required', 'integer', 'min:0'],
        ]);

        if (empty($data['name'])) {
            $data['name'] = Destination::find($data['destination_id'])->name;
        }

        $request->user()->trips()->create($data + ['status' => 'planned']);

        return redirect()->route('trips.index')->with('ok', 'Cesta byla přidána do plánu.');
    }

    public function complete(Trip $trip)
    {
        abort_unless($trip->user_id == Auth::id(), 403);

        $trip->update(['status' => 'completed']);

        return redirect()->route('trips.index', ['tab' => 'completed'])
            ->with('ok', 'Cesta byla označena jako absolvovaná.');
    }

    public function destroy(Trip $trip)
    {
        abort_unless($trip->user_id == Auth::id(), 403);

        $trip->delete();

        return back()->with('ok', 'Cesta byla smazána.');
    }
}
