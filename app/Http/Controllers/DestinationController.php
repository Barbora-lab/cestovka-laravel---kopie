<?php

namespace App\Http\Controllers;

use App\Models\Destination;

class DestinationController extends Controller
{
    public function index()
    {
        return view('destinations.index', [
            'destinations' => Destination::orderBy('id')->get(),
        ]);
    }
}
