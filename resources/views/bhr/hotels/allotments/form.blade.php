@extends('bhr.layouts.formview')

@section('title')
    @isset($allotment_hotel_room)
        {{ ucfirst(__('updating hotel allotment for :name', ['name' => $hotel->name])) }}
    @else
        {{ ucfirst(__('creating hotel allotment for :name', ['name' => $hotel->name])) }}
    @endif
@endsection

@section('form')
@isset($allotment_hotel_room)
{!! Form::model($allotment_hotel_room, ['route' => ['bhr-hotels-allotment_hotel_rooms-update', $hotel->destination->uuid, $hotel->uuid, $allotment_hotel_room->id], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-hotels-allotment_hotel_rooms-store', $wp->uuid, $hotel->uuid], 'method' => 'POST']) !!}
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
                        <div style="margin-bottom: 25px;">
                            {!! Form::label('bas_supplier', ucfirst(__('bas supplier'))) !!}
                            {!! Form::select('bas_supplier', $bas_suppliers, $allotment_hotel_room->bas_supplier ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
                        </div>
                        {!! Form::inputWithIcon('date', 'from', 'Valid from', true, 'b-calendar', null) !!}
                        {!! Form::inputWithIcon('date', 'till', 'Valid till', true, 'b-calendar', null) !!}
                        
                        {!! Form::label('type', ucfirst(__('Room type'))) !!}
                        {!! Form::select('type', ['1PK', '2PK', '3PK', '4PK'], $allotment_hotel_room->type ?? null, ['placeholder' => ucfirst('select a room type').'...', 'class' => 'select2']) !!}
                    </div>
                    <div class="cell auto">
                        {!! Form::inputWithIcon('text', 'total', 'Total rooms', true, 'b-bed', $allotment_hotel_room->total ?? null) !!}
                        {!! Form::inputWithIcon('text', 'price', 'Price per room', true, 'b-euro', $allotment_hotel_room->price ?? null) !!}
                        {!! Form::inputWithIcon('text', 'single_room_fee', 'Single room fee', true, 'b-euro', $allotment_hotel_room->single_room_fee ?? null) !!}
                        {!! Form::inputWithIcon('text', 'profit', 'Profit per unit', true, 'b-euro', $allotment_hotel_room->profit ?? null) !!}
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