<?php

namespace App\Http\Controllers\Bhr;

use App\File;
use App\Http\Controllers\Controller;
use App\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Ramsey\Uuid\Uuid;

class FileController extends Controller
{
    public function index(Library $lib)
    {
        $files = $lib->files;
    	return view('bhr.files.index', compact('lib', 'files'));
    }

    public function create(Library $lib)
    {
    	return view('bhr.files.form', compact('lib'));
    }

    public function show(Library $lib, File $file)
    {
        return view('bhr.files.show', compact('lib', 'file'));
    }

    public function store(Library $lib, Request $request)
    {
        $this->validate($request, [
            'file' => 'max:5120',
        ]);

        $ext = $request->file->getClientOriginalExtension();
        $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()).".$ext";
        $path = "/".strtolower(collect(explode('\\', $lib->model))->last())."/$lib->key";

        switch ($request->category) {
            case 'doc':
                Storage::disk('public')->putFileAs($path, $request->file, $filename);
                logger("$filename should be moved to $path");
                break;
            
            case 'img':
                $img = Image::make($request->file);

                switch ($request->optimized_for) {
                    case 'header':
                        $img = Image::make($request->file)
                                    ->fit(1920, 500, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

                    case 'teaser':
                        $img = Image::make($request->file)
                                    ->fit(1080, 300, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

                    case 'slide':                    
                    case 'slider':
                        $img = Image::make($request->file)
                                    ->fit(770, 385, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

                    case 'hotel':
                    case 'square':
                        $img = Image::make($request->file)
                                    ->fit(500, 500, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

                    case 'splash-v':
                        $img = Image::make($request->file)
                                    ->fit(300, 500, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

                    case 'splash-h':
                        $img = Image::make($request->file)
                                    ->fit(500, 300, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

                    case 'display':
                        $img = Image::make($request->file)
                                    ->fit(460, 250, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

                    case 'card_image':
                        $img = Image::make($request->file)
                                    ->fit(375, 405, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

                    default:
                        $img = Image::make($request->file);
                        break;
                }
                
                Storage::disk('public')->put("$path/$filename", (string) $img->encode());
                logger("$filename should be moved to $path");
                break;
        }

    	$file = new File();
        $file->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $request->name.$request->file->getMimeType().$lib->uuid)->toString();
        $file->library_uuid = $lib->uuid;
        $file->name = $request->name ?? $request->file->getClientOriginalName();
        $file->cleanname = Str::slug($request->name ?? $request->file->getClientOriginalName());
        $file->category = $request->category;
        $file->optimized_for = $request->optimized_for;
        $file->path = $path."/".$filename;
        $file->original_name = $request->file->getClientOriginalName();
        $file->mime_type = $request->file->getMimeType();
        $file->size = $request->file->getSize();
        $file->description = $request->description;

        $saved = $file->save();

        return redirect()->route('bhr-files-home', [$lib->uuid])->with('success', ucfirst(__('file uploaded successfuly')));
    }

    public function edit(Library $lib, File $file)
    {
        return view('bhr.files.form', compact('lib', 'file'));
    }

    public function update(Library $lib, Request $request, File $file)
    {
        $this->validate($request, [
            'file' => 'max:2048',
        ]);

        $name_changed = ($file->name !== $request->name);
        if ($name_changed){
            Storage::disk('public')->delete($file->path);
            
            $file->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $request->name.$request->file->getMimeType().$lib->uuid)->toString();
            $file->name = $request->name ?? $request->file->getClientOriginalName();
            $file->cleanname = Str::slug($request->name ?? $request->file->getClientOriginalName());
        }

        $ext = $request->file->getClientOriginalExtension();
        $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()).".$ext";
        $path = "/".strtolower(collect(explode('\\', $lib->model))->last())."/$lib->key";

        switch ($request->category) {
            case 'doc':
                Storage::disk('public')->putFileAs($path, $request->file, $filename);
                logger("$filename should be moved to $path");
                break;
            
            case 'img':
                $img = Image::make($request->file);
                // ->fit(500, 333, function($contraint){
                //     $contraint->aspectRatio();
                // });
                Storage::disk('public')->put("$path/$filename", (string) $img->encode());
                logger("$filename should be moved to $path");
                break;
        }

        $file->category = $request->category;
        $file->optimized_for = $request->optimized_for;
        $file->path = $path."/".$filename;
        $file->original_name = $request->file->getClientOriginalName();
        $file->mime_type = $request->file->getMimeType();
        $file->size = $request->file->getSize();
        $file->description = $request->description;

        $saved = $file->save();
        if ($saved) {
            return redirect()->route('bhr-files-home', [$lib->uuid])->with('success', ucfirst(__('file uploaded successfuly')));
        }
    }
}
