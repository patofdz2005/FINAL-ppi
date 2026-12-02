    </main>

    <!-- COLUMNA DERECHA -->
    <aside class="col-12 col-lg-2">
      <div class="caja">
            <?php
      include 'conexion.php';
      $sql = "SELECT p.nombre, p.precio,
              (SELECT ruta_foto FROM fotos_producto WHERE id_producto = p.id_producto LIMIT 1) AS ruta_foto
              FROM productos p
              WHERE p.id_categoria = (SELECT id_categoria FROM categorias WHERE nombre = 'Pez')
              ORDER BY RAND()
              LIMIT 1;";
      $resultado = mysqli_query($con, $sql);
      $pez = mysqli_fetch_array($resultado);
      mysqli_close($con);
      ?>
      <div class="caja">
        <h6 class="caja-titulo">Pez del momento</h6>
        <div class="p-2 text-center">
          <?php if ($pez) { ?>
            <?php if (!empty($pez["ruta_foto"])) { ?>
              <img class = "foto-mes d-block mx-auto" src="<?= htmlspecialchars($pez["ruta_foto"]) ?>" alt="<?= htmlspecialchars($pez["nombre"]) ?>">
            <?php } ?>
            <small><strong><?= htmlspecialchars($pez["nombre"]) ?></strong><br>$<?= number_format($pez["precio"], 0) ?></small>
          <?php } else { ?>
            <small>No hay peces por ahora</small>
          <?php } ?>
        </div>
      </div> 
      </div>

      <div class="caja mt-3">
        <h6 class="caja-titulo">Noticias</h6>
        <ul class="small mb-0 py-2">
          <li>19/11/2026: ¡10,000 Clientes! ¡Muchas gracias a todos!</li>
          <li>23/10/2026: ¡Conseguimos más peces payaso! Comprenlos ahora</li>
          <li>11/09/2026: Recordando la gran tragedia</li>
        </ul>
      </div>

      <div class="caja mt-3 text-center">
        <h6 class="caja-titulo">Visitas</h6>
        <div class="contador">000123</div>
      </div>
    </aside>

  </div>
</div>

<footer class="text-center py-4">
  <small>© Copyright Patricio Estevez 2026. No nos hacemos responsables de los daños causados por los peces</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>