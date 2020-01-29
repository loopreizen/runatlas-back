@extends('bhr.layouts.master')

@push('style')
<style type="text/css"></style>
@endpush

@push('scripts')
	{{-- expr --}}
@endpush

@section('main')
	<div class="grid-x">
		<div class="large-9 xlarge-6 cell">
			<h1>Welkom bij RunAtlas</h1>
			<h2 class="subheader">De nieuwe backoffice van Loopreizen</h2>
		</div>
		<div class="large-3 xlarge-6 cell">
{{-- 
			<fieldset class="fieldset">
				<legend>Onderdelen die nog geinstalleerd moeten worden</legend>
				<ul>
					<li>Vooraad systeem zou mooi zijn</li>
					<li>Globale zoek functie</li>
				</ul>
			</fieldset>
--}}
		</div>
	</div>

	<div class="grid-x grid-padding-x small-up-1 xlarge-up-3">
		<div class="cell">
			<div class="grid-x">
				<div class="medium-3 cell text-center">
					<h3>NL</h3>
				</div>
				<div class="medium-9 cell">
					<div class="float-left">
						<ul class="stats-list">
							<li>
								75 <span class="stats-list-label">Pakketten</span>
							</li>
							<li class="stats-list-positive">
								350 <span class="stats-list-label">Boekingen</span>
							</li>
							<li class="stats-list-negative">
								50 <span class="stats-list-label">Uitverkocht</span>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<ul class="accordion" data-accordion data-allow-all-closed="true">
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(123) Gesloten reizen</a>
			    <div class="accordion-content" data-tab-content>

					<table class="dashboard-table">
					  <thead>
					    <tr>
					      <th><a href="#">Column 1 @icon('h-chevron-thin-down')</a></th>
					      <th><a href="#">Wanneer gesloten @icon('h-chevron-thin-down')</a></th>
					      <th class="hide-for-xlarge">Hidden for xlarge</th>
					      <th></th>
					    </tr>
					  </thead>
					  <tbody>

					    <tr>
					      <td>
						      <h6 class="dashboard-table-text">A Person</h6>
						      <span class="dashboard-table-timestamp">03/04/2017</span>
					      </td>
					      <td>Single Line</td>
					      <td class="hide-for-xlarge">Hidden for xlarge</td>
					      <td><a href="#bekijk" class="button clear">Bekijk</a></td>
					    </tr>

					  </tbody>
					</table>

			    </div>
			  </li>
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(12) Voorinschrijf reizen</a>
			    <div class="accordion-content" data-tab-content>
			      <p>Panel 1. Lorem ipsum dolor</p>
			      <a href="#">Nowhere to Go</a>
			    </div>
			  </li>
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(13) In Concept</a>
			    <div class="accordion-content" data-tab-content>
			      <p>Panel 1. Lorem ipsum dolor</p>
			      <a href="#">Nowhere to Go</a>
			    </div>
			  </li>
			</ul>
		</div>
		<div class="cell">
			<div class="grid-x">
				<div class="medium-3 cell text-center">
					<h3>DE</h3>
				</div>
				<div class="medium-9 cell">
					<div class="float-left">
						<ul class="stats-list">
							<li>
								75 <span class="stats-list-label">Pakketten</span>
							</li>
							<li class="stats-list-positive">
								350 <span class="stats-list-label">Boekingen</span>
							</li>
							<li class="stats-list-negative">
								50 <span class="stats-list-label">Uitverkocht</span>
							</li>
						</ul>
					</div>
				</div>
			</div>

			<ul class="accordion" data-accordion data-allow-all-closed="true">
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(123) Gesloten reizen</a>
			    <div class="accordion-content" data-tab-content>

					<table class="dashboard-table">
					  <thead>
					    <tr>
					      <th><a href="#">Column 1 @icon('h-chevron-thin-down')</a></th>
					      <th><a href="#">Wanneer gesloten @icon('h-chevron-thin-down')</a></th>
					      <th class="hide-for-xlarge">Hidden for xlarge</th>
					      <th></th>
					    </tr>
					  </thead>
					  <tbody>

					    <tr>
					      <td>
						      <h6 class="dashboard-table-text">A Person</h6>
						      <span class="dashboard-table-timestamp">03/04/2017</span>
					      </td>
					      <td>Single Line</td>
					      <td class="hide-for-xlarge">Hidden for xlarge</td>
					      <td><a href="#bekijk" class="button clear">Bekijk</a></td>
					    </tr>

					  </tbody>
					</table>

			    </div>
			  </li>
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(12) Voorinschrijf reizen</a>
			    <div class="accordion-content" data-tab-content>
			      <p>Panel 1. Lorem ipsum dolor</p>
			      <a href="#">Nowhere to Go</a>
			    </div>
			  </li>
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(13) In Concept</a>
			    <div class="accordion-content" data-tab-content>
			      <p>Panel 1. Lorem ipsum dolor</p>
			      <a href="#">Nowhere to Go</a>
			    </div>
			  </li>
			</ul>
		</div>
		<div class="cell">
			<div class="grid-x">
				<div class="medium-3 cell text-center">
					<h3>BE</h3>
				</div>
				<div class="medium-9 cell">
					<div class="float-left">
						<ul class="stats-list">
							<li>
								75 <span class="stats-list-label">Pakketten</span>
							</li>
							<li class="stats-list-positive">
								350 <span class="stats-list-label">Boekingen</span>
							</li>
							<li class="stats-list-negative">
								50 <span class="stats-list-label">Uitverkocht</span>
							</li>
						</ul>
					</div>
				</div>
			</div>

			<ul class="accordion" data-accordion data-allow-all-closed="true">
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(123) Gesloten reizen</a>
			    <div class="accordion-content" data-tab-content>

					<table class="dashboard-table">
					  <thead>
					    <tr>
					      <th><a href="#">Column 1 @icon('h-chevron-thin-down')</a></th>
					      <th><a href="#">Wanneer gesloten @icon('h-chevron-thin-down')</a></th>
					      <th class="hide-for-xlarge">Hidden for xlarge</th>
					      <th></th>
					    </tr>
					  </thead>
					  <tbody>

					    <tr>
					      <td>
						      <h6 class="dashboard-table-text">A Person</h6>
						      <span class="dashboard-table-timestamp">03/04/2017</span>
					      </td>
					      <td>Single Line</td>
					      <td class="hide-for-xlarge">Hidden for xlarge</td>
					      <td><a href="#bekijk" class="button clear">Bekijk</a></td>
					    </tr>

					  </tbody>
					</table>

			    </div>
			  </li>
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(12) Voorinschrijf reizen</a>
			    <div class="accordion-content" data-tab-content>
			      <p>Panel 1. Lorem ipsum dolor</p>
			      <a href="#">Nowhere to Go</a>
			    </div>
			  </li>
			  <li class="accordion-item" data-accordion-item>
			    <a href="#" class="accordion-title">(13) In Concept</a>
			    <div class="accordion-content" data-tab-content>
			      <p>Panel 1. Lorem ipsum dolor</p>
			      <a href="#">Nowhere to Go</a>
			    </div>
			  </li>
			</ul>
		</div>
	</div>

@endsection