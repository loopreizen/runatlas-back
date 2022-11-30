<?php

namespace App\Http\Traits\Bhr;

use Exception;
use Throwable;

trait FormatGeo
{
	public function formatGeo($val)
	{

        //$geo_obj = app('geocoder')->geocode($val)->get();

        // Error trapping when number of requests on Google Maps API has exceeded
        try {

            $geo_obj = app('geocoder')->geocode(urlencode($val))->get();
            $geo_data = [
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

        } catch (Throwable $e) {

            $geo_data = $this->getAlternativeGeoData($val);

        }

        return $geo_data;

	}

    private function getAlternativeGeoData($address) {
		$baseUrl = 'http://nominatim.openstreetmap.org/search?format=json&q=' . urlencode( $address ) . '&limit=1';

		// Create a stream
		$opts = array('http'=>array('header'=>"User-Agent: StevesCleverAddressScript 3.7.6\r\n"));
		$context = stream_context_create($opts);

		// Open the file using the HTTP headers set above
		$data = file_get_contents($baseUrl, false, $context);
		$result = json_decode($data, true);

		return array(
            'provided_by' => $result[0]["licence"],
            'address' => $result[0]["display_name"],
            'street_name' => $result[0]["address"]["road"],
            'street_number' => $result[0]["address"]["house_number"],
            'city' => $result[0]["address"]["town"],
            'postal' => $result[0]["address"]["postcode"],
            'country' => [
                'name' => $result[0]["address"]["country"],
                'code' => $result[0]["address"]["country_code"]
            ],
            'coordinates' => [
                'lat' => $result[0]["lat"],
                'lng' => $result[0]["lon"],
                'latitude' => $result[0]["lat"],
                'longitude' => $result[0]["lon"],
            ],
            'coords' => [
                'lat' => $result[0]["lat"],
                'lng' => $result[0]["lon"],
            ],
            'bounds' => [
                'south' => $result[0]["boundingbox"][0],
                'west'  => $result[0]["boundingbox"][2],
                'north' => $result[0]["boundingbox"][1],
                'east'  => $result[0]["boundingbox"][3]
            ],

		);          
    }
}