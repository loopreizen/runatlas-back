@extends('bhr.layouts.tableview')

@section('breadcrumbs')
	{{ Breadcrumbs::render('bhr-files-home', $lib)}}
@endsection

@section('title')
	Library for {{ $lib->of->name }} 
	<i class="icon gib-bin" style="height: 1.25rem; width: 1.25rem;"></i> 
	<i class="icon gib-envelope" style="color: #999; height: 1.5rem; width: 1.5rem;"></i>
@endsection

@section('table')

	@bhrtable
		@slot('thead')
		<th>Name</th>
		<th>Category</th>
		<th>Path</th>
		<th>Uploaded on</th>
		<th width="300px">
			<div class="button-group small float-right" style="margin-bottom: 0px;">
				<a href="#" class="button hollow primary">@icon('b-picture') {{ __('manage images') }}</a>
				<a href="{{ route('bhr-files-create', [$lib->uuid]) }}" class="button hollow success">@icon('b-plus') {{ __('upload file') }}</a>
			</div>
		</th>
		@endslot

		@if (isset($files) && $files->count() >= 0)
			@foreach ($files as $file)
				<tr>
					<td>
						<h6 class="dashboard-table-text">{{ $file->name }}</h6>
						<span class="dashboard-table-timestamp">{{ __('added on') }}: {{ $file->created_at->formatLocalized('%d-%m-%Y') }}</span>
					</td>
					<td>
						<h6 class="dashboard-table-text">{{ $file->category }}</h6>
						<span class="dashboard-table-timestamp">{{ __('file type') }}: {{ $file->mime_type }}</span>
					</td>
					<td>
						<h6 class="dashboard-table-text">{{ $file->path }}</h6>
						<span class="dashboard-table-timestamp">{{ __('file size') }}: {{ number_format(($file->size/1024), 2) }} KB</span>
					</td>
					<td>{{ $file->created_at->format('d-m-y') }}</td>
					<td width="250px">
						<div class="button-group tiny no-gap">
							<a href="{{ route('bhr-files-show', [$lib->uuid, $file->uuid]) }}" class="button clear">{{ ucfirst(__('view')) }}</a>
							<a href="{{ route('bhr-files-edit', [$lib->uuid, $file->uuid]) }}" class="button clear warning">{{ ucfirst(__('edit')) }}</a>
							<a class="button clear alert" data-open="deleteFile_{{ $file->uuid }}">delete</a>
							<div class="tiny reveal" id="deleteFile_{{ $file->uuid }}" data-reveal>
								<h5>Are you sure you want to delete: {{ $file->name }}?</h5>
								<p>Once the file is deleted, it is gone forever!</p><br><br>
								<form action="{{ route('bhr-files-destroy', [$lib->uuid, $file->uuid]) }}" method="POST">
									@csrf
									@method('DELETE')
									<input type="hidden" name="path" value="{{ $file->path }}">
									<a class="button" data-close>No, I didn't mean it!</a>
									<button type="submit" class="button alert">Yes, I am sure!</button>
								</form>
							</div>
						</div>
					</td>
				</tr>
			@endforeach
		@else
			<tr>
				<td colspan="6">
					<center style="color: lightgray;">
					{{ ucfirst(__('it seems like there are no records yet')) }}. {{ ucfirst(__('be te first one to create one')) }}!<br>
					<a href="{{ route('bhr-files-create', [$lib->uuid]) }}" class="text success">@icon('b-plus') {{ __('create') }}</a>
					</center>
				</td>
			</tr>
		@endif
	@endbhrtable
@endsection

@push('scripts')
	
@endpush