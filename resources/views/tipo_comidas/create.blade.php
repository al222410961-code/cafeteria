<h2>Nueva Categoría</h2>

<form action="{{ route('tipo.store') }}" method="POST">
@csrf

<label>Categoria:</label>

<select name="nombre_categoria" required>
    <option>Bebidas</option>
    <option>Postres</option>
    <option>Platillos Fuertes</option>
    <option>Entradas</option>
    <option>Sopas</option>
</select>

<br><br>

<button type="submit">Guardar</button>

</form>

<a href="{{ route('tipo.index') }}">Regresar</a>