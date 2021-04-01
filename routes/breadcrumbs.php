<?php

/*
|--------------------------------------------------------------------------
| Backend Routes
|--------------------------------------------------------------------------
|
| Routes specific for the backoffice.
|
*/

/**
| -------------------------------------------------------------------------
| Dashboard Home
| -------------------------------------------------------------------------
*/

use App\Media;
use Illuminate\Support\Str;
use DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs;

Breadcrumbs::for('bhr-home', function($trail){
    $trail->push(strtoupper(__('dashboard')), route('bhr-home'));
});

/**
| -------------------------------------------------------------------------
| WebProfiles
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-webprofiles-home', function($trail){
    $trail->parent('bhr-home');
    $trail->push(Str::title(__('web profiles')), route('bhr-webprofiles-home'));
});

Breadcrumbs::for('bhr-webprofiles-create', function($trail){
    $trail->parent('bhr-webprofiles-home');
    $trail->push(ucfirst(__('create')), route('bhr-webprofiles-create'));
});

Breadcrumbs::for('bhr-webprofiles-show', function($trail, $webprofile){
    $trail->parent('bhr-webprofiles-home');
    $trail->push(Str::title($webprofile->name), route('bhr-webprofiles-show', $webprofile->uuid));
});

Breadcrumbs::for('bhr-webprofile-show', function($trail, $webprofile){
    $trail->parent('bhr-home');
    // $trail->push(Str::title($webprofile->name, route('bhr-webprofiles-show', $webprofile->uuid)));
    $trail->push(Str::title($webprofile->name));
});

Breadcrumbs::for('bhr-webprofiles-edit', function($trail, $webprofile){
    $trail->parent('bhr-webprofiles-show', $webprofile);
    $trail->push(ucfirst(__('edit')), route('bhr-webprofiles-edit', $webprofile->uuid));
});

/**
| -------------------------------------------------------------------------
| Destinations
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-destinations-home', function($trail, $webprofile){
    $trail->parent('bhr-webprofile-show', $webprofile);
    $trail->push(Str::title(__('destinations')), route('bhr-destinations-home', $webprofile->uuid));
});

Breadcrumbs::for('bhr-destinations-create', function($trail, $webprofile){
    $trail->parent('bhr-destinations-home', $webprofile);
    $trail->push(ucfirst(__('create')), route('bhr-destinations-create', $webprofile->uuid));
});

Breadcrumbs::for('bhr-destinations-show', function($trail, $destination){
    $trail->parent('bhr-destinations-home', $destination->webprofile);
    $trail->push(Str::title($destination->name), route('bhr-destinations-show', [$destination->webprofile->uuid, $destination->uuid]));
});

Breadcrumbs::for('bhr-destinations-edit', function($trail, $destination){
    $trail->parent('bhr-destinations-show', $destination);
    $trail->push(ucfirst(__('edit')), route('bhr-destinations-edit', [$destination->webprofile->uuid, $destination->uuid]));
});

/**
| -------------------------------------------------------------------------
| Arrangements
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-arrangements-home', function($trail, $webprofile){
    $trail->parent('bhr-webprofile-show', $webprofile);
    $trail->push(Str::title(__('arrangements')), route('bhr-arrangements-home', $webprofile->uuid));
});

Breadcrumbs::for('bhr-arrangements-create', function($trail, $webprofile){
    $trail->parent('bhr-arrangements-home', $webprofile);
    $trail->push(ucfirst(__('create')), route('bhr-arrangements-create', $webprofile->uuid));
});

Breadcrumbs::for('bhr-arrangements-destination-home', function($trail, $webprofile, $destination){
    $trail->parent('bhr-arrangements-home', $webprofile);
    $trail->push(Str::title($destination->name), route('bhr-arrangements-home', [$webprofile->uuid, 'd' => $destination->uuid]));
});

Breadcrumbs::for('bhr-arrangements-destination-create', function($trail, $webprofile, $destination){
    $trail->parent('bhr-arrangements-destination-home', $webprofile, $destination);
    $trail->push(ucfirst(__('create')), route('bhr-arrangements-create', [$webprofile->uuid, 'd' => $destination->uuid]));
});

Breadcrumbs::for('bhr-arrangements-show', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-destination-home', $arrangement->webprofile, $arrangement->destination);
    $trail->push(Str::title("{$arrangement->departure_date}"), route('bhr-arrangements-show', [$arrangement->webprofile->uuid, $arrangement->uuid]));
});

Breadcrumbs::for('bhr-arrangements-edit', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-show', $arrangement);
    $trail->push(ucfirst(__('edit')), route('bhr-arrangements-edit', [$arrangement->webprofile->uuid, $arrangement->uuid]));
});

Breadcrumbs::for('bhr-arrangements-copy', function ($trail, $arrangement) {
    $trail->parent('bhr-arrangements-show', $arrangement);
    $trail->push(ucfirst(__('copy')), route('bhr-arrangements-copy', [$arrangement->webprofile->uuid, $arrangement->uuid]));
});

/**
| -------------------------------------------------------------------------
| Arrangements Children (Hotels)
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-arrangements-hotel-home', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-show', $arrangement);
    $trail->push(ucfirst('hotel'));
});

Breadcrumbs::for('bhr-arrangements-hotel-add', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-hotel-home', $arrangement);
    $trail->push(ucfirst('add'));
});

Breadcrumbs::for('bhr-arrangements-hotel-edit', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-hotel-home', $arrangement);
    $trail->push(ucfirst('edit'));
});

/**
| -------------------------------------------------------------------------
| Booking 
| -------------------------------------------------------------------------
*/

