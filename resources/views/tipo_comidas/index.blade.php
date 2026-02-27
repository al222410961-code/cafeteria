<h2>Tipos de Comida</h2>

<a href="{{ route('tipo.create') }}">Nueva categoría</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Categoría</th>
    <th>Acciones</th>
</tr>

@foreach($tipoComidas as $tipo)
<tr>
    <td>{{ $tipo->id_tipo_comida }}</td>
    <td>{{ $tipo->nombre_categoria }}</td>

    <td>
        <a href="{{ route('tipo.edit',$tipo->id_tipo_comida) }}">
            Editar
        </a>

        <form action="{{ route('tipo.destroy',$tipo->id_tipo_comida) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')

            <button type="submit">Eliminar</button>
        </form>
    </td>
</tr>
@endforeach

</table>