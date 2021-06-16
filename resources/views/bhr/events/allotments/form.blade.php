@extends('bhr.layouts.formview')

@section('title')
    @isset($event_allotment)
        {{ ucfirst(__('updating event allotment for :name', ['name' => $event->name])) }}
    @else
        {{ ucfirst(__('creating event allotment for :name', ['name' => $event->name])) }}
    @endif
@endsection

@section('form')
@isset($event_allotment)

{!! Form::model($event_allotment, ['route' => ['bhr-events-event_allotments-update', $wp->uuid, $event->id, $event_allotment->id], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-events-event_allotments-store', $wp->uuid, $event->id], 'method' => 'POST']) !!}
@endisset
    <div class="grid-x grid-padding-x grid-padding-y" id="core-information" style="border-bottom: 1px solid #cacaca">
        <div class="cell large-3">
            <h4 class="subheader">Allotment information</h4>
            <p class="lead">What do we have to sell to the runners?</p>
        </div>
        <div class="cell auto">
            <fieldset class="fieldset" style="margin-bottom: 0px;">
                <div class="grid-x grid-padding-x">
                    <div class="cell auto">
                        <div style="margin: 0xp 0px 20px 0px;">
                            {!! Form::label('distance_uuid', ucfirst(__('distance'))) !!}
                            {!! Form::select('distance_uuid', $dis_selection, $event_allotment->distance->uuid ?? "", ['placeholder' => ucfirst(__('select a distance')).'...', 'class' => 'select2']) !!}
                        </div>
                        <div style="margin: 20px 0px;">
                            {!! Form::label('bas_supplier', ucfirst(__('bas supplier'))) !!}
                            {!! Form::select('bas_supplier', $bas_suppliers, $event_allotment->bas_supplier ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
                        </div>
                        {!! Form::inputWithIcon('date', 'event_date', 'Date of the event', true, 'b-calendar', null) !!}
                        {!! Form::inputWithIcon('text', 'edition', 'Event Edition', true, 'b-calendar', null) !!}
                    </div>
                    <div class="cell auto">
                        {!! Form::inputWithIcon('text', 'total', 'Total units', true, 'b-ticket', $event_allotment->total ?? null) !!}
                        {!! Form::inputWithIcon('text', 'price', 'Price per unit', true, 'b-euro', $event_allotment->price ?? null) !!}
                        {!! Form::inputWithIcon('text', 'profit', 'Profit per unit', true, 'b-euro', $event_allotment->profit ?? null) !!}
                    </div>
                </div>
                <div class="grid-x grid-padding-x">
                    <div class="cell auto">
                        {!! Form::zfCheckbox('sold_out', 'sold out') !!}
                        {!! Form::zfCheckbox('limited', 'limited') !!}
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
{!! Form::close() !!}

@endsection

@push('scripts')
    <script type="text/javascript">
        $('.select2').select2();
    </script>
@endpush