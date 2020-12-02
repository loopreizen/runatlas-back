@extends('bhr.layouts.tableview')

@section('title')
    <h1>Media > {{ $model }} > {{ $preset }}</h1>
@endsection

@section('breadcrumbs')
    {{ Breadcrumbs::render('bhr-media-list', $model, $preset) }}
@endsection

@section('table')
    
    @bhrtable
        @slot('thead')
        <th>Name</th>
        <th>Alternatieve text</th>
        <th><a href="{{ route('bhr-media-create', ['model' => $model, 'preset' => $preset]) }}" class="button clear success">@icon('b-plus') Add</a></th>
        @endslot

        @foreach ($media as $item)
        <tr>
            <td onclick="window.location.href='{{ route('bhr-media-show', [$item->id]) }}'" style="cursor: pointer;">{{ $item->name }}</td>
            <td>{{ $item->alt_text }}</td>
            <td>
                <ul class="menu">
                    <li><a href="{{ route('bhr-media-edit', [$item->id]) }}" class="button clear warning">Edit</a></li>
                    <li>
                        <form method="POST" action="{{ route('bhr-media-destroy') }}">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="media" value="{{ $item->id }}">
                            <button type="submit" class="button clear alert">Delete</button>
                        </form>
                    </li>
                </ul>    
            </td>
        </tr>
        @endforeach
    @endbhrtable
@endsection 