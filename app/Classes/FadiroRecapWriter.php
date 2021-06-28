<?php

namespace App\Classes;

use XMLWriter;
use App\Models\Booking\Core;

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
}