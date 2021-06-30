<?php

namespace App\Classes;

use App\Hotel;
use XMLWriter;
use App\Models\Booking\Core;
use App\Models\Booking\Traveler;

class FadiroRecapWriter extends XMLWriter {

    public $booking;
    public $flight;
    public $hotel;
    public $payment;

    public function __construct(Core $booking, $flight, Hotel $hotel, $payment)
    {
        $this->booking = $booking;
        $this->flight = $flight;
        $this->hotel = $hotel;
        $this->payment = $payment;
    }

    public function generate()
    {
        $this->createElement('DynamicPackageMessage', ["VersionID" => "1.0"]);
        $this->createControlHeader();

        $this->createElement('DPResponse');
        $this->createElement('RecapResponse');

        # ProvidersInThisBooking
        $this->createProvidersInThisBooking($this->booking);

        $this->createElement('NumberOfAdults', null, $this->booking->traveler_count);
        $this->endElement();

        $this->createElement('PaxDetails');

        foreach ($this->booking->travelers as $traveler) {
            $this->createPaxElement($traveler);
        }

        #Creating Home Stay Element
        $this->createHomeStayElement($this->booking);
        
        #Creating Contact Element
        $this->createContactElement($this->booking);

        # PaxDetails End
        $this->endElement();


        $this->createElement("PaxAssignments");

        if (!is_null($this->flight)) {
            $this->createFlightAssignment($this->booking, $this->flight);
        }

        $this->createAccommodationAssignment($this->booking);

        # TransferAssignment For Bib numbers
        $this->createElement("TransferAssignment");
        if(count($this->booking->bibs) >= 1)
        {
            foreach($this->booking->bibs as $bib)
            {
                $this->createElement("TransferID", null, $this->booking->code.'_BIBS_'.$bib->id);
                $this->endElement();

                $this->createElement('DateInBound', null, cpdate($bib->arrangement->event_date)->format('Y-m-d'));
                $this->endElement();

                $this->createElement('DateOutBound', null, cpdate($bib->arrangement->event_date)->format('Y-m-d'));
                $this->endElement();

                $this->createElement('PaxID', null, $bib->traveler->uuid);
                $this->endElement();
            }
        }
        # TransferAssignment END
        $this->endElement();

        # TransferAssignment For Flights
        if (!is_null($this->flight)){
            $this->createElement("TransferAssignment");

            $this->createElement("TransferID", null, $this->booking->code . "_TRNS");
            $this->endElement();

            $this->createElement("DateInBoud", null, cpdate($this->flight->departure_from_date)->format('Y-m-d'));
            $this->endElement();

            $this->createElement("DateOutBoud", null, cpdate($this->flight->homecoming_till_date)->format('Y-m-d'));
            $this->endElement();

            foreach ($this->booking->travelers as $traveler)
            {
                $this->createElement("PaxID", null, $traveler->uuid);
                $this->endElement();
            }

            $this->createElement("FlightAssignment");
            
            $this->createElement("Inbound");
            $this->createElement("AirportDepart", null, $this->flight->base_haven);
            $this->endElement();

            $this->createElement("AirportArrive", null, $this->flight->foreign_haven);
            $this->endElement();

            $this->createElement("DateTimeDepart", ["Date" => cpdate($this->flight->departure_from_date)->format('Y-m-d'), "Time" => cpdate($this->flight->departure_from_date)->format('Hi')]);
            $this->endElement();

            $this->createElement("DateTimeArrive", ["Date" => cpdate($this->flight->departure_till_date)->format('Y-m-d'), "Time" => cpdate($this->flight->departure_till_date)->format('Hi')]);
            $this->endElement();

            $this->createElement("FlightNumber", null, $this->flight->departure_flight_number);
            $this->endElement();

            $this->createElement("Supplier", ["ID" => $this->flight->basSupplier->code, "Code" => $this->flight->basSupplier->code], $this->flight->basSupplier->brand);
            $this->endElement();
            $this->endElement();

            $this->createElement("Outbound");
            $this->createElement("AirportDepart", null, $this->flight->foreign_haven);
            $this->endElement();

            $this->createElement("AirportArrive", null, $this->flight->base_haven);
            $this->endElement();

            $this->createElement("DateTimeDepart", ["Date" => cpdate($this->flight->homecoming_from_date)->format('Y-m-d'), "Time" => cpdate($this->flight->homecoming_from_date)->format('Hi')]);
            $this->endElement();

            $this->createElement("DateTimeArrive", ["Date" => cpdate($this->flight->homecoming_till_date)->format('Y-m-d'), "Time" => cpdate($this->flight->homecoming_till_date)->format('Hi')]);
            $this->endElement();

            $this->createElement("FlightNumber", null, $this->flight->homecoming_flight_number);
            $this->endElement();

            $this->createElement("Supplier", ["ID" => $this->flight->basSupplier->code, "Code" => $this->flight->basSupplier->code], $this->flight->basSupplier->brand);
            $this->endElement();
            $this->endElement();

            $this->endElement();
            # TransferAssingment for Flights END
            $this->endElement();

            $this->createElement("AccommodationAssignment");

            $this->createElement("Name", null, $this->hotel->name);
            $this->endElement();

            $this->createElement("Place", null, $this->hotel->geo->city);
            $this->endElement();

            $this->createElement("Street", null, $this->hotel->geo->street_name);
            $this->endElement();

            $this->createElement("Place", null, $this->hotel->geo->street_number);
            $this->endElement();

            # TransferAssignment END
            $this->endElement();
        }

        # PaxAssignment
        $this->endElement();

        # Segments
        $this->createElement("Segments");

        if(!is_null($this->flight))
        {
            $this->createElement("Flights", ["SegmentCount" => 1], $this->booking->code);
            $this->createElement("Provider", null, $this->booking->code. "_FLIGHT");
            $this->endElement();

            $this->createElement("ProviderName", null, $this->flight->basSupplier->brand);
            $this->endElement();

            $this->createElement("Type", null, "Return");
            $this->endElement();

            $this->createElement("FlightTo");
            $this->createElement("Stopovers", ["Available" => "no", "Amount" => 0]);
            $this->createElement("Stopover", ["Sequence" => 0]);
            $this->createElement("AirportDepart", ["Code" => $this->flight->base_haven], $this->flight->base_haven);
            $this->endElement();

            $this->createElement("AirportArrive", ["Code" => $this->flight->foreign_haven], $this->flight->foreign_haven);
            $this->endElement();

            $this->createElement("DateTimeDepart", ["Date" => cpdate($this->flight->departure_from_date)->format('Y-m-d'), "Time" => cpdate($this->flight->departure_from_date)->format('Hi')]);
            $this->endElement();

            $this->createElement("DateTimeArrive", ["Date" => cpdate($this->flight->departure_till_date)->format('Y-m-d'), "Time" => cpdate($this->flight->departure_till_date)->format('Hi')]);
            $this->endElement();

            $this->createElement("Flightnumber", null, $this->flight->departure_flight_number);
            $this->endElement();

            $this->endElement();
            $this->endElement();
            $this->endElement();
/* 
					<Flight SegmentCount="1" ID="{{ $booking->code }}_FLIGHT">
						<FlightTo>
							<Stopovers Available="no" Amount="0">
								<Stopover Sequence="0">
									<FlightNumber>{{ $flight->departure_flight_number }}</FlightNumber>
									<Class />
									<Supplier ID="{{ $flight->basSupplier->code }}" Code="{{ $flight->basSupplier->code }}">{{ $flight->basSupplier->brand }}</Supplier>
								</Stopover>
							</Stopovers>
							<AirportDepart Code="{{ $flight->base_haven }}">{{ $flight->base_haven }}</AirportDepart>
							<AirportArrive Code="{{ $flight->foreign_haven }}">{{ $flight->foreign_haven }}</AirportArrive>
							<DateTimeDepart Date="{{ cpdate($flight->departure_from_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->departure_from_date)->format('Hi') }}" />
							<DateTimeArrive Date="{{ cpdate($flight->departure_till_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->departure_till_date)->format('Hi') }}" />
							<FlightNumber>{{ $flight->departure_flight_number }}</FlightNumber>
							<Classes />
							<Supplier ID="{{ $flight->basSupplier->code }}" Code="{{ $flight->basSupplier->code }}">{{ $flight->basSupplier->brand }}</Supplier>
						</FlightTo>
						<FlightFrom>
							<Stopovers Available="no" Amount="0">
								<Stopover Sequence="0">
									<AirportDepart ID="84" Code="{{ $flight->foreign_haven }}">{{ $flight->foreign_haven }}</AirportDepart>
									<AirportArrive ID="66" Code="{{ $flight->base_haven }}">{{ $flight->base_haven }}</AirportArrive>
									<DateTimeDepart Date="{{ cpdate($flight->homecoming_from_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->homecoming_from_date)->format('Hi') }}" />
									<DateTimeArrive Date="{{ cpdate($flight->homecoming_till_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->homecoming_till_date)->format('Hi') }}" />
									<FlightNumber>{{ $flight->homecoming_flight_number }}</FlightNumber>
									<Class />
									<Supplier ID="{{ $flight->basSupplier->code }}" Code="{{ $flight->basSupplier->code }}">{{ $flight->basSupplier->brand }}</Supplier>
								</Stopover>
							</Stopovers>
							<AirportDepart ID="84" Code="{{ $flight->foreign_haven }}">{{ $flight->foreign_haven }}</AirportDepart>
							<AirportArrive ID="66" Code="{{ $flight->base_haven }}">{{ $flight->base_haven }}</AirportArrive>
							<DateTimeDepart Date="{{ cpdate($flight->homecoming_from_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->homecoming_from_date)->format('Hi') }}" />
							<DateTimeArrive Date="{{ cpdate($flight->homecoming_till_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->homecoming_till_date)->format('Hi') }}" />
							<FlightNumber>{{ $flight->homecoming_flight_number }}</FlightNumber>
							<Classes />
							<Supplier ID="{{ $flight->basSupplier->code }}" Code="{{ $flight->basSupplier->code }}">{{ $flight->basSupplier->brand }}</Supplier>
						</FlightFrom>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="{{ $flight->price*100 }}">{{ $flight->price*100 }}</Price>
						</PriceInfo>
					</Flight>
 */
            $this->endElement();
        }

        $this->endElement();

        #RecapResponse
        $this->endElement();
        #DPResponse
        $this->endElement();
        #DynamicPackageMessage
        $this->endElement();

        $this->endDocument();
    }

