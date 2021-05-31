@extends('bhr.layouts.formview')

@section('title')
    {{ ucfirst(__('new event for :profile', ['profile' => $wp->name ?? "Nameless"])) }}
@endsection

@section('form')

@isset($event)
{!! Form::model($event, ['route' => ['bhr-events-update', $wp->uuid, $event->id], 'method' => 'PUT']) !!}
@else
{!! Form::open(['route' => ['bhr-events-store', $wp->uuid], 'method' => 'POST']) !!}
@endisset

    <div class="grid-x grid-padding-x grid-padding-y" id="core-information" style="border-bottom: 1px solid #cacaca">
        <div class="cell large-3">
            <h4 class="subheader">Base info</h4>
            <p class="lead">Basic information about the event</p>
        </div>
        <div class="cell large-9">
            <fieldset class="fieldset" style="margin-bottom: 0px;">
                <div class="grid-x grid-padding-x">
                    <div class="cell large-6">
                        {!! Form::zfInput('text', 'name', 'Name of the event', true) !!}

						<div class="grid-x grid-padding-y grid-margin-y">

						</div>
						<br>

						<h6>Status</h6>
						<div class="grid-x grid-padding-x">
							<div class="cell auto">
								<ul class="menu vertical">
									<li>{!! Form::zfCheckbox('concept', 'concept') !!}</li>
									<li>{!! Form::zfCheckbox('cancelled', 'cancelled') !!}</li>
									<li>{!! Form::zfCheckbox('offline', 'offline') !!}</li>
									<li>{!! Form::zfCheckbox('sold_out', 'sold out') !!}</li>
									<li>{!! Form::zfCheckbox('on_request', 'on request') !!}</li>
								</ul>
							</div>
							<div class="cell auto">
								<ul class="menu vertical">
									<li>{!! Form::zfCheckbox('spotlight', 'spotlight') !!}</li>
									<li>{!! Form::zfCheckbox('airtrade_api_active', 'Airtrade API active?') !!}</li>
								</ul>
							</div>
						</div>
                    </div>

                    <div class="cell large-6">
                        <div class="grid-y" style="height: 150px;">
                            <div class="cell auto">
                                {!! Form::label('destination_uuid', ucfirst(__('destination'))) !!}
                                {!! Form::select('destination_uuid', $des_selection, $d->uuid ?? "", ['placeholder' => ucfirst(__('select a destination')).'...', 'class' => 'select2']) !!}
                            </div>
							<div class="cell auto">
								{!! Form::label('bas_supplier_code', ucfirst(__('bas supplier'))) !!}
								{!! Form::select('bas_supplier_code', $bas_suppliers, $arrangement->bas_supplier_code ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
							</div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>

@endsection