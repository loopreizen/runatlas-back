<?xml version="1.0" encoding="UTF-8" ?>
<DynamicPackageMessage VersionID="1.0">
	<Control Language="NL" Culture="nl-NL" Test="ja">
		<Extended>
			<SendingServer />
			<SendingAppID />
		</Extended>
		<XRequestID />
		<CustomerIP />
		<SenderSessionID />
		<Date>{{ $booking->created_at->format('Y-m-d') }}</Date>
		<Time>{{ $booking->created_at->format('H:i') }}</Time>
		<SenderID />
		<SenderLocalID />
		<SenderRemoteID />
		<RequestID>RecapBooking</RequestID>
	</Control>
	<DPResponse>
		<RecapResponse>
			<ProvidersInThisBooking>
@if(count($booking->transports) >= 1)
				<Provider Type="Flight">
					<Name>{{ $booking->transports->first()->arrangement_airport->organizer }}</Name>
					<Supplier ID="{{ $booking->transports->first()->arrangement_airport->basSupplier->code }}">{{ $booking->transports->first()->arrangement_airport->basSupplier->brand }}</Supplier>
				</Provider>
@endif
@if(count($booking->hotel_rooms) >= 1)
				<Provider Type="Accommodation">
					<Name>{{ $booking->hotel_rooms->first()->hotel->name }}</Name>
					<Supplier ID="{{ $booking->hotel_rooms->first()->hotel->basSupplier->code }}">{{ $booking->hotel_rooms->first()->hotel->basSupplier->brand }}</Supplier>
				</Provider>
@endif
			</ProvidersInThisBooking>
			<NumberOfAdults>{{ $booking->traveler_count }}</NumberOfAdults>
			<PaxDetails>
@foreach ($booking->travelers as $traveler)
				<PaxDescription>
					<PaxID>{{ $traveler->uuid }}</PaxID>
					<GivenNames>{{ $traveler->first_name }}</GivenNames>
					<Initials>T</Initials>
					<Infix></Infix>
					<Name>{{ $traveler->last_name }}</Name>
					<DateOfBirth>{{ $traveler->date_of_birth }}</DateOfBirth>
					<Gender>{{ $traveler->title == "mr." ? "M" : "V" }}</Gender>
					<Nationality Code="NL">NL</Nationality>
				</PaxDescription>
@endforeach
				<HomeStay>
					<GivenNames>{{ $booking->ice_first_name }}</GivenNames>
					<Initials>T</Initials>
					<Infix />
					<Name>{{ $booking->ice_last_name }}</Name>
					<TelHome>
						<CountryCode>+31</CountryCode>
						<AreaNumber>06</AreaNumber>
						<ClientNumber>12345678</ClientNumber>
					</TelHome>
				</HomeStay>
				<Contact>
					<FirstName>{{ $booking->first_name }}</FirstName>
					<Infix></Infix>
					<Name>{{ $booking->last_name }}</Name>
					<Gender>{{ $booking->title == "mr." ? "M" : "V" }}</Gender>
					<DateOfBirth />
					<Street>{{ $booking->address }}</Street>
					<HouseNumber>1</HouseNumber>
					<Zipcode>{{ $booking->zipcode }}</Zipcode>
					<Place>{{ $booking->city }}</Place>
					<Country Code="NL">NL</Country>
					<TelHome>
						<CountryCode>+31</CountryCode>
						<AreaNumber></AreaNumber>
						<ClientNumber>{{ $booking->phone }}</ClientNumber>
					</TelHome>
					<TelMobile>
						<CountryCode>0</CountryCode>
						<AreaNumber />
						<ClientNumber />
					</TelMobile>
					<Email>{{ $booking->email }}</Email>
				</Contact>
			</PaxDetails>
			<PaxAssignments>
@if(!is_null($flight))
				<FlightAssignment>
					<FlightID>{{ $booking->code }}_FLGHT</FlightID>
					<DateDepart>{{ cpdate($flight->departure_from_date)->format('Y-m-d') }}</DateDepart>
					<DateArrive>{{ cpdate($flight->homecoming_till_date)->format('Y-m-d') }}</DateArrive>
@foreach ($booking->transports as $transport)
					<PaxID>{{ $transport->traveler->uuid }}</PaxID>
