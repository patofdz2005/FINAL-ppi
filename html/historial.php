<?php
session_start();

$filas = [];

if (isset($_SESSION["id_usuario"])) {
    include 'conexion.php';
    $id_usuario = (int) $_SESSION["id_usuario"];

    $sql = "SELECT c.id_compra, c.fecha_compra, p.nombre, d.cantidad, d.precio_unitario
            FROM compras c
            JOIN detalle_compra d ON c.id_compra = d.id_compra
            JOIN productos p ON d.id_producto = p.id_producto
            WHERE c.id_usuario = $id_usuario
            ORDER BY c.id_compra DESC;";
    $resultado = mysqli_query($con, $sql);
    while ($row = mysqli_fetch_array($resultado)) {
        $filas[] = $row;
    }
    mysqli_close($con);
}

$titulo = 'Historial';
include 'cabecera.php';
?>

<div class="caja">
  <h6 class="caja-titulo text-start px-3">Mis compras</h6>
  <div class="p-3">

    <?php if (!isset($_SESSION["id_usuario"])) { ?>
      <p class="mb-0">Necesitas <a href="login.php">iniciar sesión</a> para ver tu historial.</p>

    <?php } elseif (count($filas) == 0) { ?>
      <p class="mb-0">Todavía no has comprado nada.</p>

    <?php } else { ?>
      <div class="table-responsive">
        <table class="table">
          <tr><th>Fecha</th><th>Producto</th><th>Cantidad</th><th>Precio</th></tr>
          <?php foreach ($filas as $f) { ?>
            <tr>
              <td><?= date("d/m/Y H:i", strtotime($f["fecha_compra"])) ?></td>
              <td><?= htmlspecialchars($f["nombre"]) ?></td>
              <td><?= $f["cantidad"] ?></td>
              <td>$<?= number_format($f["precio_unitario"], 0) ?></td>
            </tr>
          <?php } ?>
        </table>
      </div>
    <?php } ?>

  </div>
</div>

<?php include 'pie.php'; ?>