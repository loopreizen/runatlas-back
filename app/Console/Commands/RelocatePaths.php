<?php

namespace App\Console\Commands;

use App\File;
use App\Media;
use App\Library;
use Illuminate\Console\Command;

class RelocatePaths extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'relocate-paths';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Relocate the paths on every Model with a library';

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
        foreach ($libraries as $lib):
            echo "opening library of $lib->model : $lib->key \n";

            if ($lib->files->count() <= 0) 
            {
                echo "\t$lib->model : $lib->key has no files in it... Skipping! \n\n";
                continue;
            }

            $entity = $lib->of;

            if ($entity === null)
            {
                echo "\tNo entity found. \n\n";
                continue;
            }

            if (is_null($entity->images))
            {
                echo "No images found by entity. \n\n";
                continue;
            }
            
            $collection = collect($entity->images);
            foreach($entity->images as $image_key => $image_path):
                $new_media = Media::where('path', $image_path)->first(['path', 'preset']);
                if ($new_media === null)
                {
                    echo "No media found for $image_path \n";
                    continue;
                }

                $collection[$new_media->preset] = $new_media->path;
            endforeach;

            $entity->images = $collection;
            $entity->save();

        endforeach;
        return 0;
    }
}