@endforeach
				</FlightAssignment>
@endif
				<AccommodationAssignment>
					<AccommodationID>{{ $chosen_hotel->uuid }}</AccommodationID>
					<DateArrive>{{ cpdate($booking->departure_date)->format('Y-m-d') }}</DateArrive>
					<DateDepart>{{ cpdate($booking->homecoming_date)->format('Y-m-d') }}</DateDepart>
					<RoomAssignment>
@foreach ($booking->hotel_rooms as $room)
						<RoomID>{{ $room->id }}</RoomID>
						<Quantity>1</Quantity>
						<BoardAssignment>
							<BoardType />
@foreach($room->travelers as $t)
							<PaxID>{{ $t->uuid }}</PaxID>
@endforeach
						</BoardAssignment>
@foreach($room->travelers as $t)
						<PaxID>{{ $t->uuid }}</PaxID>
@endforeach
@endforeach
					</RoomAssignment>
				</AccommodationAssignment>
@if(!is_null($flight))
				<TransferAssignment>
					<TransferID>{{ $booking->code }}_TRNS</TransferID>
					<DateInbound>{{ cpdate($flight->departure_from_date)->format('Y-m-d') }}</DateInbound>
					<DateOutbound>{{ cpdate($flight->homecoming_till_date)->format('Y-m-d') }}</DateOutbound>
@foreach ($booking->travelers as $traveler)
					<PaxID>{{ $traveler->uuid }}</PaxID>
@endforeach
					<FlightAssignment>
						<Inbound>
							<AirportDepart>{{ $flight->base_haven }}</AirportDepart>
							<AirportArrive>{{ $flight->foreign_haven }}</AirportArrive>
							<DateTimeDepart Date="{{ cpdate($flight->departure_from_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->departure_from_date)->format('Hi') }}" />
							<DateTimeArrive Date="{{ cpdate($flight->departure_till_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->departure_till_date)->format('Hi') }}" />
							<FlightNumber>{{ $flight->departure_flight_number }}</FlightNumber>
							<Supplier ID="{{ $flight->basSupplier->code }}" Code="{{ $flight->basSupplier->code }}">{{ $flight->basSupplier->brand }}</Supplier>
						</Inbound>
						<Outbound>
							<AirportDepart>{{ $flight->foreign_haven }}</AirportDepart>
							<AirportArrive>{{ $flight->base_haven }}</AirportArrive>
							<DateTimeDepart Date="{{ cpdate($flight->homecoming_from_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->homecoming_from_date)->format('Hi') }}" />
							<DateTimeArrive Date="{{ cpdate($flight->homecoming_till_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->homecoming_till_date)->format('Hi') }}" />
							<FlightNumber>{{ $flight->homecoming_flight_number }}</FlightNumber>
							<Supplier ID="{{ $flight->basSupplier->code }}" Code="{{ $flight->basSupplier->code }}">{{ $flight->basSupplier->brand }}</Supplier>
						</Outbound>
					</FlightAssignment>
					<AccommodationAssignment>
						<Name>{{ $chosen_hotel->name }}</Name>
						<Place>{{ $chosen_hotel->geo->city }}</Place>
						<Street>{{ $chosen_hotel->geo->street_name }}</Street>
						<HouseNumber>{{ $chosen_hotel->geo->street_number }}</HouseNumber>
					</AccommodationAssignment>
				</TransferAssignment>
@endif
			</PaxAssignments>
			<Segments>
@if(!is_null($flight))
				<Flights>
					<Flight>
						<Provider>{{ $booking->uuid }}_FLIGHT</Provider>
						<ProviderName>{{ $flight->basSupplier->brand }}</ProviderName>
						<Type>Return</Type>
						<FlightTo>
							<Stopovers Available="no" Amount="0">
								<Stopover Sequence="0">
									<AirportDepart Code="{{ $flight->base_haven }}">{{ $flight->base_haven }}</AirportDepart>
									<AirportArrive Code="{{ $flight->foreign_haven }}">{{ $flight->foreign_haven }}</AirportArrive>
									<DateTimeDepart Date="{{ cpdate($flight->departure_from_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->departure_from_date)->format('Hi') }}" />
									<DateTimeArrive Date="{{ cpdate($flight->departure_till_date)->format('Y-m-d') }}" Time="{{ cpdate($flight->departure_till_date)->format('Hi') }}" />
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
				</Flights>
