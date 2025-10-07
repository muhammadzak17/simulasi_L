<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;
class GaleriController extends Controller
{
    public function index(){
          $data = Galeri::all();
          return view("Galeri",compact("data"));
     }
}
