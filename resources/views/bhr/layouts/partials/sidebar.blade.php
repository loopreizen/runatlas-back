<ul class="vertical menu accordion-menu" data-accordion-menu>
  <li class="menu-text">Tools</li>
  <li>
    <a href="{{ route('bhr-media-home') }}">
      @icon('b-folder') <span class="app-dashboard-sidebar-text">Media</span></a>
  </li>
  <li><a href="{{ route('bhr-webprofiles-home') }}">
    @icon('b-book-library') <span class="app-dashboard-sidebar-text">Web Profiles</span>
  </a></li>
  <li><a href="{{ route('bhr-flight_plans-home') }}">Flight Plans</a></li>
  @env('local')
  <li class="section-end"><a href="{{ route('bhr-booking-home') }}">@icon('b-user-group') <span class="app-dashboard-sidebar-text">Bookings</span></a></li>    
  @endenv

{{--   <li class="section-end"><a href="#copy-center">
    @icon('b-copy-duplicate') <span class="app-dashboard-sidebar-text">Copy Center</span>
  </a></li> --}}
  <li class="menu-text">Projects</li>
  @foreach ($webprofiles as $wp)
    @switch($wp->type)
        @case('full_domain')
          <li>
            <a href="#"><strong>{{ strtoupper(substr($wp->locale, -2)) }}</strong> <span class="app-dashboard-sidebar-text">{{ $wp->name }}</span></a>
            <ul class="menu vertical nested">
              <li class="menu-text">{{ $wp->name }} Aanbod</li>
              <li><a href="{{ route('bhr-destinations-home', $wp->uuid) }}">@icon('b-picture') <span class="app-dashboard-sidebar-text">Destinations</span></a></li>
              <li><a href="{{ route('bhr-airports-home', $wp->uuid) }}">@icon('b-map-aerial') <span class="app-dashboard-sidebar-text">Airports</span></a></li>
              <li><a href="{{ route('bhr-distances-home', $wp->uuid) }}">@icon('b-ruler') <span class="app-dashboard-sidebar-text">Distances</span></a></li>
              <li><a href="{{ route('bhr-arrangements-home', $wp->uuid) }}">@icon('b-passport') <span class="app-dashboard-sidebar-text">Arrangements</span></a></li>
              <li><a href="{{ route('bhr-events-home', $wp->uuid) }}">@icon('b-mountains') <span class="app-dashboard-sidebar-text">Events</span></a></li>
              <li class="menu-text">{{ $wp->name }} Inhoud</li>
              {{-- <li><a href="{{ route('bhr-contacts-home', $wp->uuid) }}">@icon('b-comments') <span class="app-dashboard-sidebar-text">Contacts</span></a></li> --}}
              <li><a href="{{ route('bhr-ambassadors-home', $wp->uuid) }}">@icon('b-user-family') <span class="app-dashboard-sidebar-text">Ambassadors</span></a></li>
              <li><a href="{{ route('bhr-copy-home', $wp->uuid) }}">@icon('b-copy') Copy center</a></li>
              <li class="section-end"><a href="{{ route('bhr-pages-home', $wp->uuid) }}">@icon('b-text') <span class="app-dashboard-sidebar-text">Pages</span></a></li>
              {{-- <li class="section-end"><a href="{{ route('bhr-pages-home', $wp->uuid) }}"><span class="app-dashboard-sidebar-text">Boekingen</span></li> --}}
              {{-- <li><a href="#">@icon('b-envelope') <span class="app-dashboard-sidebar-text">Correspondence</span></a></li>
              <li><a href="#">
                  @icon('h-user-group') <span class="app-dashboard-sidebar-text">{{ ucfirst(__('customers')) }}</span>
                </a>
                <ul class="menu vertical nested">
                  <li><a href="#">@icon('h-circle-empty') <span class="app-dashboard-sidebar-text">Bookings</span></a></li>
                  <li><a href="#">@icon('h-circle-empty') <span class="app-dashboard-sidebar-text">Proposals</span></a></li>
                  <li><a href="#">@icon('h-circle-empty') <span class="app-dashboard-sidebar-text">Pre-signup</span></a></li>
                  <li><a href="#">@icon('h-circle-empty') <span class="app-dashboard-sidebar-text">Contact</span></a></li>
                </ul>
              </li> --}}
            </ul>
          </li>
            @break
    
        @case('sub_domain')
{{--           <li>
            <a href="#"><strong>-</strong> <span class="app-dashboard-sidebar-text">{{ $wp->name }}</span></a>
            <ul class="menu vertical nested">
              <li><a href="#">@icon('b-building') <span class="app-dashboard-sidebar-text">Hotels</span></a></li>
              <li><a href="#">@icon('b-binoculars') <span class="app-dashboard-sidebar-text">Excursions</span></a></li>
              <li><a href="#">@icon('b-map-aerial') <span class="app-dashboard-sidebar-text">Airports</span></a></li>
              <li><a href="#">@icon('b-file') <span class="app-dashboard-sidebar-text">Arrangements</span></a></li>
              <li><a href="#"><i class="fa fa-envelope-o"></i> <span class="app-dashboard-sidebar-text">Correspondence</span></a></li>
              <li><a href="#">
                  <i class="fa fa-id-card-o"></i> <span class="app-dashboard-sidebar-text">{{ ucfirst(__('customers')) }}</span>
                </a>
                <ul class="menu vertical nested">
                  <li><a href="#">@icon('h-circle-empty') <span class="app-dashboard-sidebar-text">Bookings</span></a></li>
                  <li><a href="#">@icon('h-circle-empty') <span class="app-dashboard-sidebar-text">Proposals</span></a></li>
                  <li><a href="#">@icon('h-circle-empty') <span class="app-dashboard-sidebar-text">Pre-signup</span></a></li>
                  <li><a href="#">@icon('h-circle-empty') <span class="app-dashboard-sidebar-text">Contact</span></a></li>
                </ul>
              </li>
            </ul>
          </li> --}}
        @default

    @endswitch
  @endforeach
</ul>