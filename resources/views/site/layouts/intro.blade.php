@extends('site.layouts.master')

@section('header')
	<header class="hero-wrapper" id="app_head">
		
		@include('site.layouts.partials.head-nav')
		
		<div class="hero-section">
			<div class="grid-container">
				<div class="grid-y grid-padding-x">
					<section class="hero-section-text">
						<div class="auto cell">
							<h1>Where do you run next ?</h1>
						</div>
					</section>	
					<homesearch-component action="{{ __('search') }}"></homesearch-component>
				</div>
			</div>
		</div>
	</header>
@endsection

@section('main')

	@yield('body')
	
@endsection

@section('footer')
	{{-- Footer --}}
@endsection

@push('script')
<script type="text/javascript">
	$(document).ready(function(){
		fetch_search_data();

		function fetch_search_data(query = ''){
			$.ajax({
				url: '{{ route('site-live-search-result') }}',
				method: 'GET',
				data: {q:query},
				dataType: 'json',
				success: function(data)
				{
					console.log(data);
				}
			});
		}

		$(document).on('input', '#search', function(){
			var query = $(this).val();
			fetch_search_data(query);
		});
	});
</script>
@endpush