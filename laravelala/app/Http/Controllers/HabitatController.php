<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Models
use App\Models\Habitat;

class HabitatController extends Controller
{
    public function index() {
        $habitatStat = Habitat::getHabitatStat();

        return view('habitat')
            ->with('habitatStat', $habitatStat);
    } 
}
