@extends('bhr.layouts.tableview')

@section('title')
	{{ ucfirst(__('Images for :entity', ['entity' => $lib->of->name])) }}
@endsection

@section('table')
	@bhrtable
		@slot('thead')
			<th>Name</th>
			<th>Optimized_for</th>
		@endslot

		@foreach ($images as $image)
			<tr>
				<td>{{ $image->name }}</td>
				<td>{{ $image->optimized_for }}</td>
			</tr>
		@endforeach
	@endbhrtable

	<ul id="items">
		<li data-id="000-111-000">Item 1</li>
		<li data-id="000-222-000">Item 2</li>
		<li data-id="000-333-000">Item 3</li>
		<li data-id="000-444-000">Item 4</li>
		<li data-id="000-555-000">Item 5</li>
		<li data-id="000-666-000">Item 6</li>
	</ul>
@endsection


@push('scripts')
	<script type="text/javascript">
		var el = document.getElementById('items');
		var sortable = new Sortable.create(el,{
			store: {
				/**
				 * Get the order of elements. Called once during initialization.
				 * @param   {Sortable}  sortable
				 * @returns {Array}
				 */
				get: function (sortable) {
					var order = localStorage.getItem(sortable.options.group.name);
					return order ? order.split('|') : [];
				},

				/**
				 * Save the order of elements. Called onEnd (when the item is dropped).
				 * @param {Sortable}  sortable
				 */
				set: function (sortable) {
					var order = sortable.toArray();
					localStorage.setItem(sortable.options.group.name, order.join('|'));
					alert(order);
				}
			},
            onEnd: function (/**Event*/evt) {
                console.log(evt.item.dataset.id, 'datasetID');  // element's new index within parent
                var order = sortable.toArray();
                $('.visuaplayoutCol02').attr('value', $('.visuaplayoutCol01').attr('value') + ',' + evt.item.dataset.id);
            },
            onAdd: function (/**Event*/evt) {
                var itemEl = evt.item;  // dragged HTMLElement
                console.log(evt.from, 'From');  // previous list
                console.log(evt.to, 'To');  // next list
                //$('.visuaplayoutCol02').attr('value', $('.visuaplayoutCol01').attr('value') + ',' + evt.item.dataset.id);
            },
            onUpdate: function (evt) {
                var itemEl = evt.item;  // dragged HTMLElement
                console.log(itemEl, 'draggedelement');
            },
            onSort: function (evt) {
                var itemEl = evt.item;  // dragged HTMLElement
                console.log(itemEl, 'onSort');
            },
		});

		console.log(sortable);
	</script>
@endpush