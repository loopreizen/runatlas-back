<?php

namespace App\Http\Controllers\Bhr;

use App\Media;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Eloquent\MediaRepository;
use App\Traits\PrepareImages;

class MediaController extends Controller
{

    use PrepareImages;

    protected $models;
    protected $mediaRepository;

    public function __construct(MediaRepository $mediaRepository)
    {
        $this->mediaRepository = $mediaRepository;
        $this->models = ["arrangement" => [
            "header", "slide", "spotlight-card", "square", "map"
        ], 
        "destination" => [
            "header", "display-card", "slide"
        ], 
        "hotel" => [
            "square"
        ],
        "pages" => [
            "header"
        ]];

        $this->presets = [
            'header' => "(1920x500) Header",
            'slide' => "(770x385) Slide",
            'square' => "(500x500) Square",
            'display-card' => "(460x250) Display Card",
            'spotlight-card' => "(375x405) Spotlight Card",
            'map' => "Race map (No special treatment)",
        ];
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
        $preset = $request->preset;

        if (!array_key_exists($model, $this->models)) {
            throw new Exception("No valid model has been picked.");
        }

        foreach ($this->models[$model] as $preset_option){
            $preset_options[$preset_option] = $this->presets[$preset_option];
        }

        $options = $this->models[$model];
        return view('media.form', compact('model', 'preset', 'options', 'preset_options'));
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

        $path = "/" . Str::plural($request->model) . "/" . Str::plural($request->preset);

        if($request->type === 'document'){
            $ext = $request->file->getClientOriginalExtension();
            $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()) . "_$id.$ext";
            Storage::disk('documents')->putFileAs($path, $request->file, $filename);
        }else{
            $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()) . "_$id.webp";
            $img = $this->prepareImage($request->file, $request->preset);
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
        $media = $this->mediaRepository->fetchImageList($model, $preset);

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
        
        foreach ($this->models[$media->model] as $preset_option) {
            $preset_options[$preset_option] = $this->presets[$preset_option];
        }

        return view('media.form', compact('media', 'preset_options'));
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

        // $ext = $request->file->getClientOriginalExtension();
        // $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()) . "_$media->id.$ext";
        // $path = "/" . Str::plural($media->model) . "/" . Str::plural($request->preset);

        // if ($request->type === 'document') {
        //     Storage::disk('documents')->putFileAs($path, $request->file, $filename);
        // } else {
        //     $img = $this->prepareImage($request->file, $request->preset);
        //     Storage::disk('media')->put("$path/$filename", (string) $img->encode());
        // }

        $path = "/" . Str::plural($media->model) . "/" . Str::plural($request->preset);

        if($request->type === 'document'){
            $ext = $request->file->getClientOriginalExtension();
            $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()) . "_$media->id.$ext";
            Storage::disk('documents')->putFileAs($path, $request->file, $filename);
        }else{
            $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()) . "_$media->id.webp";
            $img = $this->prepareImage($request->file, $request->preset);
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
