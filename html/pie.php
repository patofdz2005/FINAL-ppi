    </main>

<?php
include 'conexion.php';
$resultado = mysqli_query($con, "SELECT p.nombre, p.precio, f.ruta_foto
        FROM productos p
        JOIN fotos_producto f ON f.id_producto = p.id_producto
        WHERE p.id_categoria = (SELECT id_categoria FROM categorias WHERE nombre = 'Pez');");

$peces_tienda = [];
while ($fila = mysqli_fetch_array($resultado)) {
    $peces_tienda[] = $fila;
}
mysqli_close($con);

$pez = $peces_tienda ? $peces_tienda[array_rand($peces_tienda)] : null;
?>

    <!-- COLUMNA DERECHA -->
    <aside class="col-12 col-lg-2">
      <div class="caja pie">
        <h6 class="caja-titulo">Pez del momento</h6>
        <div class="p-2 text-center">
          <?php if ($pez) { ?>
            <img class="foto-mes d-block mx-auto" src="<?= htmlspecialchars($pez["ruta_foto"]) ?>" alt="<?= htmlspecialchars($pez["nombre"]) ?>">
            <small><strong><?= htmlspecialchars($pez["nombre"]) ?></strong><br>$<?= number_format($pez["precio"], 0) ?></small>
          <?php } else { ?>
            <small>No hay peces por ahora</small>
          <?php } ?>
        </div>
      </div>

      <div class="caja mt-3 pie">
        <h6 class="caja-titulo">Noticias</h6>
        <ul class="small mb-0 py-2">
          <li>19/11/2026: ¡10,000 Clientes! ¡Muchas gracias a todos!</li>
          <li>23/10/2026: ¡Conseguimos más peces payaso! Comprenlos ahora</li>
          <li>11/09/2026: Recordando la gran tragedia</li>
        </ul>
      </div>

      <div class="caja mt-3 text-center pie">
        <h6 class="caja-titulo">Visitas</h6>
        <div class="contador">653830</div>
      </div>
      <br><br>
      <img src="img/fish_mask2.gif" alt="fishmask">
    </aside>

  </div>
</div>

<footer class="text-center py-4 pie">
  <small>© Copyright Patricio Estevez 2026. No nos hacemos responsables de los daños causados por los peces</small>
</footer>

<!-- ARRECIFE -->
<div class="fondo-marino">
  <div class="container d-flex justify-content-between align-items-end">
    <img src="img/22.gif" alt="Coral y peces" class="gif-arrecife d-none d-sm-block">
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const pecesFondo = <?= json_encode(array_column($peces_tienda, "ruta_foto")) ?>;
</script>
<script src="nadar.js"></script>

</body>
</html>