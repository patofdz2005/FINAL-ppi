<?php $en_carrito = $carrito_cantidades[$row["id_producto"]] ?? 0; ?>
<div class="col-6 col-md-4" id="prod-<?= $row["id_producto"] ?>">
  <div class="caja text-center p-2 h-100 position-relative">

    <!-- boton de carrito -->
    <form action="carrito_accion.php" method="post" class="position-absolute top-0 start-0 m-2">
      <input type="hidden" name="accion" value="agregar">
      <input type="hidden" name="id_producto" value="<?= $row["id_producto"] ?>">
      <button type="submit" class="btn btn-sm btn-outline-primary" <?= $en_carrito >= $row["cantidad_almacen"] ? "disabled" : "" ?>>🎣</button>
    </form>

    <!-- contador -->
    <?php if ($en_carrito > 0) { ?>
      <span class="badge rounded-pill bg-danger position-absolute top-0 end-0 m-2 fs-6"><?= $en_carrito ?></span>
    <?php } ?>


    <?php if (!empty($row["ruta_foto"])) { ?>
      <img src="<?= htmlspecialchars($row["ruta_foto"]) ?>" alt="<?= htmlspecialchars($row["nombre"]) ?>" class="foto-producto d-block mx-auto">
    <?php } else { ?>
      <div class="foto-falsa">SIN FOTO</div>
    <?php } ?>

    <div class="fw-bold"><?= htmlspecialchars($row["nombre"]) ?> $<?= number_format($row["precio"], 0) ?></div>
    <p class="descripcion"><?= htmlspecialchars($row["descripcion"] ?? "") ?></p>
    <p class="small mb-0">
      Origen: <?= htmlspecialchars($row["origen"] ?? "") ?><br>
      <?= $row["cantidad_almacen"] > 0 ? "Quedan " . $row["cantidad_almacen"] : "Agotado" ?>
    </p>

  </div>
</div>