@endif
				<Accommodations>
					<Accommodation SegmentCount="1" ID="{{ $chosen_hotel->uuid }}" WaverunnerID="" Label="">
						<Provider>{{ $chosen_hotel->uuid }}</Provider>
						<ProviderName>{{ $chosen_hotel->name }}</ProviderName>
						<Dates Arrive="{{ $booking->departure_date }}" Depart="{{ $booking->homecoming_date }}" />
						<AccommodationType ID="1" Code="HOT">Hotel</AccommodationType>
						<Name>{{ $chosen_hotel->name }}</Name>
						<Class />
						<Country Code="{{ $chosen_hotel->geo->country->code }}">{{ ucfirst($chosen_hotel->geo->country->name) }}</Country>
						<Place>{{ ucfirst($chosen_hotel->geo->city) }}</Place>
						<Description />
						<Image />
						<Rooms>
@foreach ($booking->hotel_rooms as $room)
@switch($room->room_type)
@case('singleroom')
							<Room>
								<Hash />
								<ID>{{ $room->id }}</ID>
								<Type>1PK</Type>
								<Name>SINGLEROOM</Name>
								<Supplier ID="{{ $chosen_hotel->basSupplier->code }}" Code="{{ $chosen_hotel->basSupplier->code }}">{{ $chosen_hotel->basSupplier->brand }}</Supplier>
								<MinOccupancy>1</MinOccupancy>
								<MaxOccupancy>1</MaxOccupancy>
								<Allotment>1</Allotment>
								<Boards />
								<PriceInfo>
									<Price Currency="EUR" PricePer="KA" NetPrice="{{ $room->truetotal*100 }}">{{ $room->truetotal*100 }}</Price>
								</PriceInfo>
								<Status>
									<StatusID>1</StatusID>
									<Description>OK</Description>
								</Status>
							</Room>
@break
@case('tripleroom')
							<Room>
								<Hash />
								<ID>{{ $room->id }}</ID>
								<Type>3PK</Type>
								<Name>TRIPLEROOM</Name>
								<Supplier ID="{{ $chosen_hotel->basSupplier->code }}" Code="{{ $chosen_hotel->basSupplier->code }}">{{ $chosen_hotel->basSupplier->brand }}</Supplier>
								<MinOccupancy>3</MinOccupancy>
								<MaxOccupancy>3</MaxOccupancy>
								<Allotment>1</Allotment>
								<Boards />
								<PriceInfo>
									<Price Currency="EUR" NetPrice="{{ $room->truetotal*100 }}">{{ $room->truetotal*100 }}</Price>
								</PriceInfo>
								<Status>
									<StatusID>1</StatusID>
									<Description>OK</Description>
								</Status>
							</Room>
@break
@default
							<Room>
								<Hash />
								<ID>{{ $room->id }}</ID>
								<Type>2PK</Type>
								<Name>DOUBLEROOM</Name>
								<Supplier ID="{{ $chosen_hotel->basSupplier->code }}" Code="{{ $chosen_hotel->basSupplier->code }}">{{ $chosen_hotel->basSupplier->brand }}</Supplier>
								<MinOccupancy>2</MinOccupancy>
								<MaxOccupancy>2</MaxOccupancy>
								<Allotment>1</Allotment>
								<Boards />
								<PriceInfo>
									<Price Currency="EUR" NetPrice="{{ $room->truetotal*100 }}">{{ $room->truetotal*100 }}</Price>
								</PriceInfo>
								<Status>
									<StatusID>1</StatusID>
									<Description>OK</Description>
								</Status>
							</Room>
@endswitch
@endforeach
						</Rooms>
						<ExtendedInformation />
					</Accommodation>
				</Accommodations>
