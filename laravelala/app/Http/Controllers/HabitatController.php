<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

// Models
use App\Models\Habitat;

class HabitatController extends Controller
{
    public function index() {
        $habitatStat = Habitat::getHabitatStat();

        return view('habitat')
            ->with('habitatStat', $habitatStat);
    }

    public function getNameLocationDescription()
    {
        $data = Habitat::getNameLocationDescription();

        return response()->json([
            'status' => 'success',
            'message' => 'we did it!!!',
            'data' => $data
        ], Response::HTTP_OK);
    }

    public function getHabCapStat(){
        $cap = Habitat::getHabCapStat();

        return response()->json([
            'cap' => $cap
        ], Response::HTTP_OK);
    }
}
