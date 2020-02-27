<?php

namespace App\Http\Controllers\Bhr;

use App\Ambassador;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\LibraryTrait;
use Illuminate\Http\Request;
use Ramsey\Uuid\Uuid;

class AmbassadorController extends Controller
{
    use LibraryTrait;
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($wp)
    {
        $ambassadors = Ambassador::where('webprofile_uuid', $wp->uuid)->get();
        return view('bhr.ambassadors.index', compact('wp', 'ambassadors'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($wp)
    {
        return view('bhr.ambassadors.form', compact('wp'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($wp, Request $request)
    {
        $url_slug = \Str::slug("{$request->first_name} {$request->last_name}");

        $ambassador = new Ambassador();
        $ambassador->uuid = Uuid::uuid4()->toString();
        $ambassador->webprofile_uuid = config('app.uuid');
        $ambassador->first_name = $request->first_name;
        $ambassador->last_name = $request->last_name;
        $ambassador->url_slug = $url_slug;
        $ambassador->bio = $request->bio;
        $ambassador->page_content = $request->page_content;
        $ambassador->socials = $request->socials;
        $ambassador->offline = checkbox($request->offline);
        $ambassador->concept = checkbox($request->concept);
        $ambassador->position = 0;

        $saved = $ambassador->save();
        if ($saved) {
            if($lib = $this->createLibrary(Ambassador::class, $ambassador->type, $ambassador->uuid)){
                $ambassador->library_uuid = $lib;
                $ambassador->save();
            }
            return redirect()->route('bhr-ambassadors-home', ['wp' => $wp])->with('success', ucfirst(__('ambassador has been saved successfuly')));
        }

        return abort(500);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($wp, Ambassador $ambassador)
    {
        return view('bhr.ambassadors.show', compact('wp', 'ambassador'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($wp, Ambassador $ambassador)
    {
        $selection[] = 'Select an image..';
        foreach ($ambassador->files as $file) {
            $selection[$file->path] = $file->description;
        }

        return view('bhr.ambassadors.form', compact('wp', 'ambassador', 'selection'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($wp, Request $request, Ambassador $ambassador)
    {
        $url_slug = \Str::slug("{$request->first_name} {$request->last_name}");

        $ambassador->first_name = $request->first_name;
        $ambassador->last_name = $request->last_name;
        $ambassador->url_slug = $url_slug;
        $ambassador->bio = $request->bio;
        $ambassador->images = $request->images;
        $ambassador->page_content = $request->page_content;
        $ambassador->socials = $request->socials;
        $ambassador->offline = checkbox($request->offline);
        $ambassador->concept = checkbox($request->concept);

        $saved = $ambassador->save();
        if ($saved) {
            if (is_null($ambassador->library_uuid)) {
                if($lib = $this->createLibrary(Ambassador::class, $ambassador->type, $ambassador->uuid)){
                    $ambassador->library_uuid = $lib;
                    $ambassador->save();
                }
            }
            return redirect()->route('bhr-ambassadors-home', ['wp' => $wp])->with('success', ucfirst(__('ambassador has been saved successfuly')));
        }

        return abort(500);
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
