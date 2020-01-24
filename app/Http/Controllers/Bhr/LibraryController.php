<?php

namespace App\Http\Controllers\Bhr;

use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\LibraryTrait;
use App\Library;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
	use LibraryTrait;

    public function index()
    {
    	$lib = Library::first();
    	$item = $lib->model::find($lib->key);
    	print $item->name."<br>";
    	return "Library Index";
    }

    public function create(Request $request)
    {
    	$model = 'App\\'.ucfirst($request->query('m'));
    	$name = $request->query('n');
    	$key = $request->query('k');

    	return view('bhr.libraries.create');
    }
}
