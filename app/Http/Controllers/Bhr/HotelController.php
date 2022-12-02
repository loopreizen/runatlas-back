<?php

namespace App\Http\Controllers\Bhr;

use App\Hotel;
use App\Media;
use App\BasSupplier;
use Ramsey\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Traits\Bhr\FormatGeo;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\LibraryTrait;

class HotelController extends Controller
{
    use FormatGeo;
    use LibraryTrait;

    public function index($d)
    {
        $hotels = Hotel::where('destination_uuid', $d->uuid)->orderBy('created_at')->get();
        return view('bhr.hotels.index', compact('d', 'hotels'));
    }

    public function show($d, Hotel $hotel)
    {
        return view('bhr.hotels.show', compact('d','hotel'));
    }

    public function create($d)
    {
        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }
        
        return view('bhr.hotels.form', compact('d', 'bas_suppliers'));
    }

    public function store($d, Request $request)
    {
        $h = new Hotel();

        $h->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $request->name.$d->uuid)->toString();
        $h->destination_uuid = $d->uuid;
        $h->name = $request->name;
        $h->cleanname = Str::slug($request->name);
        $h->bas_supplier = $request->bas_supplier;
        $h->stars = $request->stars;
        $h->offline = $request->offline === 'on' ? true : false ;
        $h->concept = $request->concept === 'on' ? true : false ;
        $h->allotment = $request->allotment === 'on' ? true : false ;
        $h->geo = $this->formatGeo(urlencode($request->address));
        $h->description = $request->description;
        // $h->including = $request->including;
        // $h->excluding = $request->excluding;

        $saved = $h->save();

        // if ($saved){
        //     if ($lib = $this->createLibrary(Hotel::class, $h->name, $h->uuid)){
        //         $h->library_uuid = $lib;
        //         $h->save();
        //     }
        // }

        return redirect()->route('bhr-hotels-home', $d->uuid)->with('success', ucfirst(__('hotel saved').'!'));

    }

    public function edit($d, Hotel $hotel)
    {
        $squares[] = "Select a square...";
        foreach (Media::where('model', 'hotel')->squares() as $square) {
            $squares[$square->path] = $square->name;
        }


        $selection[] = 'Select an image..';
        foreach ($hotel->files as $file) {
            if ($file->category === 'img') {
                $selection[$file->path] = $file->description;
            }
        }

        $suppliers = BasSupplier::select('code', 'brand')->get();
        foreach ($suppliers as $sup) {
            $bas_suppliers[$sup->code] = "$sup->code - $sup->brand";
        }

        return view('bhr.hotels.form', compact('d', 'hotel', 'selection', 'squares', 'bas_suppliers'));
    }

    public function update($d, Request $request, Hotel $hotel)
    {
        $geo  = ($hotel->geo->address !== $request->address) ? $this->formatGeo(urlencode($request->address)) : $hotel->geo;

        $hotel->name = $request->name;
        $hotel->cleanname = Str::slug($request->name);
        $hotel->bas_supplier = $request->bas_supplier;
        $hotel->stars = $request->stars;
        $hotel->offline = $request->offline === 'on' ? true : false ;
        $hotel->concept = $request->concept === 'on' ? true : false ;
        $hotel->allotment = $request->allotment === 'on' ? true : false ;
        $hotel->geo = $geo;
        $hotel->images = $request->images;
        $hotel->description = $request->description;
        // $hotel->including = $request->including;
        // $hotel->excluding = $request->excluding;

        $saved = $hotel->save();

        // if (is_null($hotel->library_uuid)){
        //     if($lib = $this->createLibrary(Hotel::class, $hotel->name, $hotel->uuid)){
        //         $hotel->library_uuid = $lib;
        //         $hotel->save();
        //     }
        // }

        return redirect()->route('bhr-hotels-home', $d->uuid)->with('success', ucfirst(__('hotel saved').'!'));
    }

    public function destroy($d, Hotel $hotel)
    {
        $hotel->delete();
        return redirect()->route('bhr-hotels-home', [$d->uuid])->with('info', ucfirst(__('Hotel has been deleted!')));
    }
}