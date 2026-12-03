<?php
include 'conexion.php';

$sql = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.cantidad_almacen, p.fabricante, p.origen,
        (SELECT ruta_foto FROM fotos_producto WHERE id_producto = p.id_producto LIMIT 1) AS ruta_foto
        FROM productos p
        ORDER BY RAND(TO_DAYS(NOW()))
        LIMIT 6;";
$resultado = mysqli_query($con, $sql);

$productos = [];
while ($row = mysqli_fetch_array($resultado)) {
    $productos[] = $row;
}
mysqli_close($con);

$titulo = 'Inicio';
include 'cabecera.php';
?>

<!-- Producto destacado -->
<div class="caja mb-3">
  <h4 class="caja-titulo text-center">Producto destacado</h4>
  <div class="p-3 text-center">
    <div class="foto"> <img class="hatfav" src="img_sombreros/Ranger_brown_hat.png" alt="rangerhat"> </div>
    <a href="catalogo.php"><strong>Ranger Hat</strong></a>
    <p class="mb-0 small">Para peces que no se quedan quietos.<br>(Talla única)</p>
  </div>
</div>

<!-- Cuadrícula de productos -->
<h2 class="text-center">TIENDA</h2>
<div class="row g-3">
  <?php foreach ($productos as $row) { include 'tarjeta.php'; } ?>
</div>

<div class="text-center mt-3">
  <a href="catalogo.php" class="btn btn-primary">Ver todo el catálogo</a>
</div>

<?php include 'pie.php'; ?>