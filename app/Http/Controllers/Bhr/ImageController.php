<?php

namespace App\Http\Controllers\Bhr;

use App\File;
use App\Library;
use Illuminate\Http\Request;
use App\Http\Traits\Bhr\FileTrait;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\LibraryTrait;

class ImageController extends Controller
{
    use FileTrait;
    use LibraryTrait;

    public function index(Library $lib){
        $images = $lib->images;
        $model = $lib->of;
        return view('bhr.images.index', compact('lib','images','model'));
    }

    public function images(Library $lib){
        // TODO: Afbeeldingen formulier maken en laten zien
        $model = $lib->of;
        return view('bhr.images.image-form', compact('lib', 'model'));
    }

    public function updateImages(Library $lib, Request $request){
        // TODO: Update actie die de model aanpast die bij de library hoort.
        $model = $lib->model::find($lib->key);

        $model->header = $request->header;
    }

    public function slider(Library $lib){
        // TODO: Formulier maken met sortable die een actie doorgeeft voor een slider column.
        $model = $lib->of;
        return view('bhr.images.slider', compact('lib', 'model'));
    }

    public function migrateSlides(Library $lib){
        
        $slides = File::where('optimized_for', 'slide')->get();

        foreach ($slides as $slide) {
            if (is_null($slide)) {
                print "- No slide found.<br>";
                continue;
            }

            if (is_null($slide->library)) {
                print "-- No library found for $slide->name <br>";
                continue;
            }

            if (is_null($slide->library->of)) {
                print "--- No Model found for the library of $slide->name <br>";
                continue;
            }

            if (is_null($slide->library->of->destination)) {
                print "---- No destination found for the model of the library of $slide->name <br>";
                continue;
            }

            $destination = $slide->library->of->destination;
            $slider_arrangement = $slide->library->of;

            foreach($destination->arrangements as $arrangement){

                if($arrangement === $slider_arrangement){
                    continue;
                }

                // print "Wonderful time to migrate $slide->name <br>";
                $this->copyFile($slide, $arrangement->library);
            }
        }
    }
}
