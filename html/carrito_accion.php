<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

include 'conexion.php';

$id_usuario = (int) $_SESSION["id_usuario"];
$id_producto = (int) $_POST["id_producto"];
$accion = $_POST["accion"];

// cuántos hay en existencia y cuántos lleva ya el usuario
$resultado = mysqli_query($con, "SELECT cantidad_almacen FROM productos WHERE id_producto = $id_producto;");
$existencia = (int) mysqli_fetch_array($resultado)["cantidad_almacen"];

$resultado = mysqli_query($con, "SELECT cantidad FROM carrito WHERE id_usuario = $id_usuario AND id_producto = $id_producto;");
$fila = mysqli_fetch_array($resultado);

if ($accion == "agregar") {
    if (!$fila && $existencia > 0) {
        mysqli_query($con, "INSERT INTO carrito (id_usuario, id_producto, cantidad) VALUES ($id_usuario, $id_producto, 1);");
    } elseif ($fila && $fila["cantidad"] < $existencia) {
        mysqli_query($con, "UPDATE carrito SET cantidad = cantidad + 1 WHERE id_usuario = $id_usuario AND id_producto = $id_producto;");
    }
} elseif ($accion == "actualizar") {
    $nueva = min((int) $_POST["cantidad"], $existencia);
    if ($nueva < 1) {
        mysqli_query($con, "DELETE FROM carrito WHERE id_usuario = $id_usuario AND id_producto = $id_producto;");
    } else {
        mysqli_query($con, "UPDATE carrito SET cantidad = $nueva WHERE id_usuario = $id_usuario AND id_producto = $id_producto;");
    }
} elseif ($accion == "quitar") {
    mysqli_query($con, "DELETE FROM carrito WHERE id_usuario = $id_usuario AND id_producto = $id_producto;");
}

mysqli_close($con);

// regresar a la página donde estabamos 
$volver = $_SERVER["HTTP_REFERER"] ?? "catalogo.php";
if ($accion == "agregar") {
    $volver = $volver . "#prod-" . $id_producto;
}
header("Location: " . $volver);
exit();
?>