    private function createElement(string $name, ?array $attributes = null, ?string $value = null)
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

    private function createControlHeader()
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

    private function createPaxElement(Traveler $traveler)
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

    private function createHomeStayElement(Core $booking)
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

    private function createContactElement(Core $booking)
    {
        $this->createElement('Contact');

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

    private function createProvidersInThisBooking(Core $booking)
    {
        $this->createElement('ProvidersInThisBooking');

        if (count($booking->transports) >= 1) {
            $this->createElement('Provider', ["Type" => "Flight"]);

            $this->createElement('Name', null, $booking->transports->first()->arrangement_airport->organizer);
            $this->endElement();

            $this->createElement("Supplier", ["ID" => $booking->transports->first()->arrangement_airport->basSupplier->code], $booking->transports->first()->arrangement_airport->basSupplier->brand);
            $this->endElement();

            $this->endElement();
        }

        if (count($booking->hotel_rooms) >= 1) {
            $this->createElement('Provider', ["Type" => "Accommodation"]);

            $this->createElement('Name', null, $booking->hotel_rooms->first()->hotel->basSupplier->code);
            $this->endElement();

            $this->createElement("Supplier", ["ID" => $booking->hotel_rooms->first()->hotel->basSupplier->code], $booking->hotel_rooms->first()->hotel->basSupplier->brand);
            $this->endElement();

            $this->endElement();
        }

        if (count($booking->bibs) >= 1) {
            foreach ($booking->bibs->unique('arrangement') as $bib) {
                $this->createElement('Provider', ["Type" => "Transfer"]);

                $this->createElement('Name', null, $bib->arrangement->basSupplier->code);
                $this->endElement();

                $this->createElement("Supplier", ["ID" => $bib->arrangement->basSupplier->code], $bib->arrangement->basSupplier->brand);
                $this->endElement();

                $this->endElement();
            }
        }

        $this->endElement();
    }

    private function createFlightAssignment(Core $booking, $flight)
    {
        $this->createElement('FlightAssignment');
        
        $this->createElement('FlightID', null, $this->booking->code);
        $this->endElement();

        $this->createElement('DateDepart', null, cpdate($this->flight->departure_from_date)->format('Y-m-d'));
        $this->endElement();

        $this->createElement('DateArrive', null, cpdate($this->flight->homecoming_till_date)->format('Y-m-d'));
        $this->endElement();
        
        foreach ($this->booking->transports as $transport) {
            $this->createElement("PaxID", null, $transport->traveler->uuid);
            $this->endElement();
        }

        $this->endElement();
    }

    private function createAccommodationAssignment(Core $booking)
    {
        $this->createElement('AccommodationAssignment');

        $this->createElement('AccommodationID', null, $this->booking->code . "_ACCO");
        $this->endElement();

        $this->createElement('DateArrive', null, cpdate($this->booking->departure_date)->format('Y-m-d'));
        $this->endElement();

        $this->createElement('DateDepart', null, cpdate($this->booking->homecoming_date)->format('Y-m-d'));
        $this->endElement();

        #RoomAssignment
        $this->createElement('RoomAssignment');
        foreach ($this->booking->hotel_rooms as $room) {
            $this->createElement('Room');
            $this->createElement('RoomID', null, $room->id);
            $this->endElement();

            $this->createElement('Quantity', null, 1);
            $this->endElement();

            $this->createElement('BoardAssignment');

            $this->createElement('BoardType', null, null);
            $this->endElement();

            foreach ($room->travelers as $t) {
                $this->createElement('PaxID', null, $t->uuid);
                $this->endElement();
            }

            $this->endElement();

            foreach ($room->travelers as $t) {
                $this->createElement('PaxID', null, $t->uuid);
                $this->endElement();
            }
            #Room END
            $this->endElement();
        }
        #RoomAssignment END
        $this->endElement();

        # AccommodationAssignment END
        $this->endElement();
    }
}