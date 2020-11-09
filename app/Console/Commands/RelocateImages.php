<?php

namespace App\Console\Commands;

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
                switch ($file->optimized_for) {
                    case 'header':
                        $preset = Str::plural("header");
                        break;

                    case 'square':
                    case 'hotel':
                        $preset = Str::plural("square");
                        break;
                    
                    case 'display':
                        $preset = Str::plural("display-card");
                        break;

                    case 'card':
                    case 'card_image':
                        $preset = Str::plural("spotlight-card");
                        break;

                    case 'slider':
                    case 'slide':
                        $preset = Str::plural("slide");
                        break;

                    default:
                        $preset = $file->optimized_for;
                        break;
                }

                if(!Storage::disk('public')->exists($file->path))
                {
                    echo "File not found... Skipping!";
                    continue;
                }

                $new_path = "/$model/$preset/";
                $stream = Storage::disk('public')->readStream($file->path);
                if(Storage::disk('media')->exists("$new_path" . strtolower(collect(explode('/', $file->path))->last())))
                {
                    echo "File already copied... moving on!";
                    continue;
                }

                echo "cloning /storage/app/public$file->path to $new_path \n";
                Storage::disk('media')->writeStream("$new_path" . strtolower(collect(explode('/', $file->path))->last()), $stream);
                

            }
        }
        //TODO: Fetch all libraries
        //TODO: Fetch the files associated with them
        //TODO: Relocate them to their new homes

        return 0;
    }
}
