<?php

namespace App\Http\Controllers\Bhr;

use App\Event;
use App\Media;
use App\BasSupplier;
use App\Destination;
use Illuminate\Http\Request;
use App\Http\Traits\Bhr\FormatGeo;
use App\Http\Controllers\Controller;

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

    public function create($wp, $d = null)
    {
        $destinations = Destination::where('webprofile_uuid', $wp->uuid)->orderBy('name')->get(['uuid', 'name']);
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }


        if ($destinations->isEmpty()) {
            return "No Destinations Found";
            die();
        }

        foreach ($destinations as $des) {
            $des_selection[$des->uuid] = $des->name;
        }

        $headers[] = "Select a header...";
        foreach (Media::where('model', 'arrangement')->headers() as $header) {
            $headers[$header->path] = $header->name;
        }

        $squares[] = "Select a square...";
        foreach (Media::where('model', 'arrangement')->squares() as $square) {
            $squares[$square->path] = $square->name;
        }

        $cards[] = "Select a card...";
        foreach (Media::where('model', 'arrangement')->cards() as $card) {
            $cards[$card->path] = $card->name;
        }

        $maps[] = "Select a map...";
        foreach (Media::where('model', 'arrangement')->maps() as $map) {
            $maps[$map->path] = $map->name;
        }

        $slides[] = "Fill the slider...";
        foreach (Media::where('model', 'arrangement')->slides() as $slide) {
            $slides[$slide->path] = $slide->name;
        }
        
        return view('bhr.events.form', compact('wp', 'd', 'des_selection', 'headers', 'squares', 'cards', 'maps', 'slides', 'bas_suppliers'));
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
