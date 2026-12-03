<?php
session_start();

$peces = [];       // id_pez_usuario 
$sombreros = [];   // id_sombrero_usuario 

if (isset($_SESSION["id_usuario"])) {
    include 'conexion.php';
    $id_usuario = (int) $_SESSION["id_usuario"];

    // peces del usuario (y el gorro que trae puesto)
   $sql = "SELECT pu.id_pez_usuario, p.nombre,
            COALESCE(pu.pos_x, 45) AS pos_x,
            COALESCE(pu.pos_y, 25) AS pos_y,
            (SELECT ruta_foto FROM fotos_producto WHERE id_producto = p.id_producto LIMIT 1) AS ruta_foto,
            (SELECT id_sombrero_usuario FROM sombreros_usuario WHERE id_pez_usuario = pu.id_pez_usuario) AS id_sombrero
            FROM peces_usuario pu
            JOIN productos p ON pu.id_producto = p.id_producto
            WHERE pu.id_usuario = $id_usuario
            ORDER BY p.nombre, pu.id_pez_usuario;";

    $resultado = mysqli_query($con, $sql);
    while ($row = mysqli_fetch_array($resultado)) {
        $peces[$row["id_pez_usuario"]] = $row;
    }

    // gorros del usuario
    $sql = "SELECT su.id_sombrero_usuario, su.id_pez_usuario, p.nombre,
            (SELECT ruta_foto FROM fotos_producto WHERE id_producto = p.id_producto LIMIT 1) AS ruta_foto
            FROM sombreros_usuario su
            JOIN productos p ON su.id_producto = p.id_producto
            WHERE su.id_usuario = $id_usuario
            ORDER BY p.nombre, su.id_sombrero_usuario;";
    $resultado = mysqli_query($con, $sql);
    while ($row = mysqli_fetch_array($resultado)) {
        $sombreros[$row["id_sombrero_usuario"]] = $row;
    }

    mysqli_close($con);
}

// seleccion de pez variable
$sel_pez = (int) ($_GET["pez"] ?? 0);
if (!isset($peces[$sel_pez])) {
    $sel_pez = 0;
}
$sel_sombrero = (int) ($_GET["sombrero"] ?? 0);
if (!isset($sombreros[$sel_sombrero])) {
    $sel_sombrero = 0;
}

// se dibuja el pez con su sombrero
$vista_pez = $sel_pez ? $peces[$sel_pez] : null;

$id_gorro = $sel_sombrero;
if (!$id_gorro && $vista_pez && $vista_pez["id_sombrero"]) {
    $id_gorro = $vista_pez["id_sombrero"];
}
$vista_gorro = $id_gorro ? $sombreros[$id_gorro] : null;

$titulo = 'Acuario';
include 'cabecera.php';
?>

