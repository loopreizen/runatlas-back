<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AmbassadorController extends Controller
{
    public function index()
    {
    	return view('site.ambassadors.index');
    }

    public function show($ambassador)
    {
    	return view('site.ambassadors.show', compact('ambassador'));
    }
}
