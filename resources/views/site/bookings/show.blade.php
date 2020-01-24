@extends('site.layouts.app')

@section('body')
	<div class="grid-container">
		<div class="grid-x grid-padding-x">
			<div class="auto cell">
				<h4>Thanks for booking with us!</h4>
				<p>We will not disappoint you</p>
				<span>your booking code is</span><br><div class="stat">{{ $booking->code }}</div>
				<p>an e-mail has been send to the provided e-mailaddress for the party leader. Please make sure you also checked your spambox in case you did not receive the e-mail</p>
			</div>
		</div>
	</div>
@endsection
