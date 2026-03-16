<h2>Editar estudiante</h2>

<form action="index.php?action=actualizar" method="POST">
<input type="hidden" name="id" value="<?php echo $estudiante['id']; ?>">

Nombre: <input type="text" name="nombre" value="<?php echo $estudiante['nombre']; ?>"><br><br>
Correo: <input type="email" name="correo" value="<?php echo $estudiante['correo']; ?>"><br><br>
<input type="submit" value="Actualizar">
</form>