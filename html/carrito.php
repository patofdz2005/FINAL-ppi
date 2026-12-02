<?php
session_start();

$items = [];
$total = 0;

if (isset($_SESSION["id_usuario"])) {
    include 'conexion.php';
    $id_usuario = (int) $_SESSION["id_usuario"];

    $sql = "SELECT c.id_producto, c.cantidad, p.nombre, p.precio
            FROM carrito c JOIN productos p ON c.id_producto = p.id_producto
            WHERE c.id_usuario = $id_usuario
            ORDER BY p.nombre;";
    $resultado = mysqli_query($con, $sql);
    while ($row = mysqli_fetch_array($resultado)) {
        $items[] = $row;
        $total += $row["precio"] * $row["cantidad"];
    }
    mysqli_close($con);
}

$titulo = 'Carrito';
include 'cabecera.php';
?>

<div class="caja">
  <h6 class="caja-titulo text-start px-3">Mi carrito</h6>
  <div class="p-3">

    <?php if (!isset($_SESSION["id_usuario"])) { ?>
      <p class="mb-0">Necesitas <a href="login.php">iniciar sesión</a> para usar el carrito.</p>

    <?php } elseif (count($items) == 0) { ?>
      <p class="mb-0">Tu carrito está vacío.</p>

    <?php } else { ?>
      <div class="table-responsive">
        <table class="table align-middle">
          <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>
          <?php foreach ($items as $item) { ?>
            <tr>
              <td><?= htmlspecialchars($item["nombre"]) ?></td>
              <td>$<?= number_format($item["precio"], 0) ?></td>
              <td>
                <form action="carrito_accion.php" method="post" class="d-flex gap-1">
                  <input type="hidden" name="id_producto" value="<?= $item["id_producto"] ?>">
                  <input type="number" name="cantidad" value="<?= $item["cantidad"] ?>" class="form-control form-control-sm" style="max-width: 70px;">
                  <button type="submit" name="accion" value="actualizar" class="btn btn-sm btn-primary">Actualizar</button>
                  <button type="submit" name="accion" value="quitar" class="btn btn-sm btn-danger">Quitar</button>
                </form>
              </td>
              <td>$<?= number_format($item["precio"] * $item["cantidad"], 0) ?></td>
            </tr>
          <?php } ?>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center">
        <strong>Total: $<?= number_format($total, 0) ?></strong>
        <form action="comprar.php" method="post">
          <button type="submit" class="btn btn-success">Completar compra</button>
        </form>
      </div>
    <?php } ?>

  </div>
</div>

<?php include 'pie.php'; ?>