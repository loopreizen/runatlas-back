name,cleanname,url_slug,destination<br>
@foreach ($dump as $data)
	{{ $data->name }},{{ $data->cleanname }},{{ $data->url_slug }},{{ $data->arrangement->destination->name }}<br>
@endforeach