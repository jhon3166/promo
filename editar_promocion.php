<?php include("db.php"); ?>
<?php include("includes/header.php"); ?>

<h2>✏️ Editar Promoción</h2>

<?php
function diasHabiles($inicio, $fin) {
    $inicio = new DateTime($inicio);
    $fin = new DateTime($fin);
    $dias = 0;
    while ($inicio <= $fin) {
        if ($inicio->format('N') < 6) $dias++;
        $inicio->modify('+1 day');
    }
    return $dias;
}

$id = $_GET["id"] ?? null;
if (!$id) {
    echo "<div class='alerta'>⚠️ ID de promoción inválido.</div>";
    include("includes/footer.php");
    exit;
}

$result = $conn->query("SELECT * FROM promociones WHERE id_promocion='$id'");
$promo = $result->fetch_assoc();

if (!$promo) {
    echo "<div class='alerta'>⚠️ Promoción no encontrada.</div>";
    include("includes/footer.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"]);
    $descuento = floatval($_POST["descuento"]);
    $inicio = $_POST["fecha_inicio"];
    $fin = $_POST["fecha_fin"];
    $hoy = date("Y-m-d");

    if (empty($nombre)) echo "<div class='alerta'>⚠️ El nombre es obligatorio.</div>";
    elseif ($descuento <= 0 || $descuento > 100) echo "<div class='alerta'>⚠️ El descuento debe estar entre 1% y 100%.</div>";
    elseif ($inicio < $hoy) echo "<div class='alerta'>⚠️ La fecha de inicio no puede ser anterior a hoy.</div>";
    elseif ($fin < $inicio) echo "<div class='alerta'>⚠️ La fecha fin no puede ser anterior al inicio.</div>";
    elseif (diasHabiles($inicio, $fin) > 30) echo "<div class='alerta'>⚠️ No puede durar más de 30 días hábiles.</div>";
    else {
        $conn->query("UPDATE promociones SET nombre='$nombre', descuento='$descuento', fecha_inicio='$inicio', fecha_fin='$fin' WHERE id_promocion='$id'");
        echo "<div class='exito'>✅ Promoción actualizada correctamente.</div>";
        echo "<a href='promociones.php' class='btn-volver'>⬅ Volver</a>";
        include("includes/footer.php");
        exit;
    }
}
?>

<form method="POST" class="formulario">
  <label>Nombre de la Promoción:</label>
  <input type="text" name="nombre" value="<?php echo $promo['nombre']; ?>" required>

  <label>Descuento (%):</label>
  <input type="number" name="descuento" min="1" max="100" value="<?php echo $promo['descuento']; ?>" required>

  <label>Fecha de inicio:</label>
  <input type="date" name="fecha_inicio" value="<?php echo $promo['fecha_inicio']; ?>" required>

  <label>Fecha de fin:</label>
  <input type="date" name="fecha_fin" value="<?php echo $promo['fecha_fin']; ?>" required>

  <button type="submit" class="btn-guardar">💾 Guardar Cambios</button>
  <a href="promociones.php" class="btn-cancelar">Cancelar</a>
</form>

<?php include("includes/footer.php"); ?>
