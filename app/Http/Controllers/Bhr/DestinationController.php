<?php

namespace App\Http\Controllers\Bhr;

use App\Media;
use App\Destination;
use Ramsey\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\LibraryTrait;
use App\Repositories\Bhr\WebProfileRepository;

class DestinationController extends Controller
{
    use LibraryTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($wp)
    {
        $destinations = Destination::where('webprofile_uuid', $wp->uuid)->orderBy('name')->get();
        return view('bhr.destinations.index', compact('wp', 'destinations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($wp)
    {
        return view('bhr.destinations.form', compact('wp'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $wp)
    {
        if(!is_null($request->spotlight)){
            $other_destination = Destination::where('webprofile_uuid', $wp->uuid)->where('spotlight', $request->spotlight)->first();
            if ($other_destination !== null) {
                $other_destination->spotlight = null;
                $other_destination->save();
            }
        }

        $d = new Destination();

        $d->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $request->name.$wp->uuid)->toString();
        $d->webprofile_uuid = $wp->uuid;
        $d->name = $request->name;
        $d->country = ucfirst($request->country);
        $d->country_isocode = strtoupper($request->country_isocode);
        $d->description = $request->description;
        $d->cleanname = Str::slug($request->name);
        $d->spotlight = $request->spotlight;
        $saved = $d->save();

        if ($saved){
            if ($lib = $this->createLibrary('App\Destination', $d->name, $d->uuid)){
                $d->library_uuid = $lib;
                $d->save();
            }
        }

        return redirect()->route('bhr-destinations-home', $wp->uuid)->with('success', ucfirst(__('destination saved').'!'));

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($wp, Destination $destination)
    {
        return view('bhr.destinations.show', compact('wp', 'destination'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($wp, Destination $destination)
    {
        $headers[] = "Select a header...";
        foreach (Media::where('model', 'destination')->headers() as $header) {
            $headers[$header->path] = $header->name;
        }

        $cards[] = "Select a card...";
        foreach (Media::where('model', 'destination')->display() as $card) {
            $cards[$card->path] = $card->name;
        }

        $selection[] = 'Select an image..';
        foreach ($destination->files as $file) {
            $selection[$file->path] = $file->description;
        }
        return view('bhr.destinations.form', compact('wp', 'destination', 'selection', 'cards', 'headers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($wp, Request $request, Destination $destination)
    {
        if (!is_null($request->spotlight)) {
            $other_destination = Destination::where('webprofile_uuid', $wp->uuid)->where('spotlight', $request->spotlight)->first();
            if($other_destination !== null){
                $other_destination->spotlight = $destination->spotlight;
                $other_destination->save();
            }
        }

        $d = $destination;

        $d->name = $request->name;
        $d->cleanname = Str::slug($request->name);
        $d->country = ucfirst($request->country);
        $d->country_isocode = strtoupper($request->country_isocode);
        $d->concept = checkbox($request->concept);
        $d->offline = checkbox($request->offline);
        $d->description = $request->description;
        $d->images = $request->images;
        $d->spotlight = $request->spotlight;
        $saved = $d->save();

        if (is_null($d->library_uuid)){
            if ($lib = $this->createLibrary('App\Destination', $d->name, $d->uuid)){
                $d->library_uuid = $lib;
                $d->save();
            }
        }

        return redirect()->route('bhr-destinations-home', $wp->uuid)->with('success', ucfirst(__('destination saved').'!'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($wp, Destination $destination)
    {
        if(!$destination->arrangements->count() > 0 && !$destination->hotels->count() > 0){
            $destination->delete();
            return redirect()->route('bhr-destinations-home', [$wp->uuid])->with('info', ucfirst(__('destination deleted') . '!'));
        }

        return redirect()->route('bhr-destinations-home', [$wp->uuid])->with('warning', ucfirst(__('Destination can not be deleted.. because it still has arrangements|hotels linked to them')));
    }
}
