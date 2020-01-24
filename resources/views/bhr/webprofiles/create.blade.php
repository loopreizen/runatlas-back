@extends('bhr.layouts.formview')

@section('breadcrumbs')
{{ Breadcrumbs::render('bhr-webprofiles-create') }}
@endsection

@section('title')
{{ ucfirst(__('creating a web profile')) }}
@endsection

@section('form')
		<div class="grid-x grid-padding-x">
			<div class="large-9 xlarge-6 cell">
				<fieldset class="fieldset">				
					<form method="POST" action="{{ route('bhr-webprofiles-store') }}">
						@csrf
						@input([ 'required' => 'true', 'label' => 'Name', 'name' => 'name', 'type' => 'text'])

						<div class="grid-x grid-padding-x">
							<div class="large-6 cell">
								@input([ 'required' => 'true', 'icon' => 'globe', 'label' => 'Locale', 'name' => 'locale', 'type' => 'text'])
							</div>
							<div class="large-6 cell">
								@input([ 'required' => 'true', 'icon' => 'globe', 'label' => 'Locale short', 'name' => 'locale_short', 'type' => 'text'])
							</div>
						</div>

						@select([ 'required' => 'true', 'label' => 'Profile type', 'name' => 'type',
							'opts' => [
								'full_domain' => __('full domain'),
								'sub_domain' => __('sub domain'),
							],
							'value' => 'full_domain'
						])

						@textarea([ 'label' => __('top five'), 'name' => 'top_five', 'attr' => ['style' => 'height: 150px']])
						@textarea([ 'label' => __('categories'), 'name' => 'categories', 'attr' => ['style' => 'height: 150px']])

						@submit([ 'class' => '', 'value' => __('save'), 'icon' => 'save' ])
					</form>
				</fieldset>
			</div>
		</div>
@endsection
