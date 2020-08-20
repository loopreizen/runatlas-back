<?php

namespace App\Http\Controllers\Bhr;

use App\Http\Controllers\Controller;
use App\WebProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class WebProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $webprofiles = WebProfile::orderBy('created_at')->get();
        return view('bhr.webprofiles.index', compact('webprofiles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('bhr.webprofiles.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $wp = new WebProfile();

        $wp->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $request->name)->toString();

        $wp->name = $request->name;
        $wp->cleanname = Str::slug($request->name);
        $wp->locale = $request->locale;
        $wp->language = substr($request->locale, 0, 2);
        $wp->type = $request->type;
        $wp->url = $request->url;
        $wp->default_title = $request->default_title;
        $wp->default_description = $request->default_description;
        $wp->code = $request->code;
        $wp->top_five = $request->top_five;
        $wp->categories = $request->categories;
        $wp->destination_spotlight = $request->destination_spotlight;

        $wp->save();

        return redirect()->route('bhr-webprofiles-home')->with('success', strtoupper(__('webprofile saved')));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(WebProfile $wp)
    {
        return view('bhr.webprofiles.show', compact('wp'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(WebProfile $wp)
    {
        return view('bhr.webprofiles.form')->with('wp', $wp);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, WebProfile $wp)
    {
        $wp->name = $request->name;
        $wp->cleanname = Str::slug($request->name);
        $wp->locale = $request->locale;
        $wp->language = substr($request->locale, 0, 2);
        $wp->type = $request->type;
        $wp->url = $request->url;
        $wp->default_title = $request->default_title;
        $wp->default_description = $request->default_description;
        $wp->code = $request->code;
        $wp->top_five = $request->top_five;
        $wp->categories = $request->categories;
        $wp->destination_spotlight = $request->destination_spotlight;

        $wp->save();

        return redirect()->route('bhr-webprofiles-home')->with('success', strtoupper(__('webprofile saved')));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
