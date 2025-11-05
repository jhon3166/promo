<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_promocion"])) {
    $id = $_POST["id_promocion"];

    $conn->query("DELETE FROM producto_promocion WHERE id_promocion = '$id'");
    $conn->query("DELETE FROM promociones WHERE id_promocion = '$id'");

    header("Location: promociones.php");
    exit;
} else {
    echo "⚠️ Solicitud inválida.";
}
?>
