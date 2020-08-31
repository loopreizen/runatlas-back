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
    
    public function copyFiles(Library $old, Library $new){
        $new_location = "/" . strtolower(collect(explode('\\', $new->model))->last()) . "/$new->key";

        foreach($old->files as $file){
            $old_filename = strtolower(collect(explode('/', $file->path))->last());

            if (Storage::disk('public')->exists($new_location . '/' . $old_filename)) {
                print "$new_location/$old_filename: skip. File already exists.<br>";
                continue;
            }
            # Copy the file
            Storage::disk('public')->copy($file->path, $new_location.'/'.$old_filename);
            print "$new_location/$old_filename Copied!<br>";
            # Save the file in database!
            $nf = new File();
            $nf->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $file->name . $file->mime_type . $new->uuid)->toString();
            $nf->library_uuid = $new->uuid;
            $nf->name = $file->name;
            $nf->cleanname = $file->cleanname;
            $nf->category = $file->category;
            $nf->optimized_for = $file->optimized_for;
            $nf->path = "$new_location/$old_filename";
            $nf->original_name = $file->original_name;
            $nf->mime_type = $file->mime_type;
            $nf->size = $file->size;
            $nf->description = $file->description;

            $saved = $nf->save();

            if(!$saved){
                return "ERROR! FILE COULD NOT BE SAVED";
            }

            print "Copied and saved!<br>";
        }
    }

    public function deleteFile(Request $request){
        $path = $request->path;
        return $path;
    }
}