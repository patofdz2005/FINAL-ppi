<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

include 'conexion.php';

$id_usuario = (int) $_SESSION["id_usuario"];
$id_pez = (int) ($_POST["id_pez"] ?? 0);
$id_sombrero = (int) ($_POST["id_sombrero"] ?? 0);
$accion = $_POST["accion"] ?? "";
$pos_x = max(0, min(100, (int) ($_POST["pos_x"] ?? 45)));
$pos_y = max(0, min(100, (int) ($_POST["pos_y"] ?? 25)));

$volver = "acuario.php?pez=$id_pez";

// el pez tiene que ser de este usuario
$resultado = mysqli_query($con, "SELECT id_pez_usuario FROM peces_usuario WHERE id_pez_usuario = $id_pez AND id_usuario = $id_usuario;");

if (mysqli_fetch_array($resultado)) {

    if ($accion == "equipar") {
        $resultado = mysqli_query($con, "SELECT id_sombrero_usuario FROM sombreros_usuario WHERE id_sombrero_usuario = $id_sombrero AND id_usuario = $id_usuario;");

        if (mysqli_fetch_array($resultado)) {
            mysqli_query($con, "UPDATE sombreros_usuario SET id_pez_usuario = NULL WHERE id_pez_usuario = $id_pez;");
            mysqli_query($con, "UPDATE sombreros_usuario SET id_pez_usuario = $id_pez WHERE id_sombrero_usuario = $id_sombrero;");
            mysqli_query($con, "UPDATE peces_usuario SET pos_x = $pos_x, pos_y = $pos_y WHERE id_pez_usuario = $id_pez;");
            $volver = "acuario.php?pez=$id_pez&sombrero=$id_sombrero";
        }

    } elseif ($accion == "mover") {
        mysqli_query($con, "UPDATE peces_usuario SET pos_x = $pos_x, pos_y = $pos_y WHERE id_pez_usuario = $id_pez;");
        mysqli_close($con);
        echo "ok";
        exit();

    } elseif ($accion == "quitar") {
        mysqli_query($con, "UPDATE sombreros_usuario SET id_pez_usuario = NULL WHERE id_pez_usuario = $id_pez;");
    }
}

mysqli_close($con);
header("Location: " . $volver);
exit();
?>