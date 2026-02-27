<h2>Listado de Comidas</h2>

<a href="{{ route('comidas.create') }}">Nueva Comida</a>

<table border="1">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Costo</th>
<th>Detalle</th>
<th>Categoría</th>
<th>Acciones</th>
</tr>

@foreach($comidas as $comida)

<tr>
<td>{{ $comida->id_comida }}</td>
<td>{{ $comida->nombre_comida }}</td>
<td>${{ $comida->costo }}</td>
<td>{{ $comida->detalle_comida }}</td>

<td>
{{ $comida->tipo->nombre_categoria }}
</td>

<td>

<a href="{{ route('comidas.edit',$comida->id_comida) }}">
Editar
</a>

<form action="{{ route('comidas.destroy',$comida->id_comida) }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')

<button onclick="return confirm('¿Eliminar comida?')">
Eliminar
</button>

</form>

</td>

</tr>

@endforeach

</table>