<?php

namespace App\Http\Controllers\Bhr;

use App\Page;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Ramsey\Uuid\Uuid;

class PageController extends Controller
{
    public function index($wp)
    {
        $pages = Page::all();
    	return view('bhr.pages.index', compact('wp', 'pages'));
    }

    public function show($wp, Page $page)
    {
    	return view('bhr.pages.show', compact('wp', 'page'));
    }

    public function create($wp)
    {
    	return view('bhr.pages.form', compact('wp'));
    }

    public function store($wp, Request $request)
    {
    	$page = new Page();
        $page->webprofile_uuid = $wp->uuid;
        $page->name = $request->name;
        $page->cleanname = \Str::slug($request->name);
        $page->url_slug = \Str::slug("{$request->type} {$request->cleanname}");
        $page->type = $request->type;
        $page->content = $request->content;
        $page->concept = $request->concept;
        $page->offline = $request->offline;

        $page->save();

        return redirect()->route('bhr-pages-edit', [$wp->uuid, $page->id])->with('success',ucfirst(__('page has been saved'))."!");
    }

    public function edit($wp, Page $page)
    {
    	return view('bhr.pages.form', compact('wp'));
    }

    public function update($wp, Request $request, Page $page)
    {
    	//
    }

    public function destroy()
    {
    	// Do nothing
    }
}
