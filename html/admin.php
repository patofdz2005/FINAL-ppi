<?php
include 'solo_admin.php';

$aviso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion == "malfin") {
        include 'conexion.php';
        mysqli_query($con, "UPDATE productos SET precio = ROUND(precio * 1.25);");
        mysqli_close($con);
        $aviso = "Todos los precios subieron 25%.";

    } elseif ($accion == "buenfin") {
        include 'conexion.php';
        mysqli_query($con, "UPDATE productos SET precio = ROUND(precio / 1.25);");
        mysqli_close($con);
        $aviso = "Los precios bajaron: se deshizo un Mal Fin.";

    } elseif ($accion == "autodestruccion") {
        // img_productos es la única carpeta donde PHP puede escribir
        file_put_contents("img_productos/sitio_cerrado.txt", "cerrado");
        header("Location: index.php");
        exit();
    }
}

$titulo = 'Administración';
include 'cabecera.php';
?>

<div class="caja">
  <h6 class="caja-titulo text-start px-3">Panel de administración</h6>
  <div class="p-3">

    <?php if ($aviso != "") { ?>
      <div class="alert alert-success"><?= $aviso ?></div>
    <?php } ?>

    <div class="list-group mb-4">
      <a class="list-group-item list-group-item-action" href="admin_productos.php">Productos: agregar y modificar</a>
      <a class="list-group-item list-group-item-action" href="admin_historial.php">Historial de compras</a>
      <a class="list-group-item list-group-item-action" href="admin_usuarios.php">Usuarios y administradores</a>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <form action="admin.php" method="post" onsubmit="return confirm('Todos los precios suben 25%. ¿Seguro?');">
        <input type="hidden" name="accion" value="malfin">
        <button type="submit" class="btn btn-warning">Mal Fin :(</button>
      </form>

      <form action="admin.php" method="post" onsubmit="return confirm('Esto deshace un Mal Fin: los precios se dividen entre 1.25. ¿Seguro?');">
        <input type="hidden" name="accion" value="buenfin">
        <button type="submit" class="btn btn-success">Buen Fin :)</button>
      </form>

      <form action="admin.php" method="post" onsubmit="return confirm('El sitio dejará de existir para todos. ¿Seguro?');">
        <input type="hidden" name="accion" value="autodestruccion">
        <button type="submit" class="btn btn-danger">Autodestrucción</button>
      </form>
    </div>

  </div>
</div>

<?php include 'pie.php'; ?>