<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Eskul;

class EskulController extends Controller
{
    public function index(){
        $data = Eskul::all();
        return view("Eskul",compact("data"));
    }
}