<?php if (!isset($_SESSION["id_usuario"])) { ?>

  <div class="caja p-3">
    <h2>Acuario</h2>
    <p class="mb-0">Necesitas <a href="login.php">iniciar sesión</a> para ver tu acuario.</p>
  </div>

<?php } else { ?>

<div class="row g-3">

    <!-- vista previa -->
  <div class="col-12 col-md-5 order-1 order-md-2">
    <div class="caja">
      <h6 class="caja-titulo">Vista</h6>
      <div class="p-2 text-center">

      <?php if ($vista_pez) { ?>
          <div class="escenario" id="escenario">
            <img src="<?= htmlspecialchars($vista_pez["ruta_foto"]) ?>" alt="" class="pez" id="img-pez" draggable="false">
            <?php if ($vista_gorro) { ?>
              <img src="<?= htmlspecialchars($vista_gorro["ruta_foto"]) ?>" alt=""
                   id="gorro-arrastrable"
                   draggable="false"
                   style="left: <?= (int)$vista_pez["pos_x"] ?>%; top: <?= (int)$vista_pez["pos_y"] ?>%;"
                   class="gorro gorro-<?= strtolower(pathinfo($vista_gorro["ruta_foto"], PATHINFO_EXTENSION)) ?>">
            <?php } ?>
          </div> 

          <?php if ($vista_gorro) { ?>
            <div id="estado-pos" class="small text-muted mt-1">Arrastra el sombrero para acomodarlo</div>
          <?php } ?>

          <div class="fw-bold mt-1"><?= htmlspecialchars($vista_pez["nombre"]) ?></div>
          <?php if ($vista_gorro) { ?>
            <div class="small">con <?= htmlspecialchars($vista_gorro["nombre"]) ?></div>
          <?php } ?> 

        <?php } elseif ($vista_gorro) { ?>
          <img src="<?= htmlspecialchars($vista_gorro["ruta_foto"]) ?>" alt="" class="vista-grande">
          <div class="fw-bold mt-1"><?= htmlspecialchars($vista_gorro["nombre"]) ?></div>

        <?php } else { ?>
          <div class="vista-grande d-flex align-items-center justify-content-center">Elige un pez y un sombrero</div>
        <?php } ?>

       <?php if ($sel_pez && $sel_sombrero && $peces[$sel_pez]["id_sombrero"] != $sel_sombrero) { ?>
          <form action="acuario_accion.php" method="post" class="mt-2">
            <input type="hidden" name="accion" value="equipar">
            <input type="hidden" name="id_pez" value="<?= $sel_pez ?>">
            <input type="hidden" name="id_sombrero" value="<?= $sel_sombrero ?>">
            <input type="hidden" name="pos_x" id="input-pos-x" value="<?= (int)$vista_pez["pos_x"] ?>">
            <input type="hidden" name="pos_y" id="input-pos-y" value="<?= (int)$vista_pez["pos_y"] ?>">
            <button type="submit" class="btn btn-primary">Equipar sombrero</button>
          </form>
        <?php } ?> 

        <?php if ($sel_pez && $peces[$sel_pez]["id_sombrero"]) { ?>
          <p class="small mt-2 mb-1">Este pez trae puesto: <strong><?= htmlspecialchars($sombreros[$peces[$sel_pez]["id_sombrero"]]["nombre"]) ?></strong></p>
          <form action="acuario_accion.php" method="post">
            <input type="hidden" name="accion" value="quitar">
            <input type="hidden" name="id_pez" value="<?= $sel_pez ?>">
            <button type="submit" class="btn btn-sm btn-outline-danger">Quitar sombrero</button>
          </form>
        <?php } ?>

        <?php
          $texto_pez = $vista_pez["nombre"] . ($vista_gorro ? " con " . $vista_gorro["nombre"] : "");
          $asunto = rawurlencode("¡COMPRÉ UN PEZ VIVO POR EL INTERNET Y LE PUSE SOMBREROS!");
          $cuerpo = rawurlencode(
              "HOLA COMO ESTAS\n\n" .
              "HE COMPRADO UN [" . $texto_pez . "] Y LO VESTÍ EN FISH SHOP.\n" .
              "(Te adjunto la foto en este correo) ES LO MEJOR QUE ME HA PASADO EN LA VIDA\n\n" .
              "VISITA SU PAGINA O DEJAREMOS DE SER AMIGOS"
          );
          ?>
          <hr class="my-2">
          <div class="d-flex flex-wrap justify-content-center gap-2">
            <button type="button" id="btn-descargar" class="btn btn-sm btn-primary">¡Descargalo!</button>
            <a href="mailto:?subject=<?= $asunto ?>&amp;body=<?= $cuerpo ?>" >¡Mándaselo a todos tus amigos por e-mail!</a>
          </div>
          <div class="small text-muted mt-1">Descarga la imagen y adjúntala en tu correo</div>

      </div>
    </div>
  </div>

  <!-- INVENTARIO -->
  <div class="col-12 col-md-7 order-2 order-md-1">

    <div class="caja mb-3">
      <h6 class="caja-titulo">Mis peces (<?= count($peces) ?>)</h6>
      <div class="p-2 d-flex flex-wrap gap-2">
        <?php if (count($peces) == 0) { ?>
          <span class="small">Todavía no tienes peces. Visita el <a href="catalogo.php?cat=peces">catálogo</a>.</span>
        <?php } ?>

        <?php foreach ($peces as $id => $pez) { ?>
          <a href="acuario.php?pez=<?= $id ?>&amp;sombrero=<?= $sel_sombrero ?>" class="position-relative d-inline-block" title="<?= htmlspecialchars($pez["nombre"]) ?>">
            <img src="<?= htmlspecialchars($pez["ruta_foto"]) ?>" alt="<?= htmlspecialchars($pez["nombre"]) ?>" class="icono-inv <?= $id == $sel_pez ? 'sel' : '' ?>">
            <?php if ($pez["id_sombrero"]) { ?>
              <span class="position-absolute bottom-0 end-0">🧢</span>
            <?php } ?>
          </a>
        <?php } ?>
      </div>
    </div>

    <div class="caja">
      <h6 class="caja-titulo">Mis sombreros (<?= count($sombreros) ?>)</h6>
      <div class="p-2 d-flex flex-wrap gap-2">
        <?php if (count($sombreros) == 0) { ?>
          <span class="small">Todavía no tienes sombreros. Visita el <a href="catalogo.php?cat=sombreros">catálogo</a>.</span>
        <?php } ?>

        <?php foreach ($sombreros as $id => $sombrero) { ?>
          <a href="acuario.php?pez=<?= $sel_pez ?>&amp;sombrero=<?= $id ?>" class="position-relative d-inline-block" title="<?= htmlspecialchars($sombrero["nombre"]) ?>">
            <img src="<?= htmlspecialchars($sombrero["ruta_foto"]) ?>" alt="<?= htmlspecialchars($sombrero["nombre"]) ?>" class="icono-inv <?= $id == $sel_sombrero ? 'sel' : '' ?>">
            <?php if ($sombrero["id_pez_usuario"]) { ?>
              <span class="position-absolute bottom-0 end-0">🐟</span>
            <?php } ?>
          </a>
        <?php } ?>
      </div>
    </div>

    <p class="small mt-2 mb-0">🧢 = con sombrero · 🐟 = con pez</p>
  </div>

</div>

<?php } ?>

