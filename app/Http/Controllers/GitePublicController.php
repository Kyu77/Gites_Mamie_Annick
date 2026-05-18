<?php

namespace App\Http\Controllers;

use App\Models\Gite;
use Illuminate\View\View;

class GitePublicController extends Controller
{
    public function show(Gite $gite): View
    {
        abort_unless($gite->is_active, 404);

        return view('gites.show', compact('gite'));
    }
}

