<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

// Models

class LoginController extends Controller
{
    public function index() {

        return view('login');
    }

}
