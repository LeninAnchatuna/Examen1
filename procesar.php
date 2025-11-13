<?php
$cedula = $_POST['cedula'];
$nombres = $_POST['nombres'];
$fecha = $_POST['fecha'];

// Función para procesar el producto (formato: "precio|nombre")
function procesar_producto($valor, $cantidad) {
    if (empty($valor)) {
        return null;
    }
    $partes = explode('|', $valor);
    $precio = floatval($partes[0]);
    $nombre = isset($partes[1]) ? $partes[1] : 'Producto desconocido';
    $cantidad_int = intval($cantidad);
    
    return [
        'nombre' => $nombre,
        'precio' => $precio,
        'cantidad' => $cantidad_int,
        'total' => $precio * $cantidad_int
    ];
}

$productos = [];
for ($i = 1; $i <= 3; $i++) {
    $producto = procesar_producto($_POST['producto' . $i], $_POST['cantidad' . $i]);
    if ($producto !== null) {
        $productos[] = $producto;
    }
}

$total_general = 0;
foreach ($productos as $p) {
    $total_general += $p['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Factura</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <div class="factura">
    <h2>Factura</h2>

    <p><b>Cédula:</b> <?php echo htmlspecialchars($cedula); ?></p>
    <p><b>Apellidos y nombres:</b> <?php echo htmlspecialchars($nombres); ?></p>
    <p><b>Fecha de compra:</b> <?php echo htmlspecialchars($fecha); ?></p>

    <h3>Pedido:</h3>
    <table>
      <tr><th>Producto</th><th>Cantidad</th><th>Total</th></tr>
      <?php foreach ($productos as $p): ?>
        <tr>
          <td><?php echo htmlspecialchars($p['nombre']); ?></td>
          <td><?php echo htmlspecialchars($p['cantidad']); ?></td>
          <td><?php echo number_format($p['total'], 2); ?></td>
        </tr>
      <?php endforeach; ?>
    </table>

    <h3>Total a pagar: $<?php echo number_format($total_general, 2); ?></h3>
  </div>
</body>
</html>

