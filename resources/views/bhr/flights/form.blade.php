@extends('bhr.layouts.formview')

@section('title')
    @isset($flight)
    {{ ucfirst(__('Editing flight :number', ['number' => $flight->number])) }}
    @else
    {{ ucfirst(__('Adding flight')) }}
    @endisset
@endsection

@section('form')

    @isset($flight)
    {!! Form::model($flight, ['route' => ['bhr-flight_plans-flights-update', $fp->id, $flight->id], 'method' => 'PUT']) !!}
    @else
    {!! Form::open(['route' => ['bhr-flight_plans-flights-store', $fp->id], 'method' => 'POST']) !!}
    @endisset

    <div class="container">
        <div class="grid-x grid-padding-x">
            <div class="cell large-3">
                <h4 class="subheader">Base info</h4>
                <p class="lead">Information about the flight</p>
            </div>
            <div class="cell large-9">
                <fieldset class="fieldset" style="margin-bottom: 0px;">
                    <div class="grid-x grid-padding-x">
                        <div class="cell auto">
                            <div class="grid-x grid-padding-x">
                                <div class="cell auto">{!! Form::inputWithIcon('text', 'number', 'Flight number', true, 'b-airplane', $flight->number ?? null) !!}</div>
                                <div class="cell auto">{!! Form::inputWithIcon('text', 'class', 'Flight class', true, 'b-airplane', $flight->class ?? 'economy') !!}</div>
                                <div class="cell auto">{!! Form::inputWithIcon('text', 'carrier', 'Carrier', true, 'b-airplane', $flight->carrier ?? null) !!}</div>
                            </div>

                            <div class="grid-x grid-padding-x grid-padding-y grid-margin-y">
                                <div class="cell auto">
                                    {!! Form::label('bas_supplier', ucfirst(__('bas supplier'))) !!}
                                    {!! Form::select('bas_supplier', $bas_suppliers, $flight->bas_supplier ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
                                </div>
                            </div>
                            <div class="grid-x grid-padding-x">
                                <div class="cell auto">
                                    {!! Form::label('base_port', ucfirst(__('base port'))) !!}
                                    {!! Form::select('base_port', $iata_data, $flight->base_port ?? null, ['placeholder' => ucfirst('select a port').'...', 'class' => 'select2']) !!}
                                </div>
                                <div class="cell auto">{!! Form::inputWithIcon('datetime-local', 'departure', 'Departure date', true, 'b-calendar', null) !!}</div>
                            </div>

                            <div class="grid-x grid-padding-x">
                                <div class="cell auto">
                                    {!! Form::label('foreign_port', ucfirst(__('foreign port'))) !!}
                                    {!! Form::select('foreign_port', $iata_data, $flight->foreign_port ?? null, ['placeholder' => ucfirst('select a port').'...', 'class' => 'select2']) !!}
                                </div>
                                <div class="cell auto">{!! Form::inputWithIcon('datetime-local', 'arrival', 'Arrival date', true, 'b-calendar', null) !!}</div>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <div class="fieldset-footer" style="background-color:#eee; margin-top: 0px; border: 1px solid #cacaca; border-top: 0px;">
                    <div class="clearfix">
                        <div class="float-right">
                            <button class="button" type="submit" style="margin: 1.1rem;">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {!! Form::close() !!}
@endsection

@push('scripts')
    <script type="text/javascript">
        $('.select2').select2();
    </script>
@endpush