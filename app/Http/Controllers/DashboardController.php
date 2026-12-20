<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $planned = $user->trips()->where('status', 'planned')->orderBy('date_from')->get();
        $used = $planned->sum('cost');

        return view('dashboard', [
            'budget'         => $user->budget,
            'remaining'      => $user->budget - $used,
            'plannedCount'   => $planned->count(),
            'completedCount' => $user->trips()->where('status', 'completed')->count(),
            'trips'          => $planned->take(3),
        ]);
    }
}