// Breadcrumbs::for('bhr-booking-home', function($trail){
//     $trail->parent('bhr-webprofile-show');
//     $trail->push(Str::title(__('bookings')), route('bhr-booking-home'));
// });

Breadcrumbs::for('bhr-booking-home', function($trail){
    $trail->parent('bhr-home');
    $trail->push(Str::title(__('all bookings')), route('bhr-booking-home'));
});

Breadcrumbs::for('bhr-booking-show', function($trail, $booking){
    $trail->parent('bhr-booking-home', $booking->code);
    $trail->push(Str::title(__('booking')), route('bhr-booking-show', [$booking->uuid]));
});


/**
| -------------------------------------------------------------------------
| Arrangements Children (Distance)
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-arrangements-distances-home', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-show', $arrangement);
    $trail->push(ucfirst('distance'));
});

Breadcrumbs::for('bhr-arrangements-distances-add', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-distances-home', $arrangement);
    $trail->push(ucfirst('add'));
});

Breadcrumbs::for('bhr-arrangements-distances-edit', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-distances-home', $arrangement);
    $trail->push(ucfirst('edit'));
});

Breadcrumbs::for('bhr-arrangements-distances-show', function ($trail, $arrangement) {
    $trail->parent('bhr-arrangements-distances-home', $arrangement->arrangement);
    $trail->push(Str::title("{$arrangement->name}"), route('bhr-arrangements-distances-edit', [$arrangement->arrangement->webprofile->uuid, $arrangement->arrangement->uuid, $arrangement->distance->uuid]));
});

/**
| -------------------------------------------------------------------------
| Arrangements Children (Airport)
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-arrangements-airport-home', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-show', $arrangement);
    $trail->push(ucfirst('airport'));
});

Breadcrumbs::for('bhr-arrangements-airport-add', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-airport-home', $arrangement);
    $trail->push(ucfirst('add'));
});

Breadcrumbs::for('bhr-arrangements-airport-edit', function($trail, $arrangement){
    $trail->parent('bhr-arrangements-airport-home', $arrangement);
    $trail->push(ucfirst('edit'));
});

/**
| -------------------------------------------------------------------------
| Hotels
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-hotels-home', function($trail, $destination){
    $trail->parent('bhr-destinations-show', $destination);
    $trail->push(Str::title(__('hotels')), route('bhr-hotels-home', $destination->uuid));
});

Breadcrumbs::for('bhr-hotels-create', function($trail, $destination){
    $trail->parent('bhr-hotels-home', $destination);
    $trail->push(ucfirst(__('create')), route('bhr-hotels-create', $destination->uuid));
});

Breadcrumbs::for('bhr-hotels-show', function($trail, $hotel){
    $trail->parent('bhr-hotels-home', $hotel->destination);
    $trail->push(Str::title($hotel->name), route('bhr-hotels-show', [$hotel->destination->uuid, $hotel->uuid]));
});

Breadcrumbs::for('bhr-hotels-edit', function($trail, $hotel){
    $trail->parent('bhr-hotels-show', $hotel);
    $trail->push(ucfirst(__('edit')), route('bhr-hotels-edit', [$hotel->destination->uuid, $hotel->uuid]));
});

/**
| -------------------------------------------------------------------------
| Library
| -------------------------------------------------------------------------
*/

Breadcrumbs::for('bhr-files-home', function($trail, $library){
    $model = lib_model($library->model);

    $trail->parent('bhr-'.\Str::plural($model).'-show', $library->of);
    $trail->push(ucfirst(__('files')), route('bhr-files-home', $library->uuid));
});

Breadcrumbs::for('bhr-files-create', function($trail, $library){
    $trail->parent('bhr-files-home', $library);
    $trail->push(ucfirst(__('create')), route('bhr-files-create', $library->uuid));
});

Breadcrumbs::for('bhr-files-show', function($trail, $file){
    $trail->parent('bhr-files-home', $file->library);
    $trail->push(Str::title($file->name), route('bhr-files-show', [$file->library, $file->uuid]));
});

Breadcrumbs::for('bhr-files-edit', function($trail, $file){
    $trail->parent('bhr-files-show', $file);
    $trail->push(ucfirst('edit'), route('bhr-files-edit', [$file->library, $file->uuid]));
});

