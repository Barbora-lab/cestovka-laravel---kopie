<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $planned = $user->trips()->where('status', 'planned')->orderBy('date_from')->get();
        $used = $planned->sum('cost');
        $percent = $user->budget > 0 ? min(100, (int) round($used / $user->budget * 100)) : 0;

        return view('budget.index', [
            'budget'    => $user->budget,
            'planned'   => $planned,
            'used'      => $used,
            'remaining' => $user->budget - $used,
            'percent'   => $percent,
        ]);
    }

    public function deposit(Request $request)
    {
        $data = $request->validate(['amount' => ['required', 'integer', 'min:1', 'max:10000000']]);

        $user = $request->user();
        $user->budget += (int) $data['amount'];
        $user->save();

        return redirect()->route('budget.index')->with('ok', 'Vklad byl přidán do rozpočtu.');
    }

    public function update(Request $request)
    {
        $data = $request->validate(['budget' => ['required', 'integer', 'min:0', 'max:10000000']]);

        $user = $request->user();
        $user->budget = (int) $data['budget'];
        $user->save();

        return redirect()->route('budget.index')->with('ok', 'Rozpočet byl uložen.');
    }
}
