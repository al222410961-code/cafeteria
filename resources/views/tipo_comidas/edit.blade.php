<h2>Editar Categoría</h2>

<form action="{{ route('tipo.update', $tipo) }}" method="POST">
@csrf
@method('PUT')

<label>Categoria:</label>

<select name="nombre_categoria">

<option value="Bebidas" {{ $tipo->nombre_categoria=='Bebidas'?'selected':'' }}>Bebidas</option>

<option value="Postres" {{ $tipo->nombre_categoria=='Postres'?'selected':'' }}>Postres</option>

<option value="Platillos Fuertes" {{ $tipo->nombre_categoria=='Platillos Fuertes'?'selected':'' }}>Platillos Fuertes</option>

<option value="Entradas" {{ $tipo->nombre_categoria=='Entradas'?'selected':'' }}>Entradas</option>

<option value="Sopas" {{ $tipo->nombre_categoria=='Sopas'?'selected':'' }}>Sopas</option>

</select>

<br><br>

<button type="submit">Actualizar</button>

</form>

<a href="{{ route('tipo.index') }}">Regresar</a>