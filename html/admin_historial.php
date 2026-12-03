<?php
include 'solo_admin.php';
include 'conexion.php';

$sql = "SELECT c.id_compra, c.fecha_compra, u.nombre AS usuario, p.nombre AS producto, d.cantidad, d.precio_unitario
        FROM compras c
        JOIN usuarios u ON c.id_usuario = u.id_usuario
        JOIN detalle_compra d ON c.id_compra = d.id_compra
        JOIN productos p ON d.id_producto = p.id_producto
        ORDER BY c.id_compra DESC;";
$resultado = mysqli_query($con, $sql);

$filas = [];
while ($row = mysqli_fetch_array($resultado)) {
    $filas[] = $row;
}
mysqli_close($con);

$titulo = 'Historial general';
include 'cabecera.php';
?>

<div class="caja">
  <h6 class="caja-titulo text-start px-3">Historial de compras</h6>
  <div class="p-3">

    <a href="admin.php" class="btn btn-outline-secondary btn-sm mb-3">Volver al panel</a>

    <?php if (count($filas) == 0) { ?>
      <p class="mb-0">Todavía no hay compras.</p>
    <?php } else { ?>
      <div class="table-responsive">
        <table class="table table-sm">
          <tr><th>Compra</th><th>Fecha</th><th>Usuario</th><th>Producto</th><th>Cantidad</th><th>Precio</th></tr>
          <?php foreach ($filas as $f) { ?>
            <tr>
              <td>#<?= $f["id_compra"] ?></td>
              <td><?= date("d/m/Y H:i", strtotime($f["fecha_compra"])) ?></td>
              <td><?= htmlspecialchars($f["usuario"]) ?></td>
              <td><?= htmlspecialchars($f["producto"]) ?></td>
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