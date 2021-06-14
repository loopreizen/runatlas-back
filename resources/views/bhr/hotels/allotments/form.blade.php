@extends('bhr.layouts.formview')

@section('title')
    @isset($hotel_room_allotment)
        {{ ucfirst(__('updating hotel allotment for :name', ['name' => $hotel->name])) }}
    @else
        {{ ucfirst(__('creating hotel allotment for :name', ['name' => $hotel->name])) }}
    @endif
@endsection

@section('form')
@if($hotel_room_allotment->exists())
{!! Form::model($hotel_room_allotment, ['route' => ['bhr-hotels-hotel_room_allotments-update', $hotel->destination->uuid, $hotel->uuid, $hotel_room_allotment->id], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-hotels-hotel_room_allotments-store', $wp->uuid, $hotel->uuid], 'method' => 'POST']) !!}
@endif
    <div class="grid-x grid-padding-x grid-padding-y" id="core-information" style="border-bottom: 1px solid #cacaca">
        <div class="cell large-3">
            <h4 class="subheader">Allotment information</h4>
            <p class="lead">What do we have to sell to the runners?</p>
        </div>
        <div class="cell auto">
            <fieldset class="fieldset" style="margin-bottom: 0px;">
                <div class="grid-x grid-padding-x">
                    <div class="cell auto">
                        <div style="margin-bottom: 25px;">
                            {!! Form::label('bas_supplier', ucfirst(__('bas supplier'))) !!}
                            {!! Form::select('bas_supplier', $bas_suppliers, $hotel_room_allotment->bas_supplier ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
                        </div>
                        {!! Form::inputWithIcon('date', 'from', 'Valid from', true, 'b-calendar', $hotel_room_allotment->from->format('Y-m-d') ?? null) !!}
                        {!! Form::inputWithIcon('date', 'till', 'Valid till', true, 'b-calendar', $hotel_room_allotment->till->format('Y-m-d') ?? null) !!}
                        
                        {!! Form::label('type', ucfirst(__('Room type'))) !!}
                        {!! Form::select('type', ['1PK', '2PK', '3PK', '4PK'], $hotel_room_allotment->type ?? null, ['placeholder' => ucfirst('select a room type').'...', 'class' => 'select2']) !!}
                    </div>
                    <div class="cell auto">
                        {!! Form::inputWithIcon('text', 'total', 'Total rooms', true, 'b-bed', $hotel_room_allotment->total ?? null) !!}
                        {!! Form::inputWithIcon('text', 'price', 'Price per room', true, 'b-euro', $hotel_room_allotment->price ?? null) !!}
                        {!! Form::inputWithIcon('text', 'single_room_fee', 'Single room fee', true, 'b-euro', $hotel_room_allotment->single_room_fee ?? null) !!}
                        {!! Form::inputWithIcon('text', 'profit', 'Profit per unit', true, 'b-euro', $hotel_room_allotment->profit ?? null) !!}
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