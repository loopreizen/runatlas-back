<?php 

namespace App\Http\Traits\Bhr;

use App\File;
use App\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
                        $img = Image::make($request->file)
                                    ->fit(770, 385, function($contraint){
                                    $contraint->aspectRatio();
                                });
                        break;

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

                    case 'card':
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
    
    public function copyFilesBetweenLibraries(Library $oldLibrary, Library $newLibrary){
        $new_location = "/" . strtolower(collect(explode('\\', $newLibrary->model))->last()) . "/$newLibrary->key";

        foreach($oldLibrary->files as $file){
            $old_filename = strtolower(collect(explode('/', $file->path))->last());

            if (Storage::disk('public')->exists($new_location . '/' . $old_filename)) {
                print "$new_location/$old_filename: skip. File already exists.<br>";
                continue;
            }
            # Copy the file

            $exists = Storage::disk('public')->exists($file->path); // Check
            if ($exists) {
                Storage::disk('public')->copy($file->path, $new_location.'/'.$old_filename);
                print "$new_location/$old_filename Copied!<br>";
                # Save the file in database!
                $nf = new File();
                $nf->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $file->original_name . $file->mime_type . $newLibrary->uuid)->toString();
                $nf->library_uuid = $newLibrary->uuid;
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
    }

    public function copyFile(File $fileToCopy, Library $libToCopyTo){
        $new_location = "/".strtolower(collect(explode('\\', $libToCopyTo->model))->last()) . "/$libToCopyTo->key";

        if(Storage::disk('public')->exists($new_location.'/'. strtolower(collect(explode('\\', $fileToCopy->path))->last()))){
            print "$new_location/$fileToCopy->name already exists. Skipping...<br>";
            return;
        }

        if(!Storage::disk('public')->exists($fileToCopy->path)){
            print "$fileToCopy->name does not exist anymore.. <br>";
            return;
        }

        $newFileUuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $fileToCopy->original_name . $fileToCopy->mime_type . $libToCopyTo->uuid)->toString();

        if(File::find($newFileUuid)){
            print "$fileToCopy->name already exists in database!<br>";
            return;
        }

        Storage::disk('public')->copy($fileToCopy->path, $new_location.'/'. strtolower(collect(explode('\\', $fileToCopy->path))->last()));
        print "$new_location/$fileToCopy->name Copied!<br>";

        $nf = new File();
        $nf->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $fileToCopy->original_name . $fileToCopy->mime_type . $libToCopyTo->uuid)->toString();
        $nf->library_uuid = $libToCopyTo->uuid;
        $nf->name = $fileToCopy->name;
        $nf->cleanname = $fileToCopy->cleanname;
        $nf->category = $fileToCopy->category;
        $nf->optimized_for = $fileToCopy->optimized_for;
        $nf->path = "$new_location/" . strtolower(collect(explode('\\', $fileToCopy->path))->last());
        $nf->original_name = $fileToCopy->original_name;
        $nf->mime_type = $fileToCopy->mime_type;
        $nf->size = $fileToCopy->size;
        $nf->description = $fileToCopy->description;

        $saved = $nf->save();

        if (!$saved){
            return "ERROR! FILE COULD NOT BE SAVED";
        }

        return "Copied and saved!<br>";

    }

    public function moveFile(File $fileToMove, Library $libToCopyTo){
        $new_location = "/" . strtolower(collect(explode('\\', $libToCopyTo->model))->last()) . "/$libToCopyTo->key";

        if (Storage::disk('public')->exists($fileToMove->path, $new_location . '/' . $fileToMove->name)) {
            print "$new_location/$fileToMove->name already exists. Skipping...<br>";
            return;
        }

        Storage::disk('public')->move($fileToMove->path, $new_location . '/' . $fileToMove->name);
        print "$new_location/$fileToMove->name Copied!<br>";

        $nf = new File();
        $nf->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $fileToMove->original_name . $fileToMove->mime_type . $libToCopyTo->uuid)->toString();
        $nf->library_uuid = $libToCopyTo->uuid;
        $nf->name = $fileToMove->name;
        $nf->cleanname = $fileToMove->cleanname;
        $nf->category = $fileToMove->category;
        $nf->optimized_for = $fileToMove->optimized_for;
        $nf->path = "$new_location/" . strtolower(collect(explode('\\', $fileToMove->path))->last());
        $nf->original_name = $fileToMove->original_name;
        $nf->mime_type = $fileToMove->mime_type;
        $nf->size = $fileToMove->size;
        $nf->description = $fileToMove->description;

        $saved = $nf->save();

        if (!$saved) {
            return "ERROR! FILE COULD NOT BE SAVED";
        }

        if(File::destroy($fileToMove->uuid) > 0){
            return "File has been moved and saved!<br>";
        }

        
    }
}