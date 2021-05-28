<?php

namespace App\Http\Controllers\Bhr;

use App\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\FormatGeo;

class EventController extends Controller
{
    use FormatGeo;

    public function index($wp)
    {
        $events = Event::all();
        return view('bhr.events.index', compact('wp', 'events'));
    }

    public function show($wp, Event $event)
    {

    }

    public function create($wp)
    {

    }

    public function store($wp, Request $request)
    {
        
    }

    public function edit($wp, Event $event)
    {

    }

    public function update($wp, Request $request, Event $event)
    {

    }

    public function destroy()
    {

    }
}
