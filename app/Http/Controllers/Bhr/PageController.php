<?php

namespace App\Http\Controllers\Bhr;

use App\Page;
use App\Media;
use Ramsey\Uuid\Uuid;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function index($wp)
    {
        $pages = Page::where('webprofile_uuid', $wp->uuid)->get();
    	return view('bhr.pages.index', compact('wp', 'pages'));
    }

    public function show($wp, Page $page)
    {
    	return view('bhr.pages.show', compact('wp', 'page'));
    }

    public function create($wp)
    {
        $headers[] = "Fill the slider...";
        foreach (Media::where('model', 'pages')->headers() as $header)
        {
            $headers[$header->path] = $header->name;
        }
    	return view('bhr.pages.form', compact('wp', 'headers'));
    }

    public function store($wp, Request $request)
    {
    	$page = new Page();
        $page->webprofile_uuid = $wp->uuid;
        $page->name = $request->name;
        $page->cleanname = \Str::slug($request->name);
        $page->url_slug = \Str::slug($request->type)."/".\Str::slug($request->name);
        $page->type = $request->type;
        $page->header = $request->header;
        $page->content = $request->content;
        $page->concept = checkbox($request->concept);
        $page->offline = checkbox($request->offline);

        $page->save();

        return redirect()->route('bhr-pages-edit', [$wp->uuid, $page->id])->with('success',ucfirst(__('page has been saved'))."!");
    }

    public function edit($wp, Page $page)
    {
        $headers[] = "Fill the slider...";
        foreach (Media::where('model', 'pages')->headers() as $header)
        {
            $headers[$header->path] = $header->name;
        }
    	return view('bhr.pages.form', compact('wp', 'page', 'headers'));
    }

    public function update($wp, Request $request, Page $page)
    {
        $page->name = $request->name;
        $page->cleanname = \Str::slug($request->name);
        $page->url_slug = \Str::slug($request->type)."/".\Str::slug($request->name);
        $page->type = $request->type;
        $page->header = $request->header;
        $page->content = $request->content;
        $page->concept = checkbox($request->concept);
        $page->offline = checkbox($request->offline);

        $page->save();

        return redirect()->route('bhr-pages-edit', [$wp->uuid, $page->id])->with('success',ucfirst(__('page has been saved'))."!");
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('bhr-page-home', [$wp->uuid])->with('info', ucfirst(__('page has been removed')));
    }
}
