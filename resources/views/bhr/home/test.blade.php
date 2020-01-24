@extends('bhr.layouts.master')

@section('main')
	{{ __('hello world') }}<br>

<form method="POST" action="{{ route('bhr-test-edit') }}">
	@csrf
	@method('PUT')

	<textarea name="data" id="data" style="height: 200px;">{{ old('data') ?? $json }}</textarea>
	<button type="submit" class="button"><i class="fa fa-paper-plane"></i> {{ __('save') }}</button>
</form>
@endsection
