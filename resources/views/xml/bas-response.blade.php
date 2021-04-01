<?xml version="1.0" encoding="UTF-8" ?>
<DynamicPackageMessage VersionID="1.0">
	<Control Language="NL" Culture="nl-NL" Test="ja">
		<Extended>
			<SendingServer></SendingServer>
			<SendingAppID></SendingAppID>
		</Extended>
		<XRequestID>1:tsgcnqvevrgzjkkjahpyajfvyuruljbslzb</XRequestID>
		<CustomerIP>123.123.123.123</CustomerIP>
		<SenderSessionID>PVWSB000001926113475</SenderSessionID>
		<Date>{{ $booking->created_at->format('Y-m-d') }}</Date>
		<Time>{{ $booking->created_at->format('H:i') }}</Time>
		<SenderID></SenderID>
		<SenderLocalID></SenderLocalID>
		<SenderRemoteID></SenderRemoteID>
		<RequestID>RecapBooking</RequestID>
	</Control>
	<DPResponse>
		<RecapResponse>
			<ProvidersInThisBooking>
				<Provider ID="1" Type="Flight">
					<Name>Elsy Arres (Low cost)</Name>
					<Supplier ID="FR">Ryanair</Supplier>
				</Provider>
				<Provider ID="1012" Type="Accommodation">
					<Name>Jumbo Tours</Name>
				</Provider>
				<Provider ID="3001" Type="Transfer">
					<Name>Holiday Taxis</Name>
				</Provider>
			</ProvidersInThisBooking>
			<PaxDetails>
				@foreach ($booking->travelers as $traveler)
				<PaxDescription>
					<PaxID>{{ $loop->index+1 }}</PaxID>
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
				@if(count($booking->transports) > 0)
				@foreach ($booking->transports as $transport)
				<FlightAssignment>
					<FlightID>FREINGRO05051909100505191110-EINGRO-EUR2000-[PYT]|FRGROEIN09051906350905190845-GROEIN-EUR2000-[PYT]</FlightID>
					<DateDepart>{{ $transport->departure_date }}</DateDepart>
					<DateArrive>{{ $booking->homecoming_date }}</DateArrive>
					<PaxID>1</PaxID>
					<PaxID>2</PaxID>
				</FlightAssignment>
				@endforeach
				@endif
				<AccommodationAssignment>
					<AccommodationID>144</AccommodationID>
					<DateArrive>2019-05-05</DateArrive>
					<DateDepart>2019-05-09</DateDepart>
					<RoomAssignment>
						<RoomID>2:0:0:1OZ:AI</RoomID>
						<Quantity>1</Quantity>
						<BoardAssignment>
							<BoardType>AI</BoardType>
							<PaxID>1</PaxID>
							<PaxID>2</PaxID>
						</BoardAssignment>
						<PaxID>1</PaxID>
						<PaxID>2</PaxID>
					</RoomAssignment>
				</AccommodationAssignment>
				<TransferAssignment>
					<TransferID>ABCD-U1EC315FF</TransferID>
					<DateInbound>2019-05-05</DateInbound>
					<DateOutbound>2019-05-09</DateOutbound>
					<PaxID>1</PaxID>
					<PaxID>2</PaxID>
					<FlightAssignment>
						<Inbound>
							<AirportDepart>EIN</AirportDepart>
							<AirportArrive>GRO</AirportArrive>
							<DateTimeDepart Date="2019-05-05" Time="0910" />
							<DateTimeArrive Date="2019-05-05" Time="1110" />
							<FlightNumber>9124</FlightNumber>
							<Supplier ID="FR" Code="FR">Ryanair</Supplier>
						</Inbound>
						<Outbound>
							<AirportDepart>GRO</AirportDepart>
							<AirportArrive>EIN</AirportArrive>
							<DateTimeDepart Date="2019-05-09" Time="0635" />
							<DateTimeArrive Date="2019-05-09" Time="0845" />
							<FlightNumber>9123</FlightNumber>
							<Supplier ID="FR" Code="FR">Ryanair</Supplier>
						</Outbound>
					</FlightAssignment>
					<AccommodationAssignment>
						<Name>Santa Susanna Resort</Name>
						<Place>Santa Susanna</Place>
						<Street>tba</Street>
						<HouseNumber>tba</HouseNumber>
					</AccommodationAssignment>
				</TransferAssignment>
			</PaxAssignments>
			<Segments>
				<Flights>
					<Flight ID="FREINGRO05051909100505191110-EINGRO-EUR2000-[PYT]|FRGROEIN09051906350905190845-GROEIN-EUR2000-[PYT]">
						<Provider>1</Provider>
						<ProviderName>Elsy Arres (Low cost)</ProviderName>
						<Type>Return</Type>
						<FlightTo>
							<Stopovers Available="no" Amount="0">
								<Stopover Sequence="0">
									<AirportDepart ID="66" Code="EIN">Eindhoven (EIN)</AirportDepart>
									<AirportArrive ID="84" Code="GRO">Gerona - Barcelona (GRO)</AirportArrive>
									<DateTimeDepart Date="2019-05-05" Time="0910" />
									<DateTimeArrive Date="2019-05-05" Time="1110" />
									<FlightNumber>FR9124</FlightNumber>
									<Class ID="1">Economy</Class>
									<Supplier ID="FR" Code="FR">Ryanair</Supplier>
								</Stopover>
							</Stopovers>
							<AirportDepart ID="66" Code="EIN">Eindhoven (EIN)</AirportDepart>
							<AirportArrive ID="84" Code="GRO">Gerona (Barcelona) (GRO)</AirportArrive>
							<DateTimeDepart Date="2019-05-05" Time="0910" />
							<DateTimeArrive Date="2019-05-05" Time="1110" />
							<FlightNumber>9124</FlightNumber>
							<Classes>
								<Class ID="1">Economy</Class>
							</Classes>
							<Supplier ID="FR" Code="FR">Ryanair</Supplier>
						</FlightTo>
						<FlightFrom>
							<Stopovers Available="no" Amount="0">
								<Stopover Sequence="0">
									<AirportDepart ID="84" Code="GRO">Gerona - Barcelona (GRO)</AirportDepart>
									<AirportArrive ID="66" Code="EIN">Eindhoven (EIN)</AirportArrive>
									<DateTimeDepart Date="2019-05-09" Time="0635" />
									<DateTimeArrive Date="2019-05-09" Time="0845" />
									<FlightNumber>FR9123</FlightNumber>
									<Class ID="1">Economy</Class>
									<Supplier ID="FR" Code="FR">Ryanair</Supplier>
								</Stopover>
							</Stopovers>
							<AirportDepart ID="84" Code="GRO">Gerona (Barcelona) (GRO)</AirportDepart>
							<AirportArrive ID="66" Code="EIN">Eindhoven (EIN)</AirportArrive>
							<DateTimeDepart Date="2019-05-09" Time="0635" />
							<DateTimeArrive Date="2019-05-09" Time="0845" />
							<FlightNumber>9123</FlightNumber>
							<Classes>
								<Class ID="1">Economy</Class>
							</Classes>
							<Supplier ID="FR" Code="FR">Ryanair</Supplier>
						</FlightFrom>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="12094">15678</Price>
						</PriceInfo>
					</Flight>
				</Flights>
				<Accommodations>
					<Accommodation SegmentCount="1" ID="144" WaverunnerID="401513" Label="255">
						<Provider>1012</Provider>
						<ProviderName>Jumbo Tours</ProviderName>
						<Dates Arrive="2019-05-05" Depart="2019-05-09" />
						<AccommodationType ID="1" Code="HOT">Hotel</AccommodationType>
						<Name>Santa Susanna Resort Hotel</Name>
						<Class ID="0">0</Class>
						<Country Code="ES">SPANJE</Country>
						<Place ID="24189">SANTA SUSANNA</Place>
						<Description>This beach hotel has 5 floors with a total 215 bedroom. At guest’s disposal, there is a lobby with 3 lifts, reception opened 24h a day with currency exchange service and a bar-cafeteria from 10 to midnight, a tv room and a game room. Also, there is a souvenir shops, a mini club and internet corner (with charge) and wi-fi connection with charge in the whole building also, a buffet restaurant for all the services. The kids will have lots of fun in the kids club and in the park. A launderette service (charges apply) rounds off the amenities available.</Description>
						<Image>http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(31).jpg</Image>
						<Rooms>
							<Room>
								<Hash>1012~a0a87dd0624229cbc6d13f68108b0b70</Hash>
								<ID>2:0:0:1OZ:AI</ID>
								<Type>2PK</Type>
								<Name>DOUBLE/TWIN NO BALCONY</Name>
								<Supplier ID="1012" Code="1012">Jumbo Tours</Supplier>
								<MinOccupancy>2</MinOccupancy>
								<MaxOccupancy>2</MaxOccupancy>
								<Allotment>1</Allotment>
								<Boards>
									<Board Type="AI" ID="AI" Addition="0">all inclusive</Board>
								</Boards>
								<PriceInfo>
									<Price Currency="EUR" PricePer="KA" NetPrice="19209">22868</Price>
								</PriceInfo>
								<Status>
									<StatusID>1</StatusID>
									<Description>OK</Description>
								</Status>
							</Room>
						</Rooms>
						<ExtendedInformation>
							<Supplier ID="1012">
								<Description>
									<Texts>
										<Text TextType="Description">
											<Item Season="W" Order="1">
												<Header>
													<![CDATA[Description]]>
												</Header>
												<Content>
													<![CDATA[This beach hotel has 5 floors with a total 215 bedroom. At guest’s disposal, there is a lobby with 3 lifts, reception opened 24h a day with currency exchange service and a bar-cafeteria from 10 to midnight, a tv room and a game room. Also, there is a souvenir shops, a mini club and internet corner (with charge) and wi-fi connection with charge in the whole building also, a buffet restaurant for all the services. The kids will have lots of fun in the kids club and in the park. A launderette service (charges apply) rounds off the amenities available.]]>
												</Content>
											</Item>
											<Item Season="W" Order="2">
												<Header>
													<![CDATA[Hotel Facilities]]>
												</Header>
												<Content>
													<![CDATA[Total Rooms (215). 24 hour Reception. Satellite TV.]]>
												</Content>
											</Item>
											<Item Season="W" Order="3">
												<Header>
													<![CDATA[Location Information]]>
												</Header>
												<Content>
													<![CDATA[Distance to beach (1.2 km). Distance to town centre (0.9 km). Distance to airport (40 Km).]]>
												</Content>
											</Item>
											<Item Season="W" Order="4">
												<Header>
													<![CDATA[Airport Information]]>
												</Header>
												<Content>
													<![CDATA[Airport Name (Girona (GRO)).]]>
												</Content>
											</Item>
										</Text>
									</Texts>
								</Description>
								<Images>
									<Image Type="Picture" Order="1">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(31).jpg</Image>
									<Image Type="Picture" Order="2">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(36).jpg</Image>
									<Image Type="Picture" Order="3">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(27).jpg</Image>
									<Image Type="Picture" Order="4">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(22).jpg</Image>
									<Image Type="Picture" Order="5">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(24).jpg</Image>
									<Image Type="Picture" Order="6">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(7).jpg</Image>
									<Image Type="Picture" Order="7">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(15).jpg</Image>
									<Image Type="Picture" Order="8">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(1).jpg</Image>
									<Image Type="Picture" Order="9">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(25).jpg</Image>
									<Image Type="Picture" Order="10">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(37).jpg</Image>
									<Image Type="Picture" Order="11">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(23).jpg</Image>
									<Image Type="Picture" Order="12">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(8).JPG</Image>
									<Image Type="Picture" Order="13">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(5).JPG</Image>
									<Image Type="Picture" Order="14">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(12).JPG</Image>
									<Image Type="Picture" Order="15">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(18).JPG</Image>
									<Image Type="Picture" Order="16">http://images.xtravelsystem.com/slide/files/public//0/4/3/4/Images/santasusanna%20(28).JPG</Image>
								</Images>
							</Supplier>
						</ExtendedInformation>
					</Accommodation>
				</Accommodations>
				<Transfers>
					<Transfer ID="ABCD-U1EC315FF">
						<Provider>3001</Provider>
						<ProviderName>Holiday Taxis</ProviderName>
						<SearchType>Return</SearchType>
						<Airport ID="2" Code="GRO" />
						<Location ID="9" Type="RST">Santa Susanna Resort</Location>
						<DateTimeInbound Date="2019-05-05" Time="1110" />
						<DateTimeOutbound Date="2019-05-09" Time="0635" />
						<Name>Shuttle transfer </Name>
						<TravelTime Min="80" Type="Minutes" />
						<Description>Ga na het ophalen van uw bagage naar de aankomsthal waar u verwelkomd zult worden door een vertegenwoordiger met een bord met het logo van FROM2 Travel erop.&lt;br&gt;&lt;br&gt;PROBLEMEN MET HET VINDEN VAN UW TRANSFER&lt;br&gt;In het onwaarschijnlijke geval dat dit gebeurt, dient u zich naar het kantoor van FROM2 TRAVEL AGENCY S.L. te begeven, aan de linkerzijde van de aankomsthal of onze noodhulplijn te bellen waar een Engelstalige vertegenwoordiger u zal helpen. Het noodnummer kan worden gevonden op uw reserveringvoucher.&lt;br&gt;&lt;br&gt;ALTERNATIEVE/BIJKOMENDE SERVICES&lt;br&gt;Indien u een reis moet maken om een andere reden dan de gereserveerde luchthaventransfer, is het mogelijk dat u hiervoor een bijkomend bedrag moet betalen in de lokale munteenheid. &lt;br&gt;</Description>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="5040">6000</Price>
						</PriceInfo>
					</Transfer>
				</Transfers>
			</Segments>
			<AdditionalProducts />
			<PricesResponse>
				<Flights>
					<Flight ID="FREINGRO05051909100505191110-EINGRO-EUR2000-[PYT]|FRGROEIN09051906350905190845-GROEIN-EUR2000-[PYT]">
						<Provider>1</Provider>
						<Type>Return</Type>
						<DateDepart>2019-05-05</DateDepart>
						<DateArrive>2019-05-09</DateArrive>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="12094">15678</Price>
							<PriceDetails>
								<PriceDescription>Eindhoven (EIN) - Gerona (Barcelona) (GRO)</PriceDescription>
								<PriceCode>001</PriceCode>
								<Price Currency="EUR" PricePer="PA">6047</Price>
								<SegmentType>Outbound</SegmentType>
								<Quantity>1</Quantity>
							</PriceDetails>
							<PriceDetails>
								<PriceDescription>Gerona (Barcelona) (GRO) - Eindhoven (EIN)</PriceDescription>
								<PriceCode>001</PriceCode>
								<Price Currency="EUR" PricePer="PA">6047</Price>
								<SegmentType>Inbound</SegmentType>
								<Quantity>1</Quantity>
							</PriceDetails>
							<PriceDetails>
								<PriceDescription>Toeslag betalen met creditcard</PriceDescription>
								<PriceCode>032</PriceCode>
								<Price Currency="EUR" PricePer="PA">0</Price>
								<Quantity>1</Quantity>
							</PriceDetails>
							<PriceDetails>
								<PriceDescription>Toeslag vluchten</PriceDescription>
								<PriceCode>032</PriceCode>
								<Price Currency="EUR" PricePer="TP" CustomPrice="true">2304</Price>
								<Quantity>1</Quantity>
							</PriceDetails>
							<PriceDetails>
								<PriceDescription>Toeslag vluchten</PriceDescription>
								<PriceCode>032</PriceCode>
								<Price Currency="EUR" PricePer="TP" CustomPrice="true">1280</Price>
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
				<Accommodations>
					<Accommodation ID="144">
						<Provider>1012</Provider>
						<DateArrive>2019-05-05</DateArrive>
						<DateDepart>2019-05-09</DateDepart>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="19209">22868</Price>
							<PriceDetails>
								<PriceDescription>DOUBLE/TWIN NO BALCONY</PriceDescription>
								<Price Currency="EUR" PricePer="KA">19209</Price>
								<Quantity>1</Quantity>
							</PriceDetails>
							<PriceDetails>
								<PriceDescription>Toeslag hotel</PriceDescription>
								<PriceCode>032</PriceCode>
								<Price Currency="EUR" PricePer="TP" CustomPrice="true">3659</Price>
								<Quantity>1</Quantity>
							</PriceDetails>
						</PriceInfo>
					</Accommodation>
				</Accommodations>
				<Transfers>
					<Transfer ID="ABCD-U1EC315FF">
						<Provider>3001</Provider>
						<DateInbound>2019-05-05</DateInbound>
						<DateOutbound>2019-05-09</DateOutbound>
						<PriceInfo>
							<Price Currency="EUR" PricePer="TP" NetPrice="5040">6000</Price>
							<PriceDetails>
								<PriceDescription>Transfer tussen GRO en Santa Susanna Resort</PriceDescription>
								<PriceCode>1</PriceCode>
								<Price Currency="EUR" PricePer="TP">5040</Price>
								<Quantity>1</Quantity>
							</PriceDetails>
							<PriceDetails>
								<PriceDescription>Toeslag vervoer</PriceDescription>
								<PriceCode>032</PriceCode>
								<Price Currency="EUR" PricePer="TP" CustomPrice="true">960</Price>
								<Quantity>1</Quantity>
							</PriceDetails>
						</PriceInfo>
					</Transfer>
				</Transfers>
			</PricesResponse>
			<BookResponse>
				<Flights>
					<Flight ID="FREINGRO05051909100505191110-EINGRO-EUR2000-[PYT]|FRGROEIN09051906350905190845-GROEIN-EUR2000-[PYT]">
						<DateDepart>2019-05-05</DateDepart>
						<DateArrive>2019-05-09</DateArrive>
						<BookData>
							<BookID>ABCD|ABCD</BookID>
							<Date>2019-04-23</Date>
							<Time>00:00:00</Time>
							<Status>
								<StatusID>1</StatusID>
								<Description>Akkoord</Description>
							</Status>
							<Accounts>
								<Account>
									<Url>https://www.ryanair.com/gb/en/check-in</Url>
									<UserName>example@example.com</UserName>
									<Password>1234</Password>
									<Reference>ABCD|ABCD</Reference>
								</Account>
							</Accounts>
						</BookData>
					</Flight>
				</Flights>
				<Accommodations>
					<Accommodation ID="144">
						<DateArrive>2019-05-05</DateArrive>
						<DateDepart>2019-05-09</DateDepart>
						<BookData>
							<BookID>8434273118</BookID>
							<Date>2019-04-23</Date>
							<Time>13:46:47</Time>
							<OptionDate>2019-04-23</OptionDate>
							<Status>
								<StatusID>1</StatusID>
								<Description>OK</Description>
							</Status>
							<Reference />
						</BookData>
					</Accommodation>
				</Accommodations>
				<Transfers>
					<Transfer ID="ABCD-U1EC315FF">
						<Provider>3001</Provider>
						<DateInbound>2019-05-05</DateInbound>
						<DateOutbound>2019-05-09</DateOutbound>
						<BookData>
							<BookID>ABCD-U1EC315FF</BookID>
							<Date>2019-04-23</Date>
							<Time>11:46</Time>
							<Status>
								<StatusID>1</StatusID>
								<Description>OK</Description>
							</Status>
						</BookData>
					</Transfer>
				</Transfers>
				<BookData>
					<BookID>37070</BookID>
					<Date>2019-04-23</Date>
					<Time>13:46</Time>
					<Status>
						<StatusID>1</StatusID>
						<Description>OK</Description>
					</Status>
				</BookData>
			</BookResponse>
			<XRecapAdditions>
				<BookingReference>R-123456</BookingReference>
				<PaymentFee>
					<Description>Betalingskosten iDEAL/iDEAL</Description>
					<Price>0</Price>
					<PaymentID>R-123456</PaymentID>
					<Reference>12345678</Reference>
					<PayedAmount>45175</PayedAmount>
					<IsDownPayment>false</IsDownPayment>
				</PaymentFee>
				<Insurance>
					<Type>Travel</Type>
					<Description>Reisverzekering Combinatie B (Europa)</Description>
					<Price>2306</Price>
					<Bas_Insurance_Id>2211</Bas_Insurance_Id>
					<AdditionalData>
						<FirstDay>2019-05-05T00:00:00</FirstDay>
						<Duration>5</Duration>
						<Coverage>E</Coverage>
						<Premium>1850</Premium>
						<PolicyFee>450</PolicyFee>
						<Percentage>0</Percentage>
						<Tax>29</Tax>
						<Insured>
							<PaxID>1</PaxID>
							<PaxID>2</PaxID>
						</Insured>
						<Tax_Total>6</Tax_Total>
					</AdditionalData>
				</Insurance>
				<PriceInfo Type="TODISCOUNT">
					<Description>Actiekorting</Description>
					<Price>-1927</Price>
				</PriceInfo>
				<PriceInfo Type="CALAMITEITEN">
					<Description>Calamiteitenfonds</Description>
					<Price>250</Price>
				</PriceInfo>
				<Contact>
					<PaxID>2</PaxID>
					<Initials>T</Initials>
					<Infix>van</Infix>
					<Name>Test</Name>
					<Gender>V</Gender>
					<Address>Teststraat 1</Address>
					<Zipcode>1234AB</Zipcode>
					<Place>Teststad</Place>
					<Country>NL</Country>
					<TelHome>+31612345678</TelHome>
					<TelMobile />
					<Email>example@example.com</Email>
				</Contact>
				<ExternalUserCode>
					<Code>test.nl</Code>
				</ExternalUserCode>
				<LSPA>
					<land id="108">Spanje</land>
					<streek id="189">Costa Brava</streek>
					<plaats id="24189">Santa Susanna</plaats>
					<acco id="401513">Santa Susanna Resort</acco>
				</LSPA>
				<Pnr_nr_leverancier>ABCD</Pnr_nr_leverancier>
			</XRecapAdditions>
		</RecapResponse>
	</DPResponse>
</DynamicPackageMessage>