@if(!is_null($flight) && ($flight->transfer_included || ($flight->transfer_optional && $flight->want_transfer)))
				<Transfers>
					<Transfer ID="{{ $booking->code }}_TRNS">
						<Provider>{{ $booking->code }}_TRNS</Provider>
						<ProviderName />
						<SearchType>Return</SearchType>
						<Airport Code="{{ $flight->foreign_haven }}" />
						<Location>{{ $chosen_hotel->name }}</Location>
						<DateTimeInbound Date="{{ cpdate($booking->departure_date)->format('Y-m-d') }}" Time="{{ cpdate($booking->departure_date)->format('Hi') }}" />
						<DateTimeOutbound Date="{{ cpdate($booking->homecoming_date)->format('Y-m-d') }}" Time="{{ cpdate($booking->homecoming_date)->format('Hi') }}" />
						<Name></Name>
						<TravelTime />
						<Description />
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="{{ $flight->transfer_price*100 }}">{{ $flight->transfer_price*100 }}</Price>
						</PriceInfo>
					</Transfer>
				</Transfers>
@endif
			</Segments>
			<AdditionalProducts />
			<PricesResponse>
@if(!is_null($flight))
				<Flights>
					<Flight ID="{{ $booking->uuid }}_FLIGHT">
						<Provider>{{ $booking->uuid }}_FLIGHT</Provider>
						<Type>Return</Type>
						<DateDepart>{{ cpdate($booking->departure_date)->format('Y-m-d') }}</DateDepart>
						<DateArrive>{{ cpdate($booking->homecoming_date)->format('Y-m-d') }}</DateArrive>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="{{ $flight->price*100 }}">{{ $flight->price*100 }}</Price>
							<PriceDetails>
								<PriceDescription>{{ $flight->base_haven }} - {{ $flight->foreign_haven }}</PriceDescription>
								<PriceCode>001</PriceCode>
								<Price Currency="EUR" PricePer="PA">{{ ($flight->price / 2)*100 }}</Price>
								<SegmentType>Outbound</SegmentType>
								<Quantity>1</Quantity>
							</PriceDetails>
							<PriceDetails>
								<PriceDescription>{{ $flight->foreign_haven }} - {{ $flight->base_haven }}</PriceDescription>
								<PriceCode>001</PriceCode>
								<Price Currency="EUR" PricePer="PA">{{ ($flight->price / 2)*100 }}</Price>
								<SegmentType>Inbound</SegmentType>
								<Quantity>1</Quantity>
							</PriceDetails>
						</PriceInfo>
						<Message>
							<MessageID>0</MessageID>
							<MessageType>erratum</MessageType>
							<Description />
						</Message>
					</Flight>
				</Flights>
@endif
				<Accommodations>
					<Accommodation ID="{{ $chosen_hotel->uuid }}">
						<Provider>{{ $chosen_hotel->uuid }}</Provider>
						<DateArrive>{{ cpdate($booking->departure_date)->format('Y-m-d') }}</DateArrive>
						<DateDepart>{{ cpdate($booking->homecoming_date)->format('Y-m-d') }}</DateDepart>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="{{ $booking->hotel_rooms->sum("truetotal")*100 }}">{{ $booking->hotel_rooms->sum("truetotal")*100 }}</Price>
@foreach ($booking->hotel_rooms as $room)
							<PriceDetails>
								<PriceDescription>{{ $room->room_type }}</PriceDescription>
								<PriceCode>001</PriceCode>
								<Price currency="EUR" Price="PA">{{ $room->truetotal*100 }}</Price>
								<Quantity>1</Quantity>
							</PriceDetails>
@endforeach
						</PriceInfo>
					</Accommodation>
				</Accommodations>
@if(!is_null($flight) && ($flight->transfer_included || ($flight->transfer_optional && $flight->want_transfer)))
				<Transfers>
					<Transfer ID="{{ $booking->code }}_TRNS">
						<Provider>3001</Provider>
						<DateInbound>{{ cpdate($booking->departure_date)->format('Y-m-d') }}</DateInbound>
						<DateOutbound>{{ cpdate($booking->homecoming_date)->format('Y-m-d') }}</DateOutbound>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="{{ $flight->transfer_price*100 }}">{{ $flight->transfer_price*100 }}</Price>
							<PriceDetails>
								<PriceDescription />
								<PriceCode>1</PriceCode>
								<Price Currency="EUR" PricePer="TP">{{ $flight->transfer_price*100 }}</Price>
								<Quantity>1</Quantity>
							</PriceDetails>
						</PriceInfo>
					</Transfer>
				</Transfers>
@endif
			</PricesResponse>
			<BookResponse>
