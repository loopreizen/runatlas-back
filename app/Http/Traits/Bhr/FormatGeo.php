<?php

namespace App\Http\Traits\Bhr;

trait FormatGeo
{
	public function formatGeo($val)
	{
		$geo_obj = app('geocoder')->geocode($val)->get();

		return [
            'provided_by' => $geo_obj->first()->getProvidedBy(),
            'address' => $geo_obj->first()->getFormattedAddress(),
            'street_name' => $geo_obj->first()->getStreetName(),
            'street_number' => $geo_obj->first()->getStreetNumber(),
            'city' => $geo_obj->first()->getLocality(),
            'postal' => $geo_obj->first()->getPostalCode(),
            'country' => [
                'name' => $geo_obj->first()->getCountry()->getName(),
                'code' => $geo_obj->first()->getCountry()->getCode(),
            ],
            'coordinates' => [
                'lat' => $geo_obj->first()->getCoordinates()->getLatitude(),
                'lng' => $geo_obj->first()->getCoordinates()->getLongitude(),
                'latitude' => $geo_obj->first()->getCoordinates()->getLatitude(),
                'longitude' => $geo_obj->first()->getCoordinates()->getLongitude(),
            ],
            'coords' => [
                'lat' => $geo_obj->first()->getCoordinates()->getLatitude(),
                'lng' => $geo_obj->first()->getCoordinates()->getLongitude(),
            ],
            'bounds' => [
                'south' => $geo_obj->first()->getBounds()->getSouth(),
                'west' => $geo_obj->first()->getBounds()->getWest(),
                'north' => $geo_obj->first()->getBounds()->getNorth(),
                'east' => $geo_obj->first()->getBounds()->getEast(),
            ]
		];
	}
}