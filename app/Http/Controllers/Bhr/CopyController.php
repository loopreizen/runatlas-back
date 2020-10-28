<?php

namespace App\Http\Controllers\Bhr;

use App\Library;
use Carbon\Carbon;
use App\Arrangement;
use Ramsey\Uuid\Uuid;
use App\ArrangementHotel;
use App\ArrangementAirport;
use App\ArrangementDistance;
use Illuminate\Http\Request;
use App\Http\Traits\Bhr\FileTrait;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\LibraryTrait;

class CopyController extends Controller
{
    use LibraryTrait;
    use FileTrait;

    public function index($wp){
        return view('bhr.copy.index', compact('wp'));
    }
    
    public function arrangements($wp){
        $arrangements = Arrangement::with('distances')->where('webprofile_uuid', $wp->uuid)->get();
        #for each arrangment
        foreach ($arrangements as $a) {

            #events
            foreach ($a->distances as $dis) {
                $p = $dis->package;
                
                #event
                $uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $p->distance_uuid.$p->arrangement_uuid.$a->departure_date.$a->homecoming_date)->toString();

                if(Arrangement::find($uuid)->exists()){
                    print "Arrangement already exists!\r\n";
                }else{

                    $new_arrangement = new Arrangement;
                    $new_arrangement->uuid = $uuid;
                    $new_arrangement->webprofile_uuid = $wp->uuid;
                    $new_arrangement->destination_uuid = $a->destination_uuid;
                    $new_arrangement->distance_uuid = $p->distance_uuid;
                    $new_arrangement->old_id = $p->id;
                    $new_arrangement->old_model = 'App\ArrangementDistance';
                    $new_arrangement->creation_method = 'automatic';
                    $new_arrangement->name = $p->name;
                    $new_arrangement->cleanname = $p->cleanname;
                    $new_arrangement->url_slug = $p->url_slug;
                    $new_arrangement->concept = $p->concept;
                    $new_arrangement->spotlight = $p->spotlight;
                    $new_arrangement->offline = $p->offline;
                    $new_arrangement->sold_out = $p->sold_out;
                    $new_arrangement->allotment = $p->allotment;
                    $new_arrangement->price = $p->price;
                    $new_arrangement->departure_date = Carbon::parse($a->departure_date);
                    $new_arrangement->homecoming_date = Carbon::parse($a->homecoming_date);
                    $new_arrangement->bookable_from_date = Carbon::parse($a->bookable_from_date);
                    $new_arrangement->bookable_till_date = Carbon::parse($a->bookable_till_date);
                    $new_arrangement->event_date = Carbon::parse($p->event_date)->format('Y-m-d');
                    $new_arrangement->event_time = Carbon::parse($p->event_date)->format('H:i');
                    $new_arrangement->deadline = Carbon::parse($p->deadline);
                    $new_arrangement->duration = $a->duration;
                    $new_arrangement->intro = $p->intro;
                    $new_arrangement->description = $p->description;
                    $new_arrangement->including = $p->including;
                    $new_arrangement->excluding = $p->excluding;
                    $new_arrangement->pasta = $p->pasta;
                    $new_arrangement->expo = $p->expo;
                    $new_arrangement->course = $p->course;
                    $new_arrangement->warming_up = $p->warming_up;
                    $new_arrangement->weather = $p->weather;
                    $new_arrangement->time_limit = $p->time_limit;
                    $new_arrangement->event_memory = $p->event_memory;
                    $new_arrangement->day_by_day = $a->day_by_day;
                    $new_arrangement->geo_start = $p->geo_start;
                    $new_arrangement->geo_finish = $p->geo_finish;
                    $new_arrangement->geo_expo = $p->geo_expo;
                    $new_arrangement->images = $p->images;

                    $saved = $new_arrangement->save();

                    if($saved){
                        $lib = $this->createLibrary(Arrangement::class, $new_arrangement->cleanname . $new_arrangement->event_date, $new_arrangement->uuid);
                        if($lib){
                            $new_arrangement->library_uuid = $lib;
                            $new_arrangement->save();

                            // $this->moveFiles($p->library_uuid, $new_arrangement->library);

                        }

                        
                    }
                }

            }
        }
        
        return redirect()->route('bhr-arrangements-home', [$wp->uuid])->with('info', 'Copies have been made.');
    }

    public function files($wp){
        $arrangements = Arrangement::where('creation_method', 'automatic')->get();
        foreach($arrangements as $a){
            if(is_null(Library::where('model', $a->old_model)->where('key', $a->old_id)->first())){
                continue;
            }

            $new_lib = Library::find($a->library_uuid);
            $old_lib = Library::where('model', $a->old_model)->where('key', $a->old_id)->first();

            $this-> copyFilesBetweenLibraries($old_lib, $new_lib);

        }
    }

    public function hotels($wp)
    {
        $arrangements = Arrangement::where('creation_method', 'automatic')->get();
        foreach ($arrangements as $a) {
            print "$a->name <br />";
            $old_hotels = ArrangementDistance::find($a->old_id)->arrangement->hotels;
            foreach ($old_hotels as $hotel) {
                print "&nbsp;&nbsp;&nbsp;&nbsp; $hotel->name <br />";
                $package = $hotel->package->toArray();
                $hotel_uuid = $package['hotel_uuid'];
                $arrangement_uuid = $a->uuid;
                array_shift($package);
                array_shift($package);
                array_pop($package);
                array_pop($package);

                if (ArrangementHotel::where('hotel_uuid', $hotel_uuid)->where('arrangement_uuid', $arrangement_uuid)->count() > 0) {
                    continue;
                }
                $a->hotels()->attach($hotel_uuid, $package);
            }
        }
    }

    public function airports($wp)
    {
        $arrangements = Arrangement::where('creation_method', 'automatic')->get();
        foreach ($arrangements as $a) {
            print "$a->name <br />";
            $old_airports = ArrangementDistance::find($a->old_id)->arrangement->airports;
            foreach ($old_airports as $airport) {
                print "&nbsp;&nbsp;&nbsp;&nbsp; $airport->name <br />";
                $package = $airport->package->toArray();
                $airport_uuid = $package['airport_uuid'];
                $arrangement_uuid = $a->uuid;
                array_shift($package);
                array_shift($package);
                array_pop($package);
                array_pop($package);

                if (ArrangementAirport::where('airport_uuid', $airport_uuid)->where('arrangement_uuid', $arrangement_uuid)->count() > 0) {
                    continue;
                }
                $a->airports()->attach($airport_uuid, $package);
            }
        }
    }

    public function show(){
        return "Show of the copy controller";
    }
}
