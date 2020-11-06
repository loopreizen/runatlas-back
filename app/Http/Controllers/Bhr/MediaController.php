<?php

namespace App\Http\Controllers\Bhr;

use App\Media;
use Exception;
use Hashids\Hashids;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Enum\MediaCategoryEnum;
use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Eloquent\MediaRepository;

class MediaController extends Controller
{
    protected $models;
    protected $mediaRepository;

    public function __construct(MediaRepository $mediaRepository)
    {
        $this->mediaRepository = $mediaRepository;
        $this->models = ["arrangement", "destination", "hotel"];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $models = $this->models;
        return view('media.index', compact('models'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $model = $request->model;

        if (!in_array($model, $this->models)) {
            throw new Exception("No valid model has been picked.");
        }

        return view('media.form', compact('model'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'file' => 'max:5120|required',
            'name' => 'required',
        ]);

        $id = Str::random(10);

        $ext = $request->file->getClientOriginalExtension();
        $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()) . "_$id.$ext";
        $path = "/" . Str::plural($request->model) . "/" . Str::plural($request->preset);

        if($request->type === 'document'){
            Storage::disk('documents')->putFileAs($path, $request->file, $filename);
        }else{
            switch($request->preset)
            {
                case 'header':
                    $img = Image::make($request->file)
                        ->fit(1920, 500, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'teaser':
                    $img = Image::make($request->file)
                        ->fit(1080, 300, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'slide':
                    $img = Image::make($request->file)
                        ->fit(770, 385, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'square':
                    $img = Image::make($request->file)
                        ->fit(500, 500, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'splash-v':
                    $img = Image::make($request->file)
                        ->fit(300, 500, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'splash-h':
                    $img = Image::make($request->file)
                        ->fit(500, 300, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'display':
                    $img = Image::make($request->file)
                        ->fit(460, 250, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'card':
                    $img = Image::make($request->file)
                        ->fit(375, 405, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                default:
                    $img = Image::make($request->file);
                    break;
            }

            Storage::disk('media')->put("$path/$filename", (string) $img->encode());
        }

        $media = new Media();
        $media->id = $id;
        $media->name = $request->name;
        $media->cleanname = Str::slug($request->name);
        $media->type = $request->type;
        $media->model = $request->model;
        $media->preset = $request->preset;
        $media->path = "$path/$filename";
        $media->original_name = $request->file->getClientOriginalName();
        $media->mime_type =  $request->file->getMimeType();
        $media->size = $request->file->getSize();
        $media->alt_text = $request->alt_text;

        $media->save();

        return redirect()->route('bhr-media-show', [$media->id]);
    }

    /**
     * Display list of images in model
     * 
     * @param string $model
     * @param string $preset
     * @return \Illuminate\Http\Response
     */
    public function list($model, $preset){
        $media = $this->mediaRepository->featchImageList($model, $preset);

        return view('media.list', compact('media', 'model', 'preset'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Media  $media
     * @return \Illuminate\Http\Response
     */
    public function show(Media $media)
    {
        return view('media.show', compact('media'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Media  $media
     * @return \Illuminate\Http\Response
     */
    public function edit(Media $media)
    {
        return view('media.form', compact('media'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\MediaRepository  $media
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Media $media)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $request->request->add(['cleanname' => Str::slug($request->name)]);

        $media->update($request->all());

        if(!$request->hasFile('file')){
            return redirect()->route('bhr-media-show', [$media->id]);
        }

        $ext = $request->file->getClientOriginalExtension();
        $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()) . "_$media->id.$ext";
        $path = "/" . Str::plural($media->model) . "/" . Str::plural($request->preset);

        if ($request->type === 'document') {
            Storage::disk('documents')->putFileAs($path, $request->file, $filename);
        } else {
            switch ($request->preset) {
                case 'header':
                    $img = Image::make($request->file)
                        ->fit(1920, 500, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'teaser':
                    $img = Image::make($request->file)
                        ->fit(1080, 300, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'slide':
                    $img = Image::make($request->file)
                        ->fit(770, 385, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'square':
                    $img = Image::make($request->file)
                        ->fit(500, 500, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'splash-v':
                    $img = Image::make($request->file)
                        ->fit(300, 500, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'splash-h':
                    $img = Image::make($request->file)
                        ->fit(500, 300, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'display':
                    $img = Image::make($request->file)
                        ->fit(460, 250, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                case 'card':
                    $img = Image::make($request->file)
                        ->fit(375, 405, function ($contraint) {
                            $contraint->aspectRatio();
                        });
                    break;

                default:
                    $img = Image::make($request->file);
                    break;
            }

            Storage::disk('media')->put("$path/$filename", (string) $img->encode());
        }

        $media->path = "$path/$filename";
        $media->original_name = $request->file->getClientOriginalName();
        $media->mime_type =  $request->file->getMimeType();
        $media->size = $request->file->getSize();

        $media->save();

        return redirect()->route('bhr-media-show', [$media->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Media  $media
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $media = $this->mediaRepository->findOrFail($request->media);

        $model = $media->model;
        $preset = $media->preset;

        $media->delete();

        return redirect()->route('bhr-media-list', [$model, $preset])->with("Deleted successfully");
    }
}
