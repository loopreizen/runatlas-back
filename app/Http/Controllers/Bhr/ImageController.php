<?php

namespace App\Http\Controllers\Bhr;

use App\Library;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ImageController extends Controller
{
    public function index(Library $lib){
        $images = $lib->images;
        return view('bhr.images.index', compact('images'));
    }
}
