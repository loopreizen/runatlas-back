<?php

namespace App\Http\Controllers\Bhr;

use PDF;
use App\Media;
use App\Library;
use App\Distance;
use Carbon\Carbon;
use App\Arrangement;
use App\BasSupplier;
use App\Destination;
use Ramsey\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Traits\Bhr\FileTrait;
use App\Http\Traits\Bhr\FormatGeo;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\LibraryTrait;

class ArrangementController extends Controller
{
    use FormatGeo;
    use LibraryTrait;
    use FileTrait;

    public function index($wp, $d = null)
    {
        $arrangements = !is_null($d) ? Arrangement::where('destination_uuid', $d->uuid)->whereNotNull('name')->orderBy('name')->get() : Arrangement::where('webprofile_uuid', $wp->uuid)->whereNotNull('name')->orderBy('destination_uuid')->get() ;
        return view('bhr.arrangements.index', compact('wp', 'd', 'arrangements'));
    }

    public function show($wp, Arrangement $arrangement)
    {
        if (request('old')) {
            return view('bhr.arrangements.old-show', compact('wp', 'arrangement'));
        }
        return view('bhr.arrangements.show', compact('wp', 'arrangement'));
    }
     // Generate PDF
    public function createPDF($wp, Arrangement $arrangement) {
        // retreive all records from db
        $arrangement = Arrangement::where('uuid', 'LIKE', "$arrangement->uuid")->firstOrFail();
  
        // share data to view
        view()->share('arrangement', $arrangement);
        $pdf = PDF::loadView('arrangement_pdf', $arrangement);
  
        // download PDF file with download method
        return $pdf->download('arrangement_overview.pdf');
    }

    public function create($wp, $d = null)
    {
        $destinations = Destination::where('webprofile_uuid', $wp->uuid)->orderBy('name')->get(['uuid', 'name']);
        $distances = Distance::where('webprofile_uuid', $wp->uuid)->orderBy('f_length')->get(['uuid', 'name']);
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }


        if ($destinations->isEmpty()) {
            return "No Destinations Found";
            die();
        }

        if($distances->isEmpty()){
            return "No Distances Found";
            die();
        }

        foreach ($destinations as $des) {
            $des_selection[$des->uuid] = $des->name;
        }

        foreach ($distances as $dis) {
            $dis_selection[$dis->uuid] = $dis->name;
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

        return view('bhr.arrangements.form', compact('wp', 'd', 'des_selection', 'dis_selection', 'headers', 'squares', 'cards', 'maps', 'slides', 'bas_suppliers'));
    }

    public function store($wp, Request $request)
    {

        /* Creating the URL slug */
        $distance = Distance::find($request->distance_uuid)->cleanname;
        $destination_name = Destination::find($request->destination_uuid)->cleanname;
        $url_slug = Str::slug($distance . ' ' . $destination_name);

        # Create arrangement
        $arrangement = new Arrangement();

        $arrangement->uuid = Uuid::uuid1()->toString();
        $arrangement->webprofile_uuid = $wp->uuid;
        $arrangement->destination_uuid = $request->destination_uuid;
        $arrangement->distance_uuid = $request->distance_uuid;

        $arrangement->name = $request->name;
        $arrangement->cleanname = Str::slug($request->name);
        $arrangement->url_slug = $url_slug;
        $arrangement->bas_supplier_code = $request->bas_supplier_code;
        $arrangement->price = (double)$request->price;

        $arrangement->departure_date = $request->departure_date;
        $arrangement->homecoming_date = $request->homecoming_date;
        // $arrangement->bookable_from_date = $request->bookable_from_date;
        // $arrangement->bookable_till_date = $request->bookable_till_date; #REDACTED
        $arrangement->event_date = Carbon::parse($request->event_date);
        $arrangement->event_time = Carbon::parse($request->event_time)->format("H:i");
        $arrangement->time_limit = Carbon::parse($request->time_limit)->format("H:i");
        $arrangement->deadline = $request->deadline;
        $arrangement->duration = Carbon::parse($request->departure_date)->diffInDays($request->homecoming_date);

        $arrangement->concept = checkbox($request->concept);
        $arrangement->offline = checkbox($request->offline);
        $arrangement->sold_out = checkbox($request->sold_out);
        $arrangement->on_request = checkbox($request->on_request);
        $arrangement->cancelled = checkbox($request->cancelled);
        $arrangement->limited = checkbox($request->limited);
        $arrangement->allotment = checkbox($request->allotment);
        $arrangement->spotlight = checkbox($request->spotlight);
        $arrangement->no_date_known = checkbox($request->no_date_known);
        $arrangement->pre_sign_up = checkbox($request->pre_sign_up);
        $arrangement->res_booking_active = checkbox($request->res_booking_active);

        $arrangement->intro = $request->intro;
        $arrangement->description = $request->description;
        $arrangement->including = $request->including;
        $arrangement->excluding = $request->excluding;
        $arrangement->shirt_excluded = checkbox($request->shirt_excluded);
        $arrangement->pasta = $request->pasta;
        $arrangement->expo = $request->expo;
        $arrangement->course = $request->course;
        $arrangement->weather = $request->weather;
        $arrangement->event_memory = $request->event_memory;
        $arrangement->warming_up = $request->warming_up;
        $arrangement->creation_method = "manual";

        $arrangement->bibs_only_active = checkbox($request->bibs_only_active);
        $arrangement->bibs_only_runner_price = $request->bibs_only_runner_price;
        $arrangement->bibs_only_supporter_price = $request->bibs_only_supporter_price;
        $arrangement->bibs_only_kid_supporter_price = $request->bibs_only_kid_supporter_price;
        $arrangement->bibs_only_including = $request->bibs_only_including;
        $arrangement->bibs_only_excluding = $request->bibs_only_excluding;
        $arrangement->bibs_only_description = $request->bibs_only_description;

        $arrangement->geo_expo = $this->formatGeo(urlencode($request->expo_address));
        $arrangement->geo_start = $this->formatGeo(urlencode($request->start_address));
        $arrangement->geo_finish = $this->formatGeo(urlencode($request->finish_address));

        $arrangement->images = $request->images;
        $arrangement->slides = $request->slides;

        $saved = $arrangement->save();

        # Create libray
        if ($saved) {
            if($lib = $this->createLibrary(Arrangement::class, $arrangement->name, $arrangement->uuid)){
                $arrangement->library_uuid = $lib;
                $arrangement->save();
            }
        }

        # Redirect back to view
        return redirect()->route('bhr-arrangements-home', [$wp->uuid, 'd' => $request->destination_uuid])
                ->with('success', ucfirst(__('arrangement saved').'!'));
    }

