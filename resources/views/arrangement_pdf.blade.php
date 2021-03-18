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
    
    .landing {
        padding: 0;
        height: 70%;
        background-size: cover;
        background-repeat: no-repeat;
        background-image: url({{ asset('images/shutterstock_209357416.jpg') }});
    }
    h1 {
        font-size: 28pt;
    }
    </style>
</head>
<body>

    <div style="page-break-after: always">
        <div class="landing"></div>
        <ul class="nav">
            <li>
                <small style="color: #00adef; font-style: italic; font-size: 9pt;">Brochure</small>
                <h1 style="margin-top: -5px;">{{ $arrangement->name }}</h1>
            </li>
            <li style="float: right">
                <img src="{{ asset('images/Loopreizen_255x70_web.png') }}" alt="logo">
            </li>
        </ul>
    </div>

    <div style="page-break-after: always">
        <div class="sections">
            <legend style="color: #00adef; font-style: italic; font-weight: bold">General Information</legend>
            <table id="info">
                <tbody>
                    <tr>
                        <td>{{ $arrangement->duration }} Nights</td>
                        <td>{{ Carbon\Carbon::parse($arrangement->departure_date)->formatLocalized('%a, %d %B %Y') }} </td>
                        <td>{{ Carbon\Carbon::parse($arrangement->homecoming_date)->formatLocalized('%a, %d %B %Y') }} </td>
                        <td>€ {{ price($arrangement->price, true) }} per bib</td>
                        <td style="font-weight: bold; color: #CC4B37; font-style: italic">{{ Carbon\Carbon::parse($arrangement->deadline)->formatLocalized('%a, %d %B %Y') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="sections">
            <legend style="color: #00adef; font-style: italic; font-weight: bold">Package Details</legend>
            <table id="info">
                <tbody>
                    <tr>
                        <td>
                            <p style="font-style: bold">Including</p>
                            {!!$arrangement->including ?? "NO INCLUDING TEXT FOUND" !!}
                        </td>
                        @if ($arrangement->excluding == null)
                        <td>
                            <p style="font-style: bold">Excluding</p>
                            {!! $arrangement->excluding ?? "NO EXCLUDING TEXT FOUND" !!}
                        </td>
                        @endif
                        <td>
                            <p style="font-style: bold">Weather</p>
                            {!! $arrangement->weather ?? "NO WEATHER TEXT FOUND" !!}
                            <br>
                            <p style="font-style: bold">Reminder</p>
                            {{ $arrangement->event_memory ?? "NO REMINDER FOUND" }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="sections">
            <legend style="color: #00adef; font-style: italic; font-weight: bold">Content Information</legend>
            <table id="info">
                <tbody>
                    <tr>
                        <td>
                            <p style="font-style: bold">Intro text</p>
                            {!! words($arrangement->intro, 40) ?? "NO INTRO TEXT FOUND" !!}
                        </td>
                        <td>
                            <p style="font-style: bold">Description</p>
                            {!! words($arrangement->description, 40) ?? "NO DESCRIPTION FOUND" !!}
                        </td>
                        <td>
                            <p style="font-style: bold">Pasta Party</p>
                            {!! words($arrangement->pasta, 40) ?? "NO PASTA PARTY TEXT FOUND" !!}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="sections">
            <legend style="color: #00adef; font-style: italic; font-weight: bold">Expo and Course Information</legend>
            <table id="info">
                <tbody>
                    <tr>
                        <td>
                            <p style="font-style: bold">Expo</p>
                            {!! words($arrangement->expo, 40) ?? "NO EXPO FOUND" !!}
                        </td>
                        <td>
                            <p style="font-style: bold">Course</p>
                            {!! words($arrangement->course, 40) ?? "NO COURSE FOUND" !!}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

        <div class="sections">
            <legend style="color: #00adef; font-style: italic; font-weight: bold">Hotels</legend>
            <table id="info">
                <tbody>
                    @foreach ($arrangement->hotels as $hotel)
                    <tr>
                        <td>{{ $hotel->name }}</td>
                        <td>{{ $hotel->package->pretty_price }}</td>
                        <td style="color: #279E92; font-weight: bold; font-style: italic">{{ $hotel->package->pretty_profit }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if (!$arrangement->airports->isEmpty())
        <div class="sections">
            <legend style="color: #00adef; font-style: italic; font-weight: bold">Airports</legend>
            <table id="info">
                <tbody>
                    @foreach ($arrangement->airports as $airport)
                        <tr>
                            <td>
                                {{ $airport->package->organizer }}
                            </td>
                            <td style="font-weight: bold">
                                {{ $airport->name }}<br>
                            </td>
                            <td>
                                € {{ price($airport->package->price, true) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

</body>
</html>