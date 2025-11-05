<?php include("db.php"); ?>
<?php include("includes/header.php"); ?>

<h2>🛒 Lista de Productos</h2>

<?php
$sql = "
SELECT 
    p.id_producto,
    p.nombre,
    p.descripcion,
    p.precio,
    COALESCE(pr.descuento, 0) AS descuento,
    CASE
        WHEN pr.id_promocion IS NOT NULL 
             AND CURDATE() BETWEEN pr.fecha_inicio AND pr.fecha_fin 
             THEN ROUND(p.precio - (p.precio * pr.descuento / 100), 2)
        ELSE p.precio
    END AS precio_final,
    CASE
        WHEN pr.id_promocion IS NULL THEN 'Sin promoción'
        WHEN CURDATE() < pr.fecha_inicio THEN 'Futura'
        WHEN CURDATE() BETWEEN pr.fecha_inicio AND pr.fecha_fin THEN 'Activa'
        WHEN CURDATE() > pr.fecha_fin THEN 'Vencida'
        ELSE 'Desconocido'
    END AS estado_promocion
FROM productos p
LEFT JOIN producto_promocion pp ON p.id_producto = pp.id_producto
LEFT JOIN promociones pr ON pp.id_promocion = pr.id_promocion
ORDER BY p.id_producto;
";

$result = $conn->query($sql);

if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio Original</th>
                <th>Descuento (%)</th>
                <th>Precio Final</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php while($p = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $p['id_producto']; ?></td>
                <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                <td><?php echo htmlspecialchars($p['descripcion']); ?></td>
                <td>$<?php echo number_format($p['precio'], 2); ?></td>
                <td><?php echo ($p['descuento'] > 0) ? $p['descuento']."%" : "—"; ?></td>
                <td>
                    <?php if ($p['descuento'] > 0): ?>
                        <strong style="color:green;">$<?php echo number_format($p['precio_final'], 2); ?></strong>
                    <?php else: ?>
                        $<?php echo number_format($p['precio'], 2); ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?php
                        $estado = $p['estado_promocion'];
                        if ($estado == 'Activa') echo "<span style='color:green;'>🟢 $estado</span>";
                        elseif ($estado == 'Futura') echo "<span style='color:orange;'>🟡 $estado</span>";
                        elseif ($estado == 'Vencida') echo "<span style='color:red;'>🔴 $estado</span>";
                        else echo "<span style='color:gray;'>⚪ $estado</span>";
                    ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No hay productos registrados.</p>
<?php endif; ?>

<?php include("includes/footer.php"); ?>
