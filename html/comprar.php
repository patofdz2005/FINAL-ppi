<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

include 'conexion.php';
$id_usuario = (int) $_SESSION["id_usuario"];

// qué hay en el carrito (con el precio y la categoría que tiene en la base)
$resultado = mysqli_query($con, "SELECT c.id_producto, c.cantidad, p.precio, cat.nombre AS categoria
        FROM carrito c
        JOIN productos p ON c.id_producto = p.id_producto
        JOIN categorias cat ON p.id_categoria = cat.id_categoria
        WHERE c.id_usuario = $id_usuario;");

$items = [];
$total = 0;
while ($row = mysqli_fetch_array($resultado)) {
    $items[] = $row;
    $total += $row["precio"] * $row["cantidad"];
}

if (count($items) > 0) {
    // 1. agregar la compra al historial
    mysqli_query($con, "INSERT INTO compras (id_usuario, total) VALUES ($id_usuario, $total);");
    $id_compra = mysqli_insert_id($con);

    foreach ($items as $item) {
        $id_producto = $item["id_producto"];
        $cantidad = $item["cantidad"];
        $precio = $item["precio"];

        mysqli_query($con, "INSERT INTO detalle_compra (id_compra, id_producto, cantidad, precio_unitario)
                VALUES ($id_compra, $id_producto, $cantidad, $precio);");
        $id_detalle = mysqli_insert_id($con);   // tiene que ir justo después del INSERT

        // 2. modificar el inventario de la tienda
        mysqli_query($con, "UPDATE productos SET cantidad_almacen = cantidad_almacen - $cantidad
                WHERE id_producto = $id_producto;");

        // 3. guardar cada unidad comprada en el acuario del usuario
        $tabla = "";
        if ($item["categoria"] == "Pez") {
            $tabla = "peces_usuario";
        } elseif ($item["categoria"] == "Sombrero") {
            $tabla = "sombreros_usuario";
        }
        if ($tabla != "") {
            for ($i = 0; $i < $cantidad; $i++) {
                mysqli_query($con, "INSERT INTO $tabla (id_usuario, id_producto, id_detalle)
                        VALUES ($id_usuario, $id_producto, $id_detalle);");
            }
        }
    }

    // 4. vaciar el carrito
    mysqli_query($con, "DELETE FROM carrito WHERE id_usuario = $id_usuario;");
}

mysqli_close($con);
header("Location: historial.php");
exit();
?>