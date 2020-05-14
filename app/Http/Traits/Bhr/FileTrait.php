<?php 

namespace App\Http\Traits\Bhr;

use App\File;
use App\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Ramsey\Uuid\Uuid;

trait FileTrait
{
	public function uploadFile(Request $request, $ext, $filename, $path)
	{
        switch ($request->category) {
            case 'doc':
                Storage::disk('public')->putFileAs($path, $request->file, $filename);
                logger("$filename should be moved to $path");
                break;
            
            case 'img':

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
    }
    
    public function moveFiles(Library $old, Library $new){
        foreach($old->files as $file){
            echo "old file \r\n";
            dump($file);
        }

        foreach($new->files as $new_file){
            echo "New file \r\n";
            dump($new_file);
        }
    }
}