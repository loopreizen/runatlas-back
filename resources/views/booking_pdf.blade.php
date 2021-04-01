<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="{{ asset('app/pdf.css') }}" rel="stylesheet">
    <title>Document</title>
    <style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10pt;
    }

    #info {
        font-family: Arial, Helvetica, sans-serif;
        border-collapse: collapse;
        width: 100%;
      }
      
      #info td {
        padding: 6px;
      }
      
      #info tr:nth-child(even){background-color: #f2f2f2;}
      #info tr:nth-child(odd){background-color: #fafafa;}

      
      #info tr:hover {background-color: #ddd;}

      .sections {
          padding-top: 20px;
          padding-bottom: 20px; 
      }

      .nav {
          list-style-type: none;
          padding: 0;
      }

      .smaller-text {
          font-size: 9pt;
          color: gray;
          font-weight: bold;
          font-style: italic;
      }
    </style>
</head>
<body>
    <ul class="nav">
        <li>
            <small style="color: #00adef; font-style: italic">{{ $booking->code }}</small>
            <h1 style="margin-top: -5px">Booking Summary</h1>
        </li>
        <li style="float: right">
            <img src="{{ asset('images/Loopreizen_255x70_web.png') }}" alt="logo">
        </li>
    </ul>
    <div class="sections">
        <legend style="color: #00adef; font-style: italic; font-weight: bold">General Information</legend>
        <table id="info">
            <tbody>
                <tr>
                    <td>{{ $booking->duration }} Nights</td>
                    <td>{{ Carbon\Carbon::parse($booking->departure_date)->formatLocalized('%a, %d %B %Y') }} </td>
                    <td>{{ Carbon\Carbon::parse($booking->homecoming_date)->formatLocalized('%a, %d %B %Y') }} </td>
                    <td>€ {{ price($booking->price_total, true) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="sections">
        <legend style="color: #00adef; font-style: italic; font-weight: bold">Travelers</legend>
        <table id="info">
            <tbody>
                @foreach ($booking->travelers as $traveler)
                <tr>
                    <td>{{ $traveler->first_name }} {{ $traveler->last_name }}</td>
                    <td>{!! Carbon\Carbon::parse($traveler->date_of_birth)->formatLocalized('%d %b %Y') !!}</td>
                    @if ($traveler->email != null)
                        <td>{{ $traveler->email ?? "NO INFO" }}</td>
                    @else
                        <td style="font-weight: bold; color: #cc4b37">NO EMAIL</td>
                    @endif
                    @if ($traveler->phone != null)
                        <td>{!! $traveler->phone !!}</td>
                    @else
                        <td style="font-weight: bold; color: #cc4b37">NO PHONE</td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="sections">
        <legend style="color: #00adef; font-style: italic; font-weight: bold">In Case of Emergency</legend>
        <table id="info">
            <tbody>
                <tr>
                    <td>{{ $booking->ice_first_name }} {{ $booking->ice_last_name }}</td>
                    @if ($booking->ice_email != null)
                        <td>{{ $booking->ice_email }}</td>
                    @else
                        <td style="font-weight: bold; color: #cc4b37">NO EMAIL</td>
                    @endif
                    @if ($booking->ice_phone != null)
                        <td>{!! $booking->ice_phone !!}</td>
                    @else
                        <td style="font-weight: bold; color: #cc4b37">NO PHONE</td>
                    @endif
                </tr>
            </tbody>
        </table>
    </div>

    <div class="sections">
        <legend style="color: #00adef; font-style: italic; font-weight: bold">Hotel Rooms</legend>
        <table id="info">
            <tbody>
                @foreach ($booking->hotel_rooms as $room)
                <tr>
                    <td>{{ $room->hotel->name }}</td>
                    <td>{{ $room->room_type }}</td>
                    <td>
                    @foreach ($room->travelers as $traveler)
                        {{ $traveler->first_name }}
                    @endforeach
                    </td>
                    <td>€ {{ price($room->truetotal, true) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if (!$booking->transports->isEmpty())
    <div class="sections">
        <legend style="color: #00adef; font-style: italic; font-weight: bold">Transport</legend>
        <table id="info">
            <tbody>
                @foreach ($booking->transports as $transport)
                    <tr>
                        <td>
                            {{ $transport->traveler->first_name }}<br>
                            <span class="smaller-text">{{ $transport->traveler->last_name }}</span>
                        </td>
                        <td>
                            {{ $transport->organizer }}<br>
                            <span class="smaller-text">{{ $transport->base_haven }} - {{ $transport->foreign_haven }}</span>

                        </td>
                        <td>
                            {{ Carbon\Carbon::parse($transport->departure_from_date)->formatLocalized('%d %b %Y') }}<br>
                            <span class="smaller-text">{{ Carbon\Carbon::parse($transport->departure_from_date)->format('H:i') }} - {{ Carbon\Carbon::parse($transport->departure_till_date)->format('H:i') }}</span>
                        </td>
                        <td>
                            {{ Carbon\Carbon::parse($transport->homecoming_from_date)->formatLocalized('%d %b %Y') }}<br>
                            <span class="smaller-text">{{ Carbon\Carbon::parse($transport->homecoming_from_date)->format('H:i') }} - {{ Carbon\Carbon::parse($transport->homecoming_till_date)->format('H:i') }}</span>
                        </td>
                        <td>€ {{ price($transport->price, true) }}</td>
                        @if ($transport->transfer_price != NULL)
                            <td>€ {{ price($transport->transfer_price, true) }}</td>
                        @else
                            <td style="font-weight: bold; color: #cc4b37">NO TRANSFER</td>
                        @endif
                    </tr>
                    @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="sections">
        <legend style="color: #00adef; font-style: italic; font-weight: bold">Bibs</legend>
        <table id="info">
            <tbody>
                @foreach ($booking->bibs as $bib)                    
                    <tr>
                        <td>{{ $bib->traveler->first_name }} {{ $bib->traveler->last_name }}</td>
                        <td>{{ $bib->arrangement->name }}</td>
                        @if ($bib->traveler->finish_time != null)
                            <td>{{ $bib->traveler->finish_time }}</td>
                        @else
                            <td style="font-weight: bold; color: #cc4b37">NO FINISH TIME</td>
                        @endif
                        @if ($bib->traveler->shirt_size != null)
                            <td>{{ $bib->traveler->shirt_size }}</td>
                        @else
                            <td style="font-weight: bold; color: #cc4b37">NO SHIRT SIZE</td>
                        @endif
                        <td>€ {{ price($bib->price, true) }}</td>                 {{-- @endif --}}
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>