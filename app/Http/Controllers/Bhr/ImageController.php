<?php

namespace App\Http\Controllers\Bhr;

use App\Library;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ImageController extends Controller
{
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
}
