<?php include("db.php"); ?>
<?php include("includes/header.php"); ?>

<h2>🎁 Crear y Aplicar Promoción</h2>

<?php
// Función para calcular días hábiles
function diasHabiles($inicio, $fin) {
    $inicio = new DateTime($inicio);
    $fin = new DateTime($fin);
    $diasHabiles = 0;

    while ($inicio <= $fin) {
        if ($inicio->format('N') < 6) $diasHabiles++;
        $inicio->modify('+1 day');
    }
    return $diasHabiles;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"]);
    $descuento = floatval($_POST["descuento"]);
    $fecha_inicio = $_POST["fecha_inicio"];
    $fecha_fin = $_POST["fecha_fin"];
    $productos = isset($_POST["productos"]) ? $_POST["productos"] : [];

    $hoy = date("Y-m-d");

    if (empty($nombre)) {
        echo "<div class='alerta'>⚠️ El nombre de la promoción es obligatorio.</div>";
    } elseif ($descuento <= 0 || $descuento > 100) {
        echo "<div class='alerta'>⚠️ El descuento debe estar entre 1% y 100%.</div>";
    } elseif ($fecha_inicio < $hoy) {
        echo "<div class='alerta'>⚠️ La fecha de inicio no puede ser anterior a hoy.</div>";
    } elseif ($fecha_fin < $fecha_inicio) {
        echo "<div class='alerta'>⚠️ La fecha de fin no puede ser anterior a la fecha de inicio.</div>";
    } elseif (diasHabiles($fecha_inicio, $fecha_fin) > 30) {
        echo "<div class='alerta'>⚠️ La promoción no puede durar más de 30 días hábiles.</div>";
    } elseif (empty($productos)) {
        echo "<div class='alerta'>⚠️ Debes seleccionar al menos un producto.</div>";
    } else {
        $sql = "INSERT INTO promociones (nombre, descuento, fecha_inicio, fecha_fin)
                VALUES ('$nombre', '$descuento', '$fecha_inicio', '$fecha_fin')";
        if ($conn->query($sql)) {
            $id_promocion = $conn->insert_id;
            foreach ($productos as $pid) {
                $conn->query("INSERT IGNORE INTO producto_promocion (id_producto, id_promocion)
                              VALUES ('$pid', '$id_promocion')");
            }
            echo "<div class='exito'>✅ Promoción creada y aplicada correctamente.</div>";
        } else {
            echo "<div class='error'>❌ Error al crear promoción: " . $conn->error . "</div>";
        }
    }
}
?>

<form method="POST" class="formulario">
  <label>Nombre de la Promoción:</label>
  <input type="text" name="nombre" required>
<h3>Ingrese Un Descuento Entre 1 A 100%</h3>
  <label>Descuento(%):</label>
  <input type="number" name="descuento" min="1" max="100" required>
<h3>c:\Users\acer\Downloads\organizer_calendar_clock_pencil_10047.ico La Fecha NO Puede Durar Mas De 30 Dias-Habiles</h3>
  <label>Fecha de inicio:</label>
  <input type="date" name="fecha_inicio" required>

  <label>Fecha de fin:</label>
  <input type="date" name="fecha_fin" required>

  <h3>Seleccione los productos para aplicar la promoción:</h3>
  <?php
  $productos = $conn->query("SELECT id_producto, nombre FROM productos ORDER BY id_producto");
  while ($p = $productos->fetch_assoc()) {
      echo "<label><input type='checkbox' name='productos[]' value='{$p['id_producto']}'> {$p['nombre']}</label><br>";
  }
  ?>

  <br><button type="submit" class="btn-guardar">💾 Guardar y Aplicar</button>
</form>

<?php include("includes/footer.php"); ?>
