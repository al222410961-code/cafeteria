<h2>Nueva Comida</h2>

<form action="{{ route('comidas.store') }}" method="POST">
@csrf

<label>Nombre:</label>
<input type="text" name="nombre_comida" required>
<br><br>

<label>Costo:</label>
<input type="number" step="0.01" name="costo" required>
<br><br>

<label>Detalle:</label>
<textarea name="detalle_comida"></textarea>
<br><br>

<label>Categoría:</label>

<select name="id_tipo_comida" required>

@foreach($tipos as $tipo)
<option value="{{ $tipo->id_tipo_comida }}">
{{ $tipo->nombre_categoria }}
</option>
@endforeach

</select>

<br><br>

<button type="submit">Guardar</button>

</form>

<a href="{{ route('comidas.index') }}">Regresar</a>