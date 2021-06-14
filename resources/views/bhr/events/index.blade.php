@extends('bhr.layouts.tableview')

@section('title')
{{ ucfirst(__('events')) }}
@endsection

@section('table')
    @bhrtable
        @slot('thead')
            <th>Name</th>
            <th>Event date</th>
            <th>Trips</th>
            <th></th>
            <th><a href="{{ route('bhr-events-create', [$wp->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
        @endslot

        @if($events->count() <= 0)
            <tr>
                <td colspan="5" class="text-center"><a href="{{ route('bhr-events-create', [$wp->uuid]) }}" class="text primary">NO EVENTS FOUND.. CLICK TO CREATE THE FIRST EVENT</a></td>
            </tr>
        @else
            @foreach ($events as $event)
                <tr>
                    <td style="cursor: pointer;" onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'">{{ $event->name }}</td>
                    <td style="cursor: pointer;" onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'">@icon('b-calendar') {{ $event->due_date->format('d-m-Y') }} <br> <small>@icon('b-clock') {{ $event->start_time }}</small></td>
                    <td style="cursor: pointer;" onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'">{{ count($event->trips) }}</td>
                    <td style="cursor: pointer;" onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'"></td>
                    <td style="width: 250px;">
                        <form action="{{ route('bhr-events-remove', [$wp->uuid]) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <a class="small button clear" href="{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}">view</a>
                            <a class="small button clear warning" href="{{ route('bhr-events-edit', [$wp->uuid, $event->id]) }}">edit</a>

                            <input type="hidden" value="{{ $event->id }}" name="event_id">
                            <button type="submit" class="small button clear alert">destroy</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        @endif
    @endbhrtable
@endsection