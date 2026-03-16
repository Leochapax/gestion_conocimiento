<h2>Lista de estudiantes</h2>

<a href="index.php?action=registrar">Registrar nuevo estudiante</a>

<table border="1">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Correo</th>
<th>Acciones</th>
</tr>

<?php while($fila = $estudiantes->fetch_assoc()){ ?>
<tr>
<td><?php echo $fila['id']; ?></td>
<td><?php echo $fila['nombre']; ?></td>
<td><?php echo $fila['correo']; ?></td>
<td>
    <a href="index.php?action=editar&id=<?php echo $fila['id']; ?>">Editar</a>
     <form action="index.php?action=eliminar" method="POST" style="display:inline;">
        <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
        <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este estudiante?');">Eliminar</button>
    </form>
</td>
</tr>
<?php } ?>
</table>