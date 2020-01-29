<?php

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
	Route::get('/test', 'HomeController@show')->name('test');
	Route::put('/test/edit', 'HomeController@edit')->name('edit');

	# Routes that need a webprofile
	Route::prefix('/webp/{wp}')->group(function($wp){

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

		Route::prefix('pages')->name('pages-')->group(function($wp){
			Route::get('/', 'PageController@index')->name('home');
			Route::get('/create', 'PageController@create')->name('create');
			Route::post('/store', 'PageController@store')->name('store');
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

		Route::prefix('arrangements')->name('arrangements-')->group(function($wp){
			Route::get('/create/{d?}', 'ArrangementController@create')->name('create');
			Route::get('/edit/{arrangement}', 'ArrangementController@edit')->name('edit');
			Route::get('/daybyday/{arrangement}', 'ArrangementController@daybyday')->name('daybyday');
			Route::put('/daybyday/{arrangement}', 'ArrangementController@save_daybyday')->name('save-daybyday');
			Route::put('/update/{arrangement}', 'ArrangementController@update')->name('update');
			Route::post('/store', 'ArrangementController@store')->name('store');
			Route::delete('/destroy/{arrangement}', 'ArrangementController@destroy')->name('destroy');
			Route::get('/show/{arrangement}', 'ArrangementController@show')->name('show');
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
				Route::post('/store', 'ArrangementDistanceController@store')->name('store');
				Route::put('/update/{distance}', 'ArrangementDistanceController@update')->name('update');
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
			Route::get('/edit/{file}', 'FileController@edit')->name('edit');
			Route::get('/show/{file}', 'FileController@show')->name('show');
			Route::post('/store', 'FileController@store')->name('store');
			Route::put('/update/{file}', 'FileController@update')->name('update');
		});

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

Route::get('bookingmade', function(){
	return new App\Mail\Site\BookingMade(App\Booking::find('7cc87abe-339e-11ea-bb8b-000c29695f92'));
});

Route::get('bookingnotify', function(){
	return new App\Mail\Site\BookingNotify(App\Booking::find('7cc87abe-339e-11ea-bb8b-000c29695f92'));
});

Route::middleware('development')->group(function(){

	Auth::routes(['register' => false]);

	Route::get('/home', 'HomeController@index')->name('home');
	Route::get('/mock-up', 'HomeController@show')->name('mock-up');
	Route::get('/show-and-tell', 'HomeController@showandtell')->name('show-and-tell');

	Route::namespace('Site')->name('site-')->group(function(){
		# Ambassadors
		Route::name('ambassadors-')->prefix('/'.__('routes.ambassadors.default'))->group(function(){
			# Meet the Ambassadors
			Route::get('/', 'AmbassadorController@index')->name('home');

			# Meet the Ambassador
			Route::get('/{ambassador}', 'AmbassadorController@show')->name('show');
		});

		# LiveSearch
		Route::name('live-search-')->prefix('/'.__('routes.live-search.default'))->group(function(){
			# Results
			Route::get('/{query?}', 'LiveSearchController@index')->name('result');
		});

		# Booking
		Route::name('bookings-')->prefix(__('routes.bookings.default'))->group(function(){
			# Select Arrangement (create)
			Route::get('/'.__('routes.bookings.create'), 'BookingController@create')->name('create');
			# Store first info of the booking (store)
			Route::post('/'.__('routes.bookings.store'), 'BookingController@store')->name('store');
			# Show the made booking
			Route::get('/'.__('routes.bookings.show'), 'BookingController@show')->name('show');

			# Travelers 
			Route::name('travelers-')->prefix('/{booking}/'.__('routes.bookings.travelers.default'))->group(function($booking){
				# Creating the travelers
				Route::get('/'.__('routes.bookings.travelers.create'), 'TravelerController@create')->name('create');
				# Editing the travelers
				Route::get('/'.__('routes.bookings.travelers.edit').'/{traveler}', 'TravelerController@create')->name('edit');
				# Selecting Insurance
				Route::get('/'.__('routes.bookings.travelers.select-insurance'), 'TravelerController@selectInsurance')->name('select-insurance');
				# Updating Insurance
				Route::put('/'.__('routes.bookings.travelers.update-insurance'), 'TravelerController@updateInsurance')->name('update-insurance');
				# Saving them
				Route::post('/'.__('routes.bookings.travelers.store'), 'TravelerController@store')->name('store');
				# Editing a traveler
				Route::get('/{traveler}/'.__('routes.bookings.travelers.edit'), 'TravelerController@edit')->name('edit');
				# Saving the edit
				Route::put('/{traveler}/'.__('routes.bookings.travelers.update'), 'TravelerController@update')->name('update');
			});

			# View booking as is. add ICE info and confirm the booking.
			Route::get('/{booking}', 'BookingController@edit')->name('edit');

			Route::post('/{booking}/'.__('routes.bookings.update'), 'BookingController@update')->name('update');
		});

		# Arrangements (->prefix(__('routes.arrangements')))
		Route::name('arrangements-')->group(function(){
			# index - showing all the arrangements we have. (/reizen)
			Route::get('/arrangements', 'ArrangementController@index')->name('home');
			# show - Showing a single arrangement (/marathon-berlijn)
			Route::get('/{des}/{d_date}/{type}', 'ArrangementController@show')->name('show');
		});

		# Destinaion
		Route::name('destinations-')->prefix(__('routes.destinations'))->group(function(){
			# index - show all the destinations we have (/bestemmingen)
			Route::get('/', 'DestinationController@index')->name('home');
			# show - Showing a single arrangement (/marathon-berlijn)
			Route::get('/{cn}', 'DestinationController@show')->name('show');
		});

		#Distance
		Route::name('distances-')->group(function(){
			#show - Showing a single distance 
			Route::get('/{slug}', 'ArrangementDistanceController@show')->name('show');
		});

		# Proposals
			# Information
			# Groups
			# Pre-signups

		# Contact

		# Blog

		# Ambassador

		# Misc pages
			# Legal
			# Services
	});

});