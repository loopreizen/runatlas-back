<?php

use App\Http\Controllers\Bhr\BookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
|--------------------------------------------------------------------------
| Hard Redirects
|--------------------------------------------------------------------------
|
| Section where the hard redirect will be called first. 
|
*/

/*
|--------------------------------------------------------------------------
| Routes of the Backend
|--------------------------------------------------------------------------
*/

Route::prefix('bhr')->middleware('backend')->namespace('Bhr')->name('bhr-')->group(function(){
	Route::get('/', 'HomeController@index')->name('home');
	Route::get('/dump', 'HomeController@dump')->name('dump');
	Route::get('/test', 'HomeController@show')->name('test');
	Route::put('/test/edit', 'HomeController@edit')->name('edit');

	# Bookings section
	Route::prefix('booking')->name('booking-')->group(function () {
		Route::get('/', 'BookingController@index')->name('home');
		Route::get('/show/{booking}', 'BookingController@show')->name('show');
		Route::get('/xml/{booking}', "BookingController@basXml")->name('xml');
		Route::get('/xml/post/{booking}', "BookingController@postBasXml")->name('post-xml');
		Route::get('/show/{booking}/pdf', 'BookingController@createPDF')->name('pdf');
	});

	Route::prefix('flight-plans')->name('flight_plans-')->group(function (){
		Route::get('/', 'FlightPlanController@index')->name('home');
		Route::get('/create', 'FlightPlanController@create')->name('create');
		Route::get('/edit/{flight_plan}', 'FlightPlanController@edit')->name('edit');
		Route::post('/create', 'FlightPlanController@store')->name('store');
		Route::put('/edit/{flight_plan}', 'FlightPlanController@update')->name('update');
		Route::get('/restore/{flight_plan_id}', 'FlightPlanController@restore')->name('restore');
		Route::delete('/remove', 'FlightPlanController@remove')->name('remove');
		Route::delete('/destroy', 'FlightPlanController@destroy')->name('destroy');
		Route::get('/{flight_plan}', 'FlightPlanController@show')->name('show');

		Route::prefix('{fp}/flights')->name('flights-')->group(function($fp){
			Route::get('/', 'FlightController@index')->name('home');
			Route::get('/create', 'FlightController@create')->name('create');
			Route::get('/edit/{flight_id}', 'FlightController@edit')->name('edit');
			Route::post('/create', 'FlightController@store')->name('store');
			Route::put('/edit/{flight_id}', 'FlightController@update')->name('update');
			Route::get('/{flight_id}', 'FlightController@show')->name('show');
			Route::get('/restore/{flight_id}', 'FlightController@restore')->name('restore');
			Route::delete('/remove', 'FlightController@remove')->name('remove');
			Route::delete('/destroy', "FlightController@destroy")->name('destroy');
		});
	});

	# Routes that need a webprofile
	Route::prefix('/webp/{wp}')->group(function($wp){

		Route::prefix('ambassadors')->name('ambassadors-')->group(function($wp){
			Route::get('/', 'AmbassadorController@index')->name('home');
			Route::get('/create', 'AmbassadorController@create')->name('create');
			Route::get('/edit/{ambassador}', 'AmbassadorController@edit')->name('edit');
			Route::put('/update/{ambassador}', 'AmbassadorController@update')->name('update');
			Route::post('/store', 'AmbassadorController@store')->name('store');
			Route::delete('/destroy/{ambassador}', 'AmbassadorController@destroy')->name('destroy');
			Route::get('/show/{ambassador}', 'AmbassadorController@show')->name('show');
		});

		Route::prefix('destinations')->name('destinations-')->group(function($wp){
			Route::get('/', 'DestinationController@index')->name('home');
			Route::get('/create', 'DestinationController@create')->name('create');
			Route::get('/edit/{destination}', 'DestinationController@edit')->name('edit');
			Route::put('/update/{destination}', 'DestinationController@update')->name('update');
			Route::post('/store', 'DestinationController@store')->name('store');
			Route::delete('/destroy/{destination}', 'DestinationController@destroy')->name('destroy');
			Route::get('/show/{destination}', 'DestinationController@show')->name('show');
		});

		Route::prefix('airports')->name('airports-')->group(function($wp){
			Route::get('/', 'AirportController@index')->name('home');
			Route::get('/create', 'AirportController@create')->name('create');
			Route::get('/edit/{airport}', 'AirportController@edit')->name('edit');
			Route::put('/update/{airport}', 'AirportController@update')->name('update');
			Route::post('/store', 'AirportController@store')->name('store');
			Route::delete('/destroy/{airport}', 'AirportController@destroy')->name('destroy');
			Route::get('/show/{airport}', 'AirportController@show')->name('show');
		});

		Route::prefix('contacts')->name('contacts-')->group(function($wp){
			Route::get('/', 'ContactController@index')->name('home');
			Route::get('/create', 'ContactController@create')->name('create');
			Route::get('/edit/{page}', 'ContactController@edit')->name('edit');
			Route::put('/update/{page}', 'ContactController@update')->name('update');
			Route::post('/store', 'ContactController@store')->name('store');
			Route::delete('/destroy/{page}', 'ContactController@destroy')->name('destroy');
			Route::get('/show/{page}', 'ContactController@show')->name('show');
		});

		Route::prefix('pages')->name('pages-')->group(function($wp){
			Route::get('/', 'PageController@index')->name('home');
			Route::get('/create', 'PageController@create')->name('create');
			Route::get('/edit/{page}', 'PageController@edit')->name('edit');
			Route::put('/update/{page}', 'PageController@update')->name('update');
			Route::post('/store', 'PageController@store')->name('store');
			Route::delete('/destroy/{page}', 'PageController@destroy')->name('destroy');
			Route::get('/show/{page}', 'PageController@show')->name('show');
		});
	
		Route::prefix('distances')->name('distances-')->group(function($wp){
			Route::get('/', 'DistanceController@index')->name('home');
			Route::get('/create', 'DistanceController@create')->name('create');
			Route::get('/edit/{distance}', 'DistanceController@edit')->name('edit');
			Route::put('/update/{distance}', 'DistanceController@update')->name('update');
			Route::post('/store', 'DistanceController@store')->name('store');
			Route::delete('/destroy/{distance}', 'DistanceController@destroy')->name('destroy');
			Route::get('/show/{distance}', 'DistanceController@show')->name('show');
		});

		# Copy section
		Route::prefix('copy')->name('copy-')->group(function($wp){
			Route::get('/', 'CopyController@index')->name('home');
			Route::get('/arrangements', 'CopyController@arrangements')->name('arrangements');
			Route::get('/files', 'CopyController@files')->name('files');
			Route::get('/hotels', 'CopyController@hotels')->name('hotels');
			Route::get('/airports', 'CopyController@airports')->name('airports');
		});

		# Event section
		Route::prefix('events')->name('events-')->group(function($wp){
			Route::get('/', "EventController@index")->name('home');
			Route::get('/create', "EventController@create")->name('create');
			Route::get('/edit/{event}', "EventController@edit")->name('edit');
			Route::get('/restore/{event_id}', "EventController@restore")->name('restore');
			Route::post('/create', "EventController@store")->name('store');
			Route::put('/edit/{event}', "EventController@update")->name('update');
			Route::delete('/remove', "EventController@remove")->name('remove');
			Route::delete('/destroy', "EventController@destroy")->name('destroy');
			Route::get('/{event}', "EventController@show")->name('show');

			Route::prefix('{event}/ea')->name('event_allotments-')->group(function ($event) {
				Route::get('/add', 'AllotmentEventController@create')->name('add');
				Route::get('/edit/{event_allotment}', 'AllotmentEventController@edit')->name('edit');
				Route::post('/store', 'AllotmentEventController@store')->name('store');
				Route::put('/update/{event_allotment}', 'AllotmentEventController@update')->name('update');
				Route::delete('/remove', 'AllotmentEventController@remove')->name('remove');
				Route::get('/restore/{event_allotment_id}', 'AllotmentEventController@restore')->name('restore');
			});
		});

		# Arrangement Section
		Route::prefix('arrangements')->name('arrangements-')->group(function($wp){
			Route::get('/create/{d?}', 'ArrangementController@create')->name('create');
			Route::get('/edit/{arrangement}', 'ArrangementController@edit')->name('edit');
			Route::get('/copy/{arrangement}', 'ArrangementController@copy')->name('copy');
			Route::get('/daybyday/{arrangement}', 'ArrangementController@daybyday')->name('daybyday');
			Route::put('/daybyday/{arrangement}', 'ArrangementController@save_daybyday')->name('save-daybyday');
			Route::put('/update/{arrangement}', 'ArrangementController@update')->name('update');
			Route::post('/store', 'ArrangementController@store')->name('store');
			Route::post('/store-copy/{arrangement}', 'ArrangementController@storeCopy')->name('storeCopy');
			Route::delete('/destroy/{arrangement}', 'ArrangementController@destroy')->name('destroy');
			Route::get('/show/{arrangement}', 'ArrangementController@show')->name('show');
			Route::get('/show/{arrangement}/pdf', 'ArrangementController@createPDF')->name('pdf');
			Route::get('/{d?}', 'ArrangementController@index')->name('home');

			# Pivot Table Routes

			# Hotels
			Route::prefix('{a}/hotels')->name('hotels-')->group(function($a){
				Route::get('/add', 'ArrangementHotelController@add')->name('add');
				Route::get('/edit/{hotel}', 'ArrangementHotelController@edit')->name('edit');
				Route::post('/store', 'ArrangementHotelController@store')->name('store');
				Route::put('/update/{hotel}', 'ArrangementHotelController@update')->name('update');
				Route::get('/remove/{hotel}', 'ArrangementHotelController@remove')->name('remove');
			});

			# Distances
			Route::prefix('{a}/distances')->name('distances-')->group(function($a){
				Route::get('/add', 'ArrangementDistanceController@add')->name('add');
				Route::get('/edit/{distance}', 'ArrangementDistanceController@edit')->name('edit');
				Route::get('/show/{distance}', function(){return "show";})->name('show');
				Route::get('/images/{distance}', 'ArrangementDistanceController@images')->name('images');
				Route::post('/store', 'ArrangementDistanceController@store')->name('store');
				Route::put('/update/{distance}', 'ArrangementDistanceController@update')->name('update');
				Route::put('/images-update/{distance}', 'ArrangementDistanceController@updateImages')->name('update-images');
				Route::get('/remove/{distance}', 'ArrangementDistanceController@remove')->name('remove');
			});

			# Airports
			Route::prefix('{a}/airports')->name('airports-')->group(function($a){
				Route::get('/add', 'ArrangementAirportController@add')->name('add');
				Route::get('/edit/{airport}', 'ArrangementAirportController@edit')->name('edit');
				Route::post('/store', 'ArrangementAirportController@store')->name('store');
				Route::put('/update/{airport}', 'ArrangementAirportController@update')->name('update');
				Route::get('/remove/{airport}/{organizer}', 'ArrangementAirportController@remove')->name('remove');
			});
		});

	});

	# Bookings section
	Route::prefix('booking')->name('booking-')->group(function(){
		Route::get('/', 'BookingController@index')->name('home');
		Route::get('/show/{booking}', 'BookingController@show')->name('show');
		Route::get('/show/{booking}/pdf', 'BookingController@createPDF')->name('pdf');
	});

	# Routes that need a destination
	Route::prefix('/des/{d}')->group(function($wp){

		Route::prefix('hotels')->name('hotels-')->group(function($wp){
			Route::get('/', 'HotelController@index')->name('home');
			Route::get('/create', 'HotelController@create')->name('create');
			Route::get('/edit/{hotel}', 'HotelController@edit')->name('edit');
			Route::put('/update/{hotel}', 'HotelController@update')->name('update');
			Route::post('/store', 'HotelController@store')->name('store');
			Route::delete('/destroy/{hotel}', 'HotelController@destroy')->name('destroy');
			Route::get('/show/{hotel}', 'HotelController@show')->name('show');

			Route::prefix('{hotel}/hra')->name('hotel_room_allotments-')->group(function ($event) {
				Route::get('/add', 'AllotmentHotelRoomController@create')->name('add');
				Route::get('/edit/{hotel_room_allotment}', 'AllotmentHotelRoomController@edit')->name('edit');
				Route::post('/store', 'AllotmentHotelRoomController@store')->name('store');
				Route::put('/update/{hotel_room_allotment}', 'AllotmentHotelRoomController@update')->name('update');
				Route::delete('/remove', 'AllotmentHotelRoomController@remove')->name('remove');
				Route::get('/restore/{hotel_room_allotment_id}', 'AllotmentHotelRoomController@restore')->name('restore');
			});			
		});
	
	});
	
	Route::get('/search', 'SearchController@index')->name('bhr-search');

	# Web Profiles
	Route::prefix('webprofiles')->name('webprofiles-')->group(function(){
		Route::get('/', 'WebProfileController@index')->name('home');
		Route::get('/create', 'WebProfileController@create')->name('create');
		Route::get('/edit/{wp}', 'WebProfileController@edit')->name('edit');
		Route::put('/update/{wp}', 'WebProfileController@update')->name('update');
		Route::post('/store', 'WebProfileController@store')->name('store');
		Route::delete('/destroy/{wp}', 'WebProfileController@destroy')->name('destroy');
		Route::get('/show/{wp}', 'WebProfileController@show')->name('show');
	});

	# Libraries
	Route::prefix('libraries')->name('libraries-')->group(function(){
		Route::get('/', 'LibraryController@index')->name('home');
		Route::get('/create', 'LibraryController@create')->name('create');
		Route::get('/show/{library}', 'LibraryController@show')->name('show');
		Route::post('/store', 'LibraryController@store')->name('store');
	});

	# Routes that need a library
	Route::prefix('/lib/{lib}')->group(function($lib){

		#Files
		Route::prefix('files')->name('files-')->group(function($lib){
			Route::get('/', 'FileController@index')->name('home');
			Route::get('/create', 'FileController@create')->name('create');
			Route::get('/dump', 'FileController@dump')->name('dump');
			Route::get('/edit/{file}', 'FileController@edit')->name('edit');
			Route::get('/show/{file}', 'FileController@show')->name('show');
			Route::post('/store', 'FileController@store')->name('store');
			Route::put('/update/{file}', 'FileController@update')->name('update');
			Route::delete('/destory/{file}', 'FileController@destroy')->name('destroy');
			
		});

		#Images
		Route::prefix('images')->name('images-')->group(function($lib){
			Route::get('/', 'ImageController@index')->name('home');
			Route::get('/set-images', 'ImageController@images')->name('images');
			Route::get('/set-slider', 'ImageController@slider')->name('slider');
			Route::get('/migrate-slides', 'ImageController@migrateSlides')->name('migrate-slides');
			Route::put('/update-images', 'ImageController@updateImages')->name('update-images');
			Route::put('/update-slider', 'ImageController@updateSlider')->name('update-slider');
		});

	});

	#Media routes
	Route::prefix('media')->name('media-')->group(function(){
		Route::get('/', 'MediaController@index')->name('home');
		Route::get('/create', 'MediaController@create')->name('create');
		Route::post('/store', 'MediaController@store')->name('store');
		Route::get('/edit/{media}', 'MediaController@edit')->name('edit');
		Route::put('/update/{media}', 'MediaController@update')->name('update');
		Route::delete('/delete', 'MediaController@destroy')->name('destroy');

		Route::get('/{model}/{preset}', 'MediaController@list')->name('list');
		Route::get('/{media}', 'MediaController@show')->name('show');
	});

});

/*
|--------------------------------------------------------------------------
| Routes of the website
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
	return redirect()->route('bhr-home');
});

Route::get('/home', function(){
	return abort(503);
})->name('exit');
