@extends('bhr.layouts.tableview')

@section('title')
{{ ucfirst(__('events')) }}
@endsection

@section('table')
    @bhrtable
        @slot('thead')
            <th>Name</th>
            <th>Arrangements</th>
            <th>Hotels</th>
            <th>Flights</th>
            <th><a href="{{ route('bhr-events-create', [$wp->uuid]) }}" class="text success">@icon('b-plus') {{ strtoupper(__('new')) }}</a></th>
        @endslot

        @if($events->count() <= 0)
            <tr>
                <td colspan="5" class="text-center"><a href="{{ route('bhr-events-create', [$wp->uuid]) }}" class="text primary">NO EVENTS FOUND.. CLICK TO CREATE THE FIRST EVENT</a></td>
            </tr>
        @else
            @foreach ($events as $event)
                <tr>
                    <td onclick="window.location.href='{{ route('bhr-events-show', [$wp->uuid, $event->id]) }}'">{{ $event->name }}</td>
                    <td>1</td>
                    <td>2</td>
                    <td>3</td>
                    <td>
                        <a class="button clear warning" href="{{ route('bhr-events-edit', [$wp->uuid, $event->id]) }}">edit</a>
                        <a class="button clear alert" href="{{ route('bhr-events-destroy', [$wp->uuid, $event->id]) }}">destroy</a>
                    </td>
                </tr>
            @endforeach
        @endif
    @endbhrtable
@endsection