<?php
include 'solo_admin.php';
include 'conexion.php';

$id = (int) ($_GET["id"] ?? 0);
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($con, $_POST["nombre"]);
    $id_categoria = (int) $_POST["id_categoria"];
    $descripcion = mysqli_real_escape_string($con, $_POST["descripcion"]);
    $precio = (float) $_POST["precio"];
    $cantidad = (int) $_POST["cantidad_almacen"];
    $fabricante = mysqli_real_escape_string($con, $_POST["fabricante"]);
    $origen = mysqli_real_escape_string($con, $_POST["origen"]);

    // tiene que ser de un formato conocido
    $ruta = "";
    if (!empty($_FILES["foto"]["name"])) {
        $ext = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, ["png", "webp", "jpg"])) {
            $error = "La foto tiene que ser png, webp o jpg";
        } else {
            $ruta = "img_productos/" . time() . "." . $ext;
            if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $ruta)) {
                $error = "No se pudo guardar la foto";
                $ruta = "";
            }
        }
    }

    if ($error == "") {
        if ($id > 0) {
            mysqli_query($con, "UPDATE productos SET nombre = '$nombre', id_categoria = $id_categoria,
                descripcion = '$descripcion', precio = $precio, cantidad_almacen = $cantidad,
                fabricante = '$fabricante', origen = '$origen'
                WHERE id_producto = $id;");
        } else {
                    mysqli_query($con, "INSERT INTO productos (id_categoria, nombre, descripcion, precio, cantidad_almacen, fabricante, origen)
                    VALUES ($id_categoria, '$nombre', '$descripcion', $precio, $cantidad, '$fabricante', '$origen');");    
        $id = mysqli_insert_id($con);
        }

        // una foto nueva reemplaza a la anterior
        if ($ruta != "") {
            mysqli_query($con, "DELETE FROM fotos_producto WHERE id_producto = $id;");
            mysqli_query($con, "INSERT INTO fotos_producto (id_producto, ruta_foto) VALUES ($id, '$ruta');");
        }

        header("Location: admin_productos.php?id=$id&ok=1");
        exit();
    }
}

// productos para el menú
$lista = [];
$resultado = mysqli_query($con, "SELECT p.id_producto, p.nombre, c.nombre AS categoria
        FROM productos p
        JOIN categorias c ON p.id_categoria = c.id_categoria
        ORDER BY c.nombre, p.nombre;");
while ($row = mysqli_fetch_array($resultado)) {
    $lista[] = $row;
}

$categorias = [];
$resultado = mysqli_query($con, "SELECT id_categoria, nombre FROM categorias ORDER BY nombre;");
while ($row = mysqli_fetch_array($resultado)) {
    $categorias[] = $row;
}

// datos del producto elegido (vacíos si es uno nuevo)
$producto = ["nombre" => "", "id_categoria" => 0, "descripcion" => "", "precio" => "", "cantidad_almacen" => "",
             "fabricante" => "", "origen" => "", "ruta_foto" => ""];
if ($id > 0) {
    $resultado = mysqli_query($con, "SELECT p.*,
            (SELECT ruta_foto FROM fotos_producto WHERE id_producto = p.id_producto LIMIT 1) AS ruta_foto
            FROM productos p WHERE p.id_producto = $id;");
    $fila = mysqli_fetch_array($resultado);
    if ($fila) {
        $producto = $fila;
    }
}
mysqli_close($con);

$titulo = 'Productos';
include 'cabecera.php';
?>

<div class="caja">
  <h6 class="caja-titulo text-start px-3">Productos</h6>
  <div class="p-3">

    <a href="admin.php" class="btn btn-outline-secondary btn-sm mb-3">Volver al panel</a>

    <?php if (isset($_GET["ok"])) { ?>
      <div class="alert alert-success">Producto guardado.</div>
    <?php } ?>
    <?php if ($error != "") { ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php } ?>

    <form action="admin_productos.php" method="get" class="mb-4">
      <label for="id" class="form-label fw-semibold">Elige un producto para editarlo, o agrega uno nuevo:</label>
      <select name="id" id="id" class="form-select" onchange="this.form.submit()">
        <option value="0">— Producto nuevo —</option>
        <?php
          $grupo = "";
          foreach ($lista as $p) {
              if ($p["categoria"] != $grupo) {
                  if ($grupo != "") {
                      echo '</optgroup>';
                  }
                  echo '<optgroup label="' . htmlspecialchars($p["categoria"]) . '">';
                  $grupo = $p["categoria"];
              }
              $marca = $p["id_producto"] == $id ? " selected" : "";
              echo '<option value="' . $p["id_producto"] . '"' . $marca . '>' . htmlspecialchars($p["nombre"]) . '</option>';
          }
          if ($grupo != "") {
              echo '</optgroup>';
          }
        ?>
      </select>
    </form>

    <form action="admin_productos.php?id=<?= $id ?>" method="post" enctype="multipart/form-data">

      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($producto["nombre"]) ?>" required>
      </div>

      <div class="mb-3">
        <label for="id_categoria" class="form-label">Categoría:</label>
        <select class="form-select" id="id_categoria" name="id_categoria">
          <?php foreach ($categorias as $c) { ?>
            <option value="<?= $c["id_categoria"] ?>" <?= $c["id_categoria"] == $producto["id_categoria"] ? "selected" : "" ?>><?= htmlspecialchars($c["nombre"]) ?></option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción:</label>
        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($producto["descripcion"] ?? "") ?></textarea>
      </div>

      <div class="row">
        <div class="col-6 mb-3">
          <label for="precio" class="form-label">Precio:</label>
          <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio" value="<?= $producto["precio"] ?>" required>
        </div>
        <div class="col-6 mb-3">
          <label for="cantidad_almacen" class="form-label">Existencia:</label>
          <input type="number" min="0" class="form-control" id="cantidad_almacen" name="cantidad_almacen" value="<?= $producto["cantidad_almacen"] ?>" required>
        </div>
      </div>

      <div class="row">
        <div class="col-6 mb-3">
          <label for="fabricante" class="form-label">Fabricante:</label>
          <input type="text" class="form-control" id="fabricante" name="fabricante" value="<?= htmlspecialchars($producto["fabricante"] ?? "") ?>">
        </div>
        <div class="col-6 mb-3">
          <label for="origen" class="form-label">Origen:</label>
          <input type="text" class="form-control" id="origen" name="origen" value="<?= htmlspecialchars($producto["origen"] ?? "") ?>">
        </div>
      </div>

      
      <div class="mb-3">
        <label for="foto" class="form-label">Foto (png, webp o jpg):</label>
        <input type="file" class="form-control" id="foto" name="foto" accept="image/png,image/webp,image/jpeg" <?= $id == 0 ? "required" : "" ?>>
        <?php if (!empty($producto["ruta_foto"])) { ?>
          <div class="form-text">Foto actual (déjalo vacío para conservarla):</div>
          <img src="<?= htmlspecialchars($producto["ruta_foto"]) ?>" alt="" class="img-thumbnail" style="max-height: 100px;">
        <?php } ?>
      </div>

      <button type="submit" class="btn btn-primary">Guardar</button>
    </form>

  </div>
</div>

<?php include 'pie.php'; ?>