    public function edit($wp, Arrangement $arrangement)
    {
        $d = $arrangement->destination;
        $l = $arrangement->distance;
        $destinations = Destination::where('webprofile_uuid', $wp->uuid)->orderBy('name')->get(['uuid', 'name']);
        $distances = Distance::where('webprofile_uuid', $wp->uuid)->orderBy('f_length')->get(['uuid', 'name']);
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

        foreach ($destinations as $des) {
            $des_selection[$des->uuid] = $des->name;
        }

        foreach ($distances as $dis) {
            $dis_selection[$dis->uuid] = $dis->name;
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
        foreach (Media::where('model', 'arrangement')->slides() as $slide)
        {
            $slides[$slide->path] = $slide->name;
        }

        $selection[] = 'Select an image...';
        // foreach ($media as $file) {
        //     $selection[$file->path] = $file->name;
        // }

        return view('bhr.arrangements.form', compact('wp', 'des_selection', 'dis_selection', 'arrangement', 
                                                    'selection', 'd', 'l', 'headers', 'squares', 'cards', 'maps', 
                                                    'slides', 'bas_suppliers'));
    }

    public function update($wp, Request $request, Arrangement $arrangement)
    {
        
        /* Creating the URL slug */
        $distance = Distance::find($request->distance_uuid)->cleanname;
        $destination_name = Destination::find($request->destination_uuid)->cleanname;
        $url_slug = Str::slug($distance . ' ' . $destination_name);

        $arrangement->destination_uuid = $request->destination_uuid;
        $arrangement->distance_uuid = $request->distance_uuid;

        $arrangement->name = $request->name;
        $arrangement->cleanname = Str::slug($request->name);
        $arrangement->url_slug = $url_slug;
        $arrangement->bas_supplier_code = $request->bas_supplier_code;
        $arrangement->price = (double)$request->price;

        $arrangement->departure_date = $request->departure_date;
        $arrangement->homecoming_date = $request->homecoming_date;
        // $arrangement->bookable_from_date = $request->bookable_from_date;
        // $arrangement->bookable_till_date = $request->bookable_till_date; #REDACTED
        $arrangement->event_date = Carbon::parse($request->event_date);
        $arrangement->event_time = Carbon::parse($request->event_time)->format("H:i");
        $arrangement->time_limit = Carbon::parse($request->time_limit)->format("H:i");
        $arrangement->deadline = $request->deadline;
        $arrangement->duration = Carbon::parse($request->departure_date)->diffInDays($request->homecoming_date);

        $arrangement->concept = checkbox($request->concept);
        $arrangement->offline = checkbox($request->offline);
        $arrangement->sold_out = checkbox($request->sold_out);
        $arrangement->on_request = checkbox($request->on_request);
        $arrangement->cancelled = checkbox($request->cancelled);
        $arrangement->limited = checkbox($request->limited);
        $arrangement->allotment = checkbox($request->allotment);
        $arrangement->spotlight = checkbox($request->spotlight);
        $arrangement->no_date_known = checkbox($request->no_date_known);
        $arrangement->pre_sign_up = checkbox($request->pre_sign_up);
        $arrangement->res_booking_active = checkbox($request->res_booking_active);

        $arrangement->intro = $request->intro;
        $arrangement->description = $request->description;
        $arrangement->including = $request->including;
        $arrangement->excluding = $request->excluding;
        $arrangement->shirt_excluded = checkbox($request->shirt_excluded);
        $arrangement->pasta = $request->pasta;
        $arrangement->expo = $request->expo;
        $arrangement->course = $request->course;
        $arrangement->weather = $request->weather;
        $arrangement->event_memory = $request->event_memory;
        $arrangement->warming_up = $request->warming_up;

        $arrangement->bibs_only_active = checkbox($request->bibs_only_active);
        $arrangement->bibs_only_runner_price = $request->bibs_only_runner_price;
        $arrangement->bibs_only_supporter_price = $request->bibs_only_supporter_price;
        $arrangement->bibs_only_kid_supporter_price = $request->bibs_only_kid_supporter_price;
        $arrangement->bibs_only_including = $request->bibs_only_including;
        $arrangement->bibs_only_excluding = $request->bibs_only_excluding;
        $arrangement->bibs_only_description = $request->bibs_only_description;

        if ($arrangement->geo_expo->address !== $request->expo_address) {
            $arrangement->geo_expo = $this->formatGeo(urlencode($request->expo_address));
        }
        if ($arrangement->geo_start->address !== $request->start_address) {
            $arrangement->geo_start = $this->formatGeo(urlencode($request->start_address));
        } 
        if ($arrangement->geo_finish->address !== $request->finish_address) {
            $arrangement->geo_finish = $this->formatGeo(urlencode($request->finish_address));
        }       

        $arrangement->images = $request->images;
        $arrangement->slides = $request->slides;

        $saved = $arrangement->save();

        # Create libray
        if ($saved && is_null($arrangement->library_uuid)){
            if ($lib = $this->createLibrary(Arrangement::class, $arrangement->name, $arrangement->uuid)) {
                $arrangement->library_uuid = $lib;
                $arrangement->save();
            }
        }

        # Redirect back to view
        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('success', ucfirst(__('arrangement saved').'!'));
    }

    /**
     * "Delete" the record
     */
    public function destroy($wp, Arrangement $arrangement)
    {
        $arrangement->delete();
        return redirect()->route('bhr-arrangements-home', [$wp->uuid])->with('info', ucfirst(__('arrangement deleted'). '!'));
    }

    /**
     * Create the day by day description for the arrangement.
     */
    public function daybyday($wp, Arrangement $arrangement)
    {
        $date_range = Carbon::parse($arrangement->departure_date)->toPeriod($arrangement->homecoming_date);
        return view('bhr.arrangements.daybyday', compact('wp', 'arrangement', 'date_range'));
    }

    /**
     * Save the day by day description for the arrangement.
     */
    public function save_daybyday($wp, Request $request, Arrangement $arrangement)
    {
        $arrangement->day_by_day = $request->day_by_day;
        $arrangement->save();

        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $arrangement->uuid])->with('success', ucfirst(__('day by day has been saved').'!'));
    }

    public function copy($wp, Arrangement $arrangement){
        $d = $arrangement->destination;
        $l = $arrangement->distance;
        $destinations = Destination::where('webprofile_uuid', $wp->uuid)->orderBy('name')->get(['uuid', 'name']);
        $distances = Distance::where('webprofile_uuid', $wp->uuid)->orderBy('f_length')->get(['uuid', 'name']);

        foreach ($destinations as $des) {
            $des_selection[$des->uuid] = $des->name;
        }

        foreach ($distances as $dis) {
            $dis_selection[$dis->uuid] = $dis->name;
        }

        return view('bhr.arrangements.copy', compact('wp', 'des_selection', 'dis_selection', 'arrangement', 'd', 'l'));
    }

    public function storeCopy($wp, Request $request, Arrangement $arrangement){

        $distance = Distance::findOrFail($request->distance_uuid);
        $url_slug = Str::slug($distance->name . ' ' . $arrangement->destination->name);

        $copy = new Arrangement();

        $copy->uuid = Uuid::uuid1()->toString();
        $copy->webprofile_uuid = $wp->uuid;
        $copy->destination_uuid = $arrangement->destination->uuid;
        $copy->distance_uuid = $request->distance_uuid;

        $copy->name = $request->name;
        $copy->cleanname = Str::slug($request->name);
        $copy->url_slug = $url_slug;
        $copy->price = (float)$request->price;

        $copy->departure_date = $request->departure_date;
        $copy->homecoming_date = $request->homecoming_date;
        $copy->bookable_from_date = $request->bookable_from_date;
        $copy->bookable_till_date = $request->bookable_till_date;
        $copy->event_date = Carbon::parse($request->event_date);
        $copy->event_time = Carbon::parse($request->event_time)->format("H:i");
        $copy->time_limit = Carbon::parse($request->time_limit)->format("H:i");
        $copy->deadline = $request->bookable_till_date;
        $copy->duration = Carbon::parse($request->departure_date)->diffInDays($request->homecoming_date);

        $copy->concept = true;
        $copy->offline = false;
        $copy->sold_out = false;
        $copy->cancelled = false;
        $copy->limited = false;
        $copy->allotment = false;
        $copy->spotlight = false;
        $copy->no_date_known = false;
        $copy->pre_sign_up = false;
        $copy->res_booking_active = false;

        $copy->intro = $arrangement->intro;
        $copy->description = $arrangement->description;
        $copy->including = $arrangement->including;
        $copy->excluding = $arrangement->excluding;
        $copy->shirt_excluded = false;
        $copy->pasta = $arrangement->pasta;
        $copy->expo = $arrangement->expo;
        $copy->course = $arrangement->course;
        $copy->weather = $arrangement->weather;
        $copy->event_memory = $arrangement->event_memory;
        $copy->creation_method = "manual copy";

        $copy->bibs_only_active = checkbox($request->bibs_only_active);
        $copy->bibs_only_runner_price = $request->bibs_only_runner_price;
        $copy->bibs_only_supporter_price = $request->bibs_only_supporter_price;
        $copy->bibs_only_kid_supporter_price = $request->bibs_only_kid_supporter_price;
        $copy->bibs_only_including = $request->bibs_only_including;
        $copy->bibs_only_excluding = $request->bibs_only_excluding;
        $copy->bibs_only_description = $request->bibs_only_description;

        $copy->geo_expo  = $arrangement->geo_expo;
        $copy->geo_start = $arrangement->geo_start;
        $copy->geo_finish= $arrangement->geo_finish;

        $saved = $copy->save();

        if (!$saved){
            return abort(500, "The copy has not been created. Aborted!");
        }

        $lib = $this->createLibrary(Arrangement::class, $copy->cleanname . $copy->event_date, $copy->uuid);
        if ($lib) {
            $copy->library_uuid = $lib;
            $copy->save();

            $new_lib = Library::find($lib);
            $old_lib = Library::find($arrangement->library_uuid);

            $this->copyFilesBetweenLibraries($old_lib, $new_lib);

        }

        # HOTELS
        foreach ($arrangement->hotels as $hotel){
            $package = [
                'sold_out' => false,
                'on_request' => $hotel->package->on_request === 'on' ? true : false,
                'price' => $hotel->package->price,
                'single_room_fee' => $hotel->package->single_room_fee,
                'profit' => $hotel->package->profit,
                'description' => $hotel->package->description,
            ];

            $copy->hotels()->attach($hotel->uuid, $package);
        }

        # AIRPORTS
        foreach ($arrangement->airports as $airport) {
            $package = [
                'organizer' => $airport->package->organizer,
                'offline' => false,
                'concept' => false,
                'sold_out' => false,
                'transfer_included' => $airport->package->transfer_included === 'on' ? true : false,
                'transfer_optional' => $airport->package->transfer_optional === 'on' ? true : false,
                'price' => $airport->package->price,
                'transfer_price' => $airport->package->transfer_price ?? 0,
                'base_haven' => $airport->package->base_haven,
                'foreign_haven' => $airport->package->foreign_haven,
                'departure_from_date' => Carbon::parse($copy->departure_date)->format('Y-m-d H:i'),
                'departure_till_date' => Carbon::parse($copy->departure_date)->format('Y-m-d H:i'),
                'homecoming_from_date' => Carbon::parse($copy->homecoming_date)->format('Y-m-d H:i'),
                'homecoming_till_date' => Carbon::parse($copy->homecoming_date)->format('Y-m-d H:i'),
                'description' => $airport->package->description
            ];

            $copy->airports()->attach($airport->uuid, $package);
        }

        return redirect()->route('bhr-arrangements-show', [$wp->uuid, $copy->uuid])->with('success', $arrangement->name.' has been copied!');
    }
}
