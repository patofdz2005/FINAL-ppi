<?php
if (file_exists('img_productos/sitio_cerrado.txt')) {
    http_response_code(404);
    die("<h1>404</h1><p>No hay ninguna tienda de peces en esta dirección. Nunca la hubo.</p>");
}
?>
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$carrito_cantidades = [];
$carrito_total_items = 0;

if (isset($_SESSION["id_usuario"])) {
    include 'conexion.php';
    $cart_id = (int) $_SESSION["id_usuario"];
    $cart_res = mysqli_query($con, "SELECT id_producto, cantidad FROM carrito WHERE id_usuario = $cart_id;");
    while ($cart_fila = mysqli_fetch_array($cart_res)) {
        $carrito_cantidades[$cart_fila["id_producto"]] = $cart_fila["cantidad"];
        $carrito_total_items += $cart_fila["cantidad"];
    }
    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FISH SHOP - <?= $titulo ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

<!-- BANNERS DE ARRIBA -->
<header class="container text-center pt-3 pb-0">
  <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
    <div class="banner">⚓︎ ¡Peces frescos!</div>
    <div class="banner">⚓︎ Sombreros nuevos</div>
    <div class="banner">⚓︎ Envíos al acuario</div>
  </div>

  <marquee class="aviso">★ AVISO MENSUAL: Nuestros peces no emiten ningun olor, porfavor dejen de quejarse o tomaremos acción legal. ★        <a href="what.html" class="what">★</a> Los peces payaso SON VENENOSOS, intenten NO tocarlos fisicamente. ★ </marquee>
  <div class="barra-titulo d-flex justify-content-center align-items-center gap-3 my-2">
    
    <img src="img/18.gif" alt="shark" class="flip">

    <div class="logo-principal">
      <h1 class="titulo-sitio wiggle">FISH SHOP</h1>
      <img src="img/fish.png" alt="Pez" class="pez-titulo">
    </div>

    <img src="img/19.gif" alt="fishe">
  </div>

</header>

<div class="container">
  <div class="row g-3">

    <!-- COLUMNA IZQUIERDA -->
    <aside class="col-12 col-lg-2">
      <div class="caja">
        <h6 class="caja-titulo pie">Menú</h6>
        <div class="list-group list-group-flush">
          <a class="list-group-item list-group-item-action menulist" href="index.php">🐟︎ Inicio</a>
          <a class="list-group-item list-group-item-action menulist" href="catalogo.php">🐟︎ Catálogo</a>
          <a class="list-group-item list-group-item-action menulist" href="acuario.php">🐟︎ Acuario</a>
          <a class="list-group-item list-group-item-action menulist" href="carrito.php">🐟︎ Carrito
            <?php if ($carrito_total_items > 0) { ?>
              <span class="badge rounded-pill bg-danger"><?= $carrito_total_items ?></span>
            <?php } ?>
          </a>
          <a class="list-group-item list-group-item-action menulist" href="historial.php">🐟︎ Mis compras</a>
          <?php if (!empty($_SESSION["es_admin"])) { ?>
          <a class="list-group-item list-group-item-action menulist" href="admin.php">🐟︎ Administración</a>
          <?php } ?>
        </div>
      </div>

     <div class="caja mt-3">
        <h6 class="caja-titulo pie">Cuenta</h6>
        <div class="list-group list-group-flush">
          <?php if (isset($_SESSION["id_usuario"])) { ?>
            <span class="list-group-item menulist">👤 <?= htmlspecialchars($_SESSION["nombre"]) ?></span>
            <a class="list-group-item list-group-item-action menulist" href="logout.php">🔑 Cerrar sesión</a>
          <?php } else { ?>
            <a class="list-group-item list-group-item-action menulist" href="login.php">👤 Iniciar Sesión</a>
            <a class="list-group-item list-group-item-action menulist" href="registro.php">🔑 Registro</a>
          <?php } ?>
        </div>
      </div>
      <br><br>
      <img src="img/Swimming_blue_fish.gif" alt="fishswim">
      <br>

    </aside>

    <!-- COLUMNA CENTRAL -->
    <main class="col-12 col-lg-8 center">

    <script>
      const WIGGLE_OFFSET = 1; // This is like how far up and down the letters should go.
const WIGGLE_NUM_LET = 3; // This is how many letters should be in one 'wave'

// Run this when the page loads
let toWiggle = document.querySelectorAll(".wiggle");

[...toWiggle].forEach((text) => {
  wiggle(text);
});

/**
 * Given a single text element, makes the text wiggly
 * text {HTMLElement} - the page element that should be wiggled
 **/
function wiggle(text) {
  let words = text.textContent;

  text.classList.add("wiggle");
  text.innerHTML = "";

  for (let j = 0; j < words.length; j++) {
    let sp = document.createElement("span");
    sp.textContent = words[j];
    // Maybe some day these letters will be colorful...
    // sp.style.color = "hsl(" + Math.floor(Math.random() * 361) + ", 100%, 50%)";

    text.appendChild(sp);
  }

  let loop = 0;
  let timerId = setInterval(() => {
    for (let j = 0; j < words.length; j++) {
      let magicNumber = WIGGLE_NUM_LET * WIGGLE_OFFSET;
      let yCoord = ((magicNumber) + (WIGGLE_OFFSET * j) + (WIGGLE_OFFSET * loop)) % (magicNumber);

      text.children[j].style.top = yCoord + "px";
    }
    loop++;
  }, 300);
}
    </script>