/**
| -------------------------------------------------------------------------
| Airports
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-airports-home', function($trail, $webprofile){
    $trail->parent('bhr-webprofile-show', $webprofile);
    $trail->push(Str::title(__('airports')), route('bhr-airports-home', $webprofile->uuid));
});

Breadcrumbs::for('bhr-airports-create', function($trail, $webprofile){
    $trail->parent('bhr-airports-home', $webprofile);
    $trail->push(ucfirst(__('create')), route('bhr-airports-create', $webprofile->uuid));
});

Breadcrumbs::for('bhr-airports-show', function($trail, $airport){
    $trail->parent('bhr-airports-home', $airport->webprofile);
    $trail->push(Str::title($airport->name), route('bhr-airports-show', [$airport->webprofile->uuid, $airport->uuid]));
});

Breadcrumbs::for('bhr-airports-edit', function($trail, $airport){
    $trail->parent('bhr-airports-show', $airport);
    $trail->push(ucfirst(__('edit')), route('bhr-airports-edit', [$airport->webprofile->uuid, $airport->uuid]));
});

/**
| -------------------------------------------------------------------------
| Distances
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-distances-home', function($trail, $webprofile){
    $trail->parent('bhr-webprofile-show', $webprofile);
    $trail->push(Str::title(__('distances')), route('bhr-distances-home', $webprofile->uuid));
});

Breadcrumbs::for('bhr-distances-create', function($trail, $webprofile){
    $trail->parent('bhr-distances-home', $webprofile);
    $trail->push(ucfirst(__('create')), route('bhr-distances-create', $webprofile->uuid));
});

Breadcrumbs::for('bhr-distances-show', function($trail, $distance){
    $trail->parent('bhr-distances-home', $distance->webprofile);
    $trail->push(Str::title($distance->name), route('bhr-distances-show', [$distance->webprofile->uuid, $distance->uuid]));
});

Breadcrumbs::for('bhr-distances-edit', function($trail, $distance){
    $trail->parent('bhr-distances-show', $distance);
    $trail->push(ucfirst(__('edit')), route('bhr-distances-edit', [$distance->webprofile->uuid, $distance->uuid]));
});

/**
| -------------------------------------------------------------------------
| Pages
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-pages-home', function($trail, $webprofile){
    $trail->parent('bhr-webprofile-show', $webprofile);
    $trail->push(Str::title(__('pages')), route('bhr-pages-home', $webprofile->uuid));
});

Breadcrumbs::for('bhr-pages-create', function($trail, $webprofile){
    $trail->parent('bhr-pages-home', $webprofile);
    $trail->push(ucfirst(__('create')), route('bhr-pages-create', $webprofile->uuid));
});

Breadcrumbs::for('bhr-pages-show', function($trail, $page){
    $trail->parent('bhr-pages-home', $page->webprofile);
    $trail->push(Str::title($page->name), route('bhr-pages-show', [$page->webprofile->uuid, $page->id]));
});

Breadcrumbs::for('bhr-pages-edit', function($trail, $page){
    $trail->parent('bhr-pages-show', $page);
    $trail->push(ucfirst(__('edit')), route('bhr-pages-edit', [$page->webprofile->uuid, $page->id]));
});

/**
| -------------------------------------------------------------------------
| Ambassadors
| -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-ambassadors-home', function($trail, $webprofile){
    $trail->parent('bhr-webprofile-show', $webprofile);
    $trail->push(Str::title(__('ambassadors')), route('bhr-ambassadors-home', $webprofile->uuid));
});

Breadcrumbs::for('bhr-ambassadors-create', function($trail, $webprofile){
    $trail->parent('bhr-ambassadors-home', $webprofile);
    $trail->push(ucfirst(__('create')), route('bhr-ambassadors-create', $webprofile->uuid));
});

Breadcrumbs::for('bhr-ambassadors-show', function($trail, $ambassador){
    $trail->parent('bhr-ambassadors-home', $ambassador->webprofile);
    $trail->push(Str::title($ambassador->fullname), route('bhr-ambassadors-show', [$ambassador->webprofile->uuid, $ambassador->uuid]));
});

Breadcrumbs::for('bhr-ambassadors-edit', function($trail, $ambassador){
    $trail->parent('bhr-ambassadors-show', $ambassador);
    $trail->push(ucfirst(__('edit')), route('bhr-ambassadors-edit', [$ambassador->webprofile->uuid, $ambassador->uuid]));
});

/**
    | -------------------------------------------------------------------------
    | Media
    | -------------------------------------------------------------------------
*/
Breadcrumbs::for('bhr-media-home', function($trail){
    $trail->parent('bhr-home');
    $trail->push(Str::title(__('media')), route('bhr-media-home'));
});

Breadcrumbs::for('bhr-media-list', function ($trail, $model, $preset) {
    $trail->parent('bhr-media-home');
    $trail->push(Str::title(__('list')), route('bhr-media-list', [$model, $preset]));
});

Breadcrumbs::for('bhr-media-create', function ($trail, $model, $preset) {
    $trail->parent('bhr-media-list', $model, $preset);
    $trail->push(Str::title(__('create')), route('bhr-media-create'));
});

Breadcrumbs::for('bhr-media-edit', function ($trail, Media $media) {
    $trail->parent('bhr-media-list', $media->model, $media->preset);
    $trail->push(Str::title(__('edit')), route('bhr-media-edit', $media->id));
});

