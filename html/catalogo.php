<?php
include 'conexion.php';

$ordenes = [
    "nombre_asc"  => ["Nombre (A-Z)", "p.nombre ASC"],
    "nombre_desc" => ["Nombre (Z-A)", "p.nombre DESC"],
    "precio_asc"  => ["Precio (menor a mayor)", "p.precio ASC"],
    "precio_desc" => ["Precio (mayor a menor)", "p.precio DESC"]
];

$categorias = [
    "todos"     => ["Todos", ""],
    "peces"     => ["Peces", "Pez"],
    "sombreros" => ["Sombreros", "Sombrero"]
];

$orden = $_GET["orden"] ?? "nombre_asc";
if (!isset($ordenes[$orden])) {
    $orden = "nombre_asc";
}

$cat = $_GET["cat"] ?? "todos";
if (!isset($categorias[$cat])) {
    $cat = "todos";
}

$where = "";
if ($categorias[$cat][1] != "") {
    $where = "WHERE p.id_categoria = (SELECT id_categoria FROM categorias WHERE nombre = '" . $categorias[$cat][1] . "')";
}

$sql = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.cantidad_almacen, p.fabricante, p.origen,
        (SELECT ruta_foto FROM fotos_producto WHERE id_producto = p.id_producto LIMIT 1) AS ruta_foto
        FROM productos p
        $where
        ORDER BY " . $ordenes[$orden][1] . ";";
$resultado = mysqli_query($con, $sql);

$productos = [];
while ($row = mysqli_fetch_array($resultado)) {
    $productos[] = $row;
}
mysqli_close($con);

$titulo = 'Catálogo';
include 'cabecera.php';
?>

<div class="caja mb-3">
  <h6 class="caja-titulo">Catálogo</h6>

  <form action="catalogo.php" method="get" class="p-2 d-flex flex-wrap align-items-center gap-2">
    <label for="cat" class="fw-bold">Mostrar:</label>
    <select name="cat" id="cat" class="form-select w-auto" onchange="this.form.submit()">
      <?php foreach ($categorias as $clave => $datos) { ?>
        <option value="<?= $clave ?>" <?= $cat == $clave ? 'selected' : '' ?>><?= $datos[0] ?></option>
      <?php } ?>
    </select>

    <label for="orden" class="fw-bold">Ordenar por:</label>
    <select name="orden" id="orden" class="form-select w-auto" onchange="this.form.submit()">
      <?php foreach ($ordenes as $clave => $datos) { ?>
        <option value="<?= $clave ?>" <?= $orden == $clave ? 'selected' : '' ?>><?= $datos[0] ?></option>
      <?php } ?>
    </select>

    <button type="submit" class="btn btn-primary btn-sm">Aplicar</button>
    <span class="ms-auto small"><?= count($productos) ?> productos</span>
  </form>
</div>

<div class="row g-3">
  <?php if (count($productos) == 0) { ?>
    <p>Todavía no hay productos en el catálogo.</p>
  <?php } ?>

  <?php foreach ($productos as $row) { include 'tarjeta.php'; } ?>
</div>

<?php include 'pie.php'; ?>