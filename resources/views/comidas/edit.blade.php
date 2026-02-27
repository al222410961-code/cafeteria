<h2>Editar Comida</h2>

<form action="{{ route('comidas.update',$comida->id_comida) }}" method="POST">

@csrf
@method('PUT')

<label>Nombre:</label>
<input type="text" name="nombre_comida"
value="{{ $comida->nombre_comida }}">
<br><br>

<label>Costo:</label>
<input type="number" step="0.01"
name="costo"
value="{{ $comida->costo }}">
<br><br>

<label>Detalle:</label>
<textarea name="detalle_comida">
{{ $comida->detalle_comida }}
</textarea>
<br><br>

<label>Categoría:</label>

<select name="id_tipo_comida">

@foreach($tipos as $tipo)

<option value="{{ $tipo->id_tipo_comida }}"
{{ $tipo->id_tipo_comida==$comida->id_tipo_comida?'selected':'' }}>

{{ $tipo->nombre_categoria }}

</option>

@endforeach

</select>

<br><br>

<button type="submit">Actualizar</button>

</form>

<a href="{{ route('comidas.index') }}">Regresar</a>     