@extends('bhr.layouts.showview')

@section('title')
    {{ ucfirst(__('copy')) }} {{ $wp->name }} > {{ $arrangement->destination->name }} {{ $arrangement->distance->name ?? "not set yet"}} {{ \Carbon\Carbon::parse($arrangement->event_date)->format('Y') }}
@endsection

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-arrangements-copy', $arrangement) }}	
@endsection

@section('content')
    
@endsection