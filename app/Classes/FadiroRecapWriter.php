<?php

namespace App\Classes;

use XMLWriter;
use App\Models\Booking\Core;
use App\Models\Booking\Traveler;

class FadiroRecapWriter extends XMLWriter {

    public $booking;

    public function __construct(Core $booking)
    {
        $this->booking = $booking;
    }

    public function createElement(string $name, ?array $attributes = null, ?string $value = null)
    {
        $this->startElement($name);
        
        if(is_array($attributes))
        {
            foreach ($attributes as $key => $val){
                $this->startAttribute($key);
                $this->text($val);
            }
            $this->endAttribute();
        }

        if(!is_null($value))
        {
            $this->text($value);
        }
    }

    public function createControlHeader()
    {
        $this->createElement('Control', ["Language" => "NL", "Culture" => "nl-NL", "Test" => "ja"]);
            $this->createElement('Extended');

                $this->createElement('SendingServer');
                $this->endElement();
                $this->createElement('SendingAppID');
                $this->endElement();

            $this->endElement();


            $this->createElement('XRequestID');
            $this->endElement();

            $this->createElement('CustomerIP');
            $this->endElement();

            $this->createElement('SenderSessionID');
            $this->endElement();

            $this->createElement('Date', null, cpdate("now")->format('Y-m-d'));
            $this->endElement();

            $this->createElement('Time', null, cpdate("now")->format('H:i'));
            $this->endElement();

            $this->createElement('SenderID');
            $this->endElement();

            $this->createElement('SenderLocalID', null, '9998');
            $this->endElement();

            $this->createElement('SenderRemoteID');
            $this->endElement();

            $this->createElement('RequestID', null, "RecapBooking");
            $this->endElement();

        $this->endElement();
    }

    public function createPaxElement(Traveler $traveler)
    {
        $this->createElement('PaxDescription');

            $this->createElement('PaxID', null, $traveler->uuid);
            $this->endElement();

            $this->createElement('GivenNames', null, $traveler->first_name);
            $this->endElement();

            $this->createElement('Initials', null, substr($traveler->first_name, 0, 1));
            $this->endElement();

            $this->createElement('Infix', null, $traveler->infix ?? null);
            $this->endElement();

            $this->createElement('Name', null, $traveler->last_name);
            $this->endElement();

            $this->createElement('DateOfBirth', null, $traveler->date_of_birth);
            $this->endElement();

            $this->createElement('Gender', null, $traveler->title === "mr." ? "M" : "V");
            $this->endElement();

            $this->createElement('Nationality', ["Code" => "NL"], "NL");
            $this->endElement();

        $this->endElement();
    }

    public function createHomeStayElement(Core $booking)
    {
        $this->createElement('HomeStay');

            $this->createElement('GivenNames', null, $booking->ice_first_name);
            $this->endElement();

            $this->createElement('Initials', null, substr($booking->ice_first_name, 0, 1));
            $this->endElement();

            $this->createElement('Infix', null, $booking->infix ?? null);
            $this->endElement();

            $this->createElement('Name', null, $booking->ice_last_name);
            $this->endElement();
            
            $this->createElement('TelHome');

                $this->createElement('CountryCode', null, "+31");
                $this->endElement();

                $this->createElement('AreaNumber');
                $this->endElement();

                $this->createElement('ClientNumber', null, $booking->ice_phone);
                $this->endElement();

            $this->endElement();

        $this->endElement();
    }

    public function createContactElement(Core $booking)
    {
        $this->createElement('HomeStay');

            $this->createElement('FirstName', null, $booking->first_name);
            $this->endElement();

            $this->createElement('Infix', null, $booking->infix ?? null);
            $this->endElement();

            $this->createElement('Name', null, $booking->last_name);
            $this->endElement();

            $this->createElement('Gender', null, $booking->title === "mr." ? "M" : "V");
            $this->endElement();

            $this->createElement('DateOfBirth');
            $this->endElement();

            $this->createElement('Street', null, $booking->address);
            $this->endElement();

            $this->createElement('HouseNumber', null, get_last(' ', $booking->address));
            $this->endElement();

            $this->createElement('ZipCode', null, $booking->zipcode);
            $this->endElement();

            $this->createElement('Place', null, $booking->city);
            $this->endElement();

            $this->createElement('Country', ["Code" => "NL"], "NL");
            $this->endElement();

            $this->createElement('TelHome');

                $this->createElement('CountryCode', null, "+31");
                $this->endElement();

                $this->createElement('AreaNumber');
                $this->endElement();

                $this->createElement('ClientNumber', null, $booking->phone);
                $this->endElement();

            $this->endElement();

            $this->createElement('TelMobile');

                $this->createElement('CountryCode', null, "+31");
                $this->endElement();

                $this->createElement('AreaNumber');
                $this->endElement();

                $this->createElement('ClientNumber');
                $this->endElement();

            $this->endElement();

            $this->createElement('Email', null, $booking->email);
            $this->endElement();

        $this->endElement();
    }
}