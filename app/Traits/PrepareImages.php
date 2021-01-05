<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Intervention\Image\Facades\Image;

Trait PrepareImages
{
    public function prepareImage(UploadedFile $file, $preset)
    {
        switch ($preset) {
            case 'header':
                $img = Image::make($file)
                    ->fit(1920, 500, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'teaser':
                $img = Image::make($file)
                    ->fit(1080, 300, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'slide':
                $img = Image::make($file)
                    ->fit(770, 385, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'square':
                $img = Image::make($file)
                    ->fit(500, 500, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'splash-v':
                $img = Image::make($file)
                    ->fit(300, 500, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'splash-h':
                $img = Image::make($file)
                    ->fit(500, 300, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'display':
                $img = Image::make($file)
                    ->fit(460, 250, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'display-card':
                $img = Image::make($file)
                    ->fit(460, 250, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'card':
                $img = Image::make($file)
                    ->fit(375, 405, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            case 'spotlight-card':
                $img = Image::make($file)
                    ->fit(375, 405, function ($contraint) {
                        $contraint->aspectRatio();
                    });
                break;

            default:
                $img = Image::make($file);
                break;
        }

        return $img;
    }
}