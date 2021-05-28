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
							<div class="cell auto">
								{!! Form::label('bas_supplier_code', ucfirst(__('bas supplier'))) !!}
								{!! Form::select('bas_supplier_code', $bas_suppliers, $arrangement->bas_supplier_code ?? null, ['placeholder' => ucfirst('select a supplier').'...', 'class' => 'select2']) !!}
							</div>
						</div>
						<br>
                        
                    </div>

                    <div class="cell large-6">
                        FIeld
                    </div>
                </div>
            </fieldset>
        </div>
    </div>

@endsection