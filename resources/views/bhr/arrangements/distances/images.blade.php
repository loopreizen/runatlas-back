@extends('bhr.layouts.formview')

@section('breadcrumbs')
	@isset ($package)
		{{ Breadcrumbs::render('bhr-arrangements-distances-edit', $arrangement) }}
	@else
		{{ Breadcrumbs::render('bhr-arrangements-distances-add', $arrangement) }}
	@endisset
	
@endsection

@section('title')
	@isset ($package)
	{{ ucfirst(__('images :name on :ddate', ['name' => $package->name, 'ddate' => $arrangement->departure_date])) }}
	@endisset
@endsection

@section('form')
	{!! Form::model($package, ['route' => ['bhr-arrangements-distances-update-images', $arrangement->webprofile_uuid, $arrangement->uuid, $distance->uuid], 'method' => 'PUT']) !!}

	<fieldset class="fieldset">
		<legend>Images</legend>
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<label>@icon('b-picture') {{ ucfirst(__('front')) }}
				{!! Form::select('images[front]', $selection, $package->images->small_image ?? null) !!}
				</label>
			</div>
			<div class="auto cell">
				<label>@icon('b-picture') {{ ucfirst(__('card')) }}
				{!! Form::select('images[card]', $selection, $package->images->card_image ?? null) !!}
				</label>
			</div>
			<div class="auto cell">
				<label>@icon('b-picture') {{ ucfirst(__('course map')) }}
				{!! Form::select('images[coursemap]', $selection, $package->images->card_image ?? null) !!}
				</label>
			</div>
			<div class="auto cell">
				<label>@icon('b-picture') {{ ucfirst(__('elevation map')) }}
				{!! Form::select('images[elevationmap]', $selection, $package->images->card_image ?? null) !!}
				</label>
			</div>
		</div>

		<button class="button" type="submit">Save</button>
	</fieldset>
	{!! Form::close() !!}
@endsection