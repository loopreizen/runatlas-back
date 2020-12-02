<?php

namespace App\Console\Commands;

use App\Media;
use Exception;
use App\Library;
use Illuminate\Support\Str;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;


class RelocateImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'relocate-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to relocate the images form libraries to media';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $libraries = Library::all();
        foreach($libraries as $lib){
            echo "opening library of $lib->model : $lib->key \n";
            if($lib->files->count() <= 0)
            {
                echo "$lib->model : $lib->key has no files in it... Skipping! \n";
                continue;
            }
            
            foreach($lib->files as $file){
                $model = Str::plural(strtolower(collect(explode('\\', $lib->model))->last()));

                if ($file->category === 'doc')
                {
                    echo "Found file is a document! Not doing anything with it for now!\n";
                    continue;
                }

                switch ($file->optimized_for) {
                    case 'header':
                        $presets = Str::plural("header");
                        $preset = "header";
                        break;

                    case 'square':
                    case 'hotel':
                        $presets = Str::plural("square");
                        $preset = "square";
                        break;
                    
                    case 'display':
                        $presets = Str::plural("display-card");
                        $preset = "display-card";
                        break;

                    case 'card':
                    case 'card_image':
                        $presets = Str::plural("spotlight-card");
                        $preset = "spotlight-card";
                        break;

                    case 'slider':
                    case 'slide':
                        $presets = Str::plural("slide");
                        $preset = "slide";
                        break;

                    default:
                        $presets = Str::plural("$file->optimized_for");
                        $preset = $file->optimized_for;
                        break;
                }

                if(!Storage::disk('public')->exists($file->path))
                {
                    echo "File not found... Skipping! \n";
                    continue;
                }

                $new_path = "/$model/$presets/";
                $stream = Storage::disk('public')->readStream($file->path);

                if(Storage::disk('media')->exists("$new_path" . strtolower(collect(explode('/', $file->path))->last())))
                {
                    echo "File already copied... moving on! \n";
                    continue;
                }

                echo "cloning /storage/app/public$file->path to $new_path... \n";
                Storage::disk('media')->writeStream("$new_path" . strtolower(collect(explode('/', $file->path))->last()), $stream);

                $id = Str::random(10);

                $media = new Media();
                $media->id = $id;
                $media->name = $file->name;
                $media->cleanname = $file->cleanname;
                $media->type = $file->category === 'doc' ? 'document' : 'image';
                $media->model = strtolower(collect(explode('\\', $lib->model))->last());
                $media->preset = $preset;
                $media->path = $new_path . strtolower(collect(explode('/', $file->path))->last());
                $media->old_path = $file->path;
                $media->original_name = $file->original_name;
                $media->mime_type = $file->mime_type;
                $media->size = $file->size;
                $media->alt_text = $file->description;

                $saved = $media->save();
                if(!$saved){
                    echo "Saving failed for some reason... \n";
                    throw new Exception('SAVE FAILED');
                    die();
                }

                echo "$id : $file->name has been saved succesfully! \n\n";

            }
        }

        return 0;
    }
}