@if(!is_null($flight))				
				<Flights>
					<Flight ID="{{ $booking->uuid }}_FLIGHT">
						<DateDepart>{{ cpdate($flight->departure_date)->format('Y-m-d') }}</DateDepart>
						<DateArrive>{{ cpdate($flight->homecoming_date)->format('Y-m-d') }}</DateArrive>
						<BookData>
							<BookID>{{ $booking->uuid }}_FLIGHT</BookID>
							<Date>{{ $booking->updated_at->format("Y-m-d") }}</Date>
							<Time>{{ $booking->updated_at->format("H:i:s") }}</Time>
							<Status>
								<StatusID>1</StatusID>
								<Description>OK</Description>
							</Status>
						</BookData>
					</Flight>
				</Flights>
@endif
				<Accommodations>
					<Accommodation ID="{{ $chosen_hotel->uuid }}">
						<DateArrive>{{ cpdate($booking->departure_date)->format('Y-m-d') }}</DateArrive>
						<DateDepart>{{ cpdate($booking->homecoming_date)->format('Y-m-d') }}</DateDepart>
						<BookData>
							<BookID>{{ $chosen_hotel->uuid }}</BookID>
							<Date>{{ $booking->created_at->format('Y-m-d') }}</Date>
							<Time>00:00:00</Time>
							<OptionDate>{{ $booking->created_at->format('Y-m-d') }}</OptionDate>
							<Status>
								<StatusID>1</StatusID>
								<Description>OK</Description>
							</Status>
							<Reference />
						</BookData>
					</Accommodation>
				</Accommodations>
@if(!is_null($flight) && ($flight->transfer_included || ($flight->transfer_optional && $flight->want_transfer)))
				<Transfers>
					<Transfer ID="{{ $booking->code }}_TRNS">
						<Provider>1</Provider>
						<DateInbound>{{ cpdate($booking->departure_date)->format('Y-m-d') }}</DateInbound>
						<DateOutbound>{{ cpdate($booking->homecoming_date)->format('Y-m-d') }}</DateOutbound>
						<BookData>
							<BookID>{{ $booking->code }}_TRNS</BookID>
							<Date>{{ $booking->created_at->format('Y-m-d') }}</Date>
							<Time>{{ $booking->created_at->format('H:i') }}</Time>
							<Status>
								<StatusID>1</StatusID>
								<Description>OK</Description>
							</Status>
						</BookData>
					</Transfer>
				</Transfers>
@endif
				<BookData>
					<BookID>{{ $booking->code }}</BookID>
					<Date>{{ $booking->created_at->format('Y-m-d') }}</Date>
					<Time>{{ $booking->created_at->format('H:i') }}</Time>
					<Status>
						<StatusID>1</StatusID>
						<Description>OK</Description>
					</Status>
				</BookData>
			</BookResponse>
			<XRecapAdditions>
				<BookingReference>{{ $booking->code }}</BookingReference>
				<PaymentFee>
					<Description>Betalingskosten iDEAL/iDEAL</Description>
					<Price>0</Price>
					<PaymentID>{{ $payment->mollie_id }}</PaymentID>
					<Reference>{{ $payment->description }}</Reference>
					<PayedAmount>{{ $payment->amount*100 }}</PayedAmount>
					<IsDownPayment>false</IsDownPayment>
				</PaymentFee>
@if(true) {{-- If profile has calamity funds active --}}
				<PriceInfo Type="CALAMITEITEN">
					<Description>Calamiteitenfonds</Description>
					<Price>250</Price>
				</PriceInfo>
@endif
				<Contact>
					<PaxID></PaxID>
					<Initials>{{ ucfirst(substr($booking->first_name, 0, 1)) }}</Initials>
					<Infix></Infix>
					<Name>{{ $booking->last_name }}</Name>
					<Gender>{{ $booking->title == "mr." ? "M" : "V" }}</Gender>
					<Address>{{ $booking->address }}</Address>
					<Zipcode>{{ $booking->zipcode }}</Zipcode>
					<Place>{{ $booking->city }}</Place>
					<Country>NL</Country>
					<TelHome>{{ $booking->phone }}</TelHome>
					<TelMobile />
					<Email>{{ $booking->email }}</Email>
				</Contact>
			</XRecapAdditions>
		</RecapResponse>
	</DPResponse>
</DynamicPackageMessage>