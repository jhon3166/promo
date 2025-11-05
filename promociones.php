<?php include("db.php"); ?>
<?php include("includes/header.php"); ?>

<h2>🎯 Lista de Promociones</h2>

<?php
$sql = "
SELECT pr.*, 
       GROUP_CONCAT(p.nombre SEPARATOR ', ') AS productos
FROM promociones pr
LEFT JOIN producto_promocion pp ON pr.id_promocion = pp.id_promocion
LEFT JOIN productos p ON pp.id_producto = p.id_producto
GROUP BY pr.id_promocion
ORDER BY pr.fecha_inicio DESC;
";
$result = $conn->query($sql);

$hoy = date("Y-m-d");

if ($result->num_rows > 0): ?>
    <table class="tabla-promociones">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descuento (%)</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Estado</th>
                <th>Productos Asociados</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while($pr = $result->fetch_assoc()): 
            $estado = '';
            if ($pr['fecha_inicio'] > $hoy) $estado = 'Futura';
            elseif ($pr['fecha_fin'] < $hoy) $estado = 'Vencida';
            else $estado = 'Activa';
        ?>
            <tr>
                <td><?php echo $pr['id_promocion']; ?></td>
                <td><?php echo htmlspecialchars($pr['nombre']); ?></td>
                <td><?php echo $pr['descuento']; ?>%</td>
                <td><?php echo $pr['fecha_inicio']; ?></td>
                <td><?php echo $pr['fecha_fin']; ?></td>
                <td>
                    <?php
                        if ($estado == 'Activa') echo "<span class='estado estado-activa'>🟢 Activa</span>";
                        elseif ($estado == 'Futura') echo "<span class='estado estado-futura'>🟡 Futura</span>";
                        elseif ($estado == 'Vencida') echo "<span class='estado estado-vencida'>🔴 Vencida</span>";
                    ?>
                </td>
                <td>
                    <?php echo $pr['productos'] ? $pr['productos'] : "<span style='color:gray;'>(Sin productos)</span>"; ?>
                </td>
                <td class="acciones">
                    <a href="editar_promocion.php?id=<?php echo $pr['id_promocion']; ?>" class="btn-editar">✏️ Editar</a>
                    <form method="post" action="eliminar_promocion.php" style="display:inline;">
                        <input type="hidden" name="id_promocion" value="<?php echo $pr['id_promocion']; ?>">
                        <button type="submit" class="btn-eliminar" onclick="return confirm('¿Eliminar promoción?')">🗑️ Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No hay promociones registradas.</p>
<?php endif; ?>

<?php include("includes/footer.php"); ?>
