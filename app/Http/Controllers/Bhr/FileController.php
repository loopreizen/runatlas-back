<?php

namespace App\Http\Controllers\Bhr;

use App\File;
use App\Http\Controllers\Controller;
use App\Http\Traits\Bhr\FileTrait;
use App\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

class FileController extends Controller
{

    use FileTrait;

    public function index(Library $lib)
    {
        $files = $lib->files;
    	return view('bhr.files.index', compact('lib', 'files'));
    }

    public function create(Library $lib)
    {
    	return view('bhr.files.form', compact('lib'));
    }

    public function show(Library $lib, File $file)
    {
        return view('bhr.files.show', compact('lib', 'file'));
    }

    public function store(Library $lib, Request $request)
    {

        $this->validate($request, [
            'file' => 'max:5120|required',
            'name' => 'required',
        ]);
        
        $ext = $request->file->getClientOriginalExtension();
        $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()).".$ext";
        $path = "/".strtolower(collect(explode('\\', $lib->model))->last())."/$lib->key";
        
        $this->uploadFile($request, $ext, $filename, $path);
        
        $file = new File();
        $file->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $request->file->getClientOriginalName().$request->file->getMimeType().$lib->uuid)->toString();
        $file->library_uuid = $lib->uuid;
        $file->name = $request->name ?? $request->file->getClientOriginalName();
        $file->cleanname = Str::slug($request->name ?? $request->file->getClientOriginalName());
        $file->category = $request->category;
        $file->optimized_for = $request->optimized_for;
        $file->path = $path."/".$filename;
        $file->original_name = $request->file->getClientOriginalName();
        $file->mime_type = $request->file->getMimeType();
        $file->size = $request->file->getSize();
        $file->description = $request->name;
        
        $saved = $file->save();
        if (!$saved) {
            return "ERROR WHILE UPLOADING FILE";
        }
        return redirect()->route('bhr-files-home', [$lib->uuid])->with('success', ucfirst(__('file uploaded successfuly')));
    }

    public function edit(Library $lib, File $file)
    {
        return view('bhr.files.form', compact('lib', 'file'));
    }

    public function update(Library $lib, Request $request, File $file)
    {
        $this->validate($request, [
            'file' => 'max:5120',
            'name' => 'required',
        ]);

        if ($request->hasFile('file')) {

            Storage::disk('public')->delete($file->path);

            $file->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $request->file->getClientOriginalName().$request->file->getMimeType().$lib->uuid)->toString();
            $file->name = $request->name ?? $request->file->getClientOriginalName();
            $file->cleanname = Str::slug($request->name ?? $request->file->getClientOriginalName());

            $ext = $request->file->getClientOriginalExtension();
            $filename = Str::slug($request->name ?? $request->file->getClientOriginalName()).".$ext";
            $path = "/".strtolower(collect(explode('\\', $lib->model))->last())."/$lib->key";

            $this->uploadFile($request, $ext, $filename, $path);

            $file->path = $path."/".$filename;
            $file->original_name = $request->file->getClientOriginalName();
            $file->mime_type = $request->file->getMimeType();
            $file->size = $request->file->getSize();
        
        }else{
            $file->uuid = Uuid::uuid5(Uuid::NAMESPACE_DNS, $request->original_name.$request->mim_type.$lib->uuid)->toString();
            $file->name = $request->name;
            $file->cleanname = Str::slug($request->name);

        }
        $file->description = $request->name;
        $file->optimized_for = $request->optimized_for;
        $file->category = $request->category;

        $saved = $file->save();
        if ($saved) {
            return redirect()->route('bhr-files-home', [$lib->uuid])->with('success', ucfirst(__('file uploaded successfuly')));
        }
    }

    public function destroy(Library $lib, Request $request, File $file){
        Storage::disk('public')->delete($request->path);
        $file->delete();

        return redirect()->route('bhr-files-home', $lib->uuid)->with('success', ucfirst(__('the file has been deleted')));
    }

    public function dump(){
        $files = File::where('optimized_for', 'slide')->orWhere('optimized_for', 'slider')->get();
        print ('Total:' . $files->count(). "<br><br>");
        foreach ($files as $file) {
            if(empty($file->library->of)){
                continue;
            }
            switch ($file->library->model) {
                case 'App\Arrangement':
                    print("Arrangement image <br>");
                    print($file->name . " - created at: $file->created_at <br>");
                    print "<img src=\"/storage$file->path\"> <br>";
                    print($file->path . "<br>");
                    print($file->optimized_for . "<br>");
                    print($file->library->key . "<br>");
                    print($file->library->of->name . "<br>");
                    print($file->library->of->destination->name . "<br>");
                    foreach ($file->library->of->destination->arrangements as $relative){
                        if($file->library->of->uuid === $relative->uuid){
                            continue;
                        }
                        print "$relative->name:";
                    }
                    // dd($file->library->of->destination->arrangements);
                    // dd($file->library->of->distances);
                    break;

                case 'App\Destination':
                    print("Destination image<br>");
                    print($file->name . "<br>");
                    print($file->path . "<br>");
                    print($file->optimized_for . "<br>");
                    print($file->library->key . "<br>");
                    print($file->library->of->name . "<br>");
                    break;

                case 'App\ArrangementDistance':
                    print("Arrangement Distance image<br>");
                    print($file->name . "<br>");
                    print($file->path . "<br>");
                    print($file->optimized_for . "<br>");
                    print($file->library->key . "<br>");
                    print($file->library->of->name . "<br>");
                    break;
            }
            print "<br><br>";
        }
    }
}
