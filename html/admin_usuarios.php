<?php
include 'solo_admin.php';
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_usuario = (int) $_POST["id_usuario"];
    mysqli_query($con, "UPDATE usuarios SET es_admin = 1 WHERE id_usuario = $id_usuario;");
    mysqli_close($con);
    header("Location: admin_usuarios.php");
    exit();
}

$resultado = mysqli_query($con, "SELECT id_usuario, nombre, correo, es_admin FROM usuarios ORDER BY nombre;");
$usuarios = [];
while ($row = mysqli_fetch_array($resultado)) {
    $usuarios[] = $row;
}
mysqli_close($con);

$titulo = 'Usuarios';
include 'cabecera.php';
?>

<div class="caja">
  <h6 class="caja-titulo text-start px-3">Usuarios (<?= count($usuarios) ?>)</h6>
  <div class="p-3">

    <a href="admin.php" class="btn btn-outline-secondary btn-sm mb-3">Volver al panel</a>

    <div class="table-responsive">
      <table class="table table-sm align-middle">
        <tr><th>Nombre</th><th>Correo</th><th></th></tr>
        <?php foreach ($usuarios as $u) { ?>
          <tr>
            <td><?= htmlspecialchars($u["nombre"]) ?></td>
            <td><?= htmlspecialchars($u["correo"]) ?></td>
            <td>
              <?php if ($u["es_admin"]) { ?>
                Administrador
              <?php } else { ?>
                <form action="admin_usuarios.php" method="post">
                  <input type="hidden" name="id_usuario" value="<?= $u["id_usuario"] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-primary">Hacer admin</button>
                </form>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
      </table>
    </div>

  </div>
</div>

<?php include 'pie.php'; ?>