<?php if ($vista_pez) { ?>
<script>
(function () {
  const escenario = document.getElementById('escenario');
  const imgPez = document.getElementById('img-pez');
  const gorro = document.getElementById('gorro-arrastrable');
  const btnDescargar = document.getElementById('btn-descargar');

  // --- 1. Lógica de arrastrar el sombrero ---
  if (gorro) {
    const inputX = document.getElementById('input-pos-x');
    const inputY = document.getElementById('input-pos-y');
    const estado = document.getElementById('estado-pos');

    const idPez = <?= (int)$sel_pez ?>;
    const yaEquipado = <?= ($vista_gorro && $peces[$sel_pez]["id_sombrero"] == $id_gorro) ? 'true' : 'false' ?>;

    let arrastrando = false;
    let posX = <?= (int)$vista_pez["pos_x"] ?>;
    let posY = <?= (int)$vista_pez["pos_y"] ?>;

    gorro.addEventListener('pointerdown', (e) => {
      arrastrando = true;
      gorro.setPointerCapture(e.pointerId);
    });

    gorro.addEventListener('pointermove', (e) => {
      if (!arrastrando) return;
      const rect = escenario.getBoundingClientRect();
      posX = Math.round(Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100)));
      posY = Math.round(Math.max(0, Math.min(100, ((e.clientY - rect.top) / rect.height) * 100)));

      gorro.style.left = posX + '%';
      gorro.style.top = posY + '%';
      if (inputX) inputX.value = posX;
      if (inputY) inputY.value = posY;
    });

    gorro.addEventListener('pointerup', () => {
      if (!arrastrando) return;
      arrastrando = false;

      if (yaEquipado) {
        if (estado) estado.textContent = 'Guardando...';
        const datos = new FormData();
        datos.append('accion', 'mover');
        datos.append('id_pez', idPez);
        datos.append('pos_x', posX);
        datos.append('pos_y', posY);

        fetch('acuario_accion.php', { method: 'POST', body: datos })
          .then(() => { if (estado) estado.textContent = '¡Posición guardada!'; });
      } else {
        if (estado) estado.textContent = 'Dale a "Equipar sombrero" para guardar';
      }
    });
  }

  // --- 2. Lógica para fusionar y descargar como PNG ---
  if (btnDescargar) {
    btnDescargar.addEventListener('click', () => {
      const canvas = document.createElement('canvas');
      const ancho = 512;
      const alto = Math.round(ancho * (imgPez.naturalHeight / imgPez.naturalWidth)) || 512;
      canvas.width = ancho;
      canvas.height = alto;

      const ctx = canvas.getContext('2d');

      // Fondo azul del acuario
      ctx.fillStyle = '#e8f7ff';
      ctx.fillRect(0, 0, ancho, alto);

      // Dibujar el pez
      ctx.drawImage(imgPez, 0, 0, ancho, alto);

      // Dibujar el sombrero si trae uno puesto
      if (gorro) {
        const posX = parseFloat(gorro.style.left) || 45;
        const posY = parseFloat(gorro.style.top) || 25;
        const proporcion = gorro.offsetWidth / escenario.clientWidth;

        const anchoGorro = ancho * proporcion;
        const altoGorro = anchoGorro * (gorro.naturalHeight / gorro.naturalWidth);
        const centroX = (posX / 100) * ancho;
        const centroY = (posY / 100) * alto;

        ctx.drawImage(
          gorro,
          centroX - anchoGorro / 2,
          centroY - altoGorro / 2,
          anchoGorro,
          altoGorro
        );
      }

      // Crear un enlace temporal y disparar la descarga
      const enlace = document.createElement('a');
      enlace.download = 'mi-pez.png';
      enlace.href = canvas.toDataURL('image/png');
      enlace.click();
    });
  }
})();
</script>
<?php } ?>

<?php include 'pie.php'; ?>