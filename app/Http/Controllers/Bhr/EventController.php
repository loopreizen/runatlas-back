<?php

namespace App\Http\Controllers\Bhr;

use App\Models\Event;
use App\Media;
use App\BasSupplier;
use App\Destination;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Traits\Bhr\FormatGeo;
use App\Http\Controllers\Controller;

class EventController extends Controller
{
    use FormatGeo;

    public function index($wp)
    {
        $events = Event::where('webprofile_uuid', $wp->uuid)->get();
        return view('bhr.events.index', compact('wp', 'events'));
    }

    public function show($wp, Event $event)
    {
        return view('bhr.events.show', compact('wp', 'event'));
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
        $event = new Event();

        $event->webprofile_uuid = $wp->uuid;
        $event->destination_uuid = $request->destination_uuid;

        $event->name = $request->name;
        $event->cleanname = Str::slug($request->name);
        $event->url_slug = Str::slug($request->name);
        $event->bas_supplier_code = $request->bas_supplier_code;

        $event->concept = checkbox($request->concept);
        $event->offline = checkbox($request->offline);
        $event->sold_out = checkbox($request->sold_out);
        $event->cancelled = checkbox($request->cancelled);
        $event->on_request = checkbox($request->on_request);
        $event->spotlight = checkbox($request->spotlight);
        $event->pre_sign_up = checkbox($request->pre_sign_up);
        $event->airtrade_api_active = checkbox($request->airtrade_api_active);
        $event->shirt_excluded = checkbox($request->shirt_excluded);
        
        $event->due_date = $request->due_date;
        $event->start_time = $request->start_time;

        $event->description = $request->description;
        $event->pasta = $request->pasta;
        $event->expo = $request->expo;
        $event->course = $request->course;
        $event->warming_up = $request->warming_up;
        $event->weather = $request->weather;
        $event->event_memory = $request->event_memory;

        $event->geo_expo = $this->formatGeo($request->expo_address);
        $event->geo_start = $this->formatGeo($request->start_address);
        $event->geo_finish = $this->formatGeo($request->finish_address);

        $event->slides = $request->slides;
        $event->image_header = $request->image_header;
        $event->image_square = $request->image_square;
        $event->image_spotlight = $request->image_spotlight;
        $event->image_coursemap = $request->image_coursemap;
        $event->image_elevationmap  = $request->image_elevationmap;

        $event->save();

        return redirect()->route('bhr-events-show', [$wp->uuid, $event->id])->with('success', __('event has been created successfuly'));
    }

    public function edit($wp, Event $event)
    {
        $d = $event->destination;
        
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

        return view('bhr.events.form', compact('wp', 'd', 'event', 'des_selection', 'headers', 'squares', 'cards', 'maps', 'slides', 'bas_suppliers'));
    }

    public function update($wp, Request $request, Event $event)
    {
        $event->destination_uuid = $request->destination_uuid;

        $event->name = $request->name;
        $event->cleanname = Str::slug($request->name);
        $event->url_slug = Str::slug($request->name);
        $event->bas_supplier_code = $request->bas_supplier_code;

        $event->concept = checkbox($request->concept);
        $event->offline = checkbox($request->offline);
        $event->sold_out = checkbox($request->sold_out);
        $event->cancelled = checkbox($request->cancelled);
        $event->on_request = checkbox($request->on_request);
        $event->spotlight = checkbox($request->spotlight);
        $event->pre_sign_up = checkbox($request->pre_sign_up);
        $event->airtrade_api_active = checkbox($request->airtrade_api_active);
        $event->shirt_excluded = checkbox($request->shirt_excluded);

        $event->due_date = $request->due_date;
        $event->start_time = $request->start_time;

        $event->description = $request->description;
        $event->pasta = $request->pasta;
        $event->expo = $request->expo;
        $event->course = $request->course;
        $event->warming_up = $request->warming_up;
        $event->weather = $request->weather;
        $event->event_memory = $request->event_memory;

        $event->geo_expo = $this->formatGeo($request->expo_address);
        $event->geo_start = $this->formatGeo($request->start_address);
        $event->geo_finish = $this->formatGeo($request->finish_address);

        $event->slides = $request->slides;
        $event->image_header = $request->image_header;
        $event->image_square = $request->image_square;
        $event->image_spotlight = $request->image_spotlight;
        $event->image_coursemap = $request->image_coursemap;
        $event->image_elevationmap  = $request->image_elevationmap;

        $event->save();

        return redirect()->route('bhr-events-show', [$wp->uuid, $event->id])->with('success', __('event has been updated successfuly'));
    }

    public function remove($wp, Request $request)
    {
        Event::findOrFail($request->event_id)->delete();
        return redirect()->route('bhr-events-home', [$wp->uuid])->with('info_undo', "Event has been deleted. <a href=\"" . route('bhr-events-restore', [$wp->uuid, $request->event_id]) . "\">Undo?</a>");
    }

    public function restore($wp, $event_id)
    {
        Event::withTrashed()->findOrFail($event_id)->restore();
        return redirect()->route('bhr-events-home', [$wp->uuid])->with('success', "Event has been restored");
    }

    public function destroy($wp, Request $request){
        return null;
    }
}
