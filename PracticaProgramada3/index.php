<?php
$transacciones = [];

function registrarTransaccion($id, $descripcion, $monto) {
    global $transacciones;
    
    array_push($transacciones, [
        "id" => $id,
        "descripcion" => $descripcion,
        "monto" => $monto
    ]);
}

function generarEstadoDeCuenta() {
    global $transacciones;
    
    $montoTotalContado = 0;
    $detalleTexto = "ESTADO DE CUENTA DE TARJETA DE CREDITO\n\n";
    $detalleTexto .= "Detalle de Transacciones:\n";
    
    foreach ($transacciones as $t) {
        $montoTotalContado += $t['monto'];
        $detalleTexto .= "ID: " . $t['id'] . " | " . $t['descripcion'] . " | Monto: $" . number_format($t['monto'], 2) . "\n";
    }
    
    $interes = $montoTotalContado * 0.026;
    $cashBack = $montoTotalContado * 0.001;
    $montoFinalPagar = ($montoTotalContado + $interes) - $cashBack;
    
    $detalleTexto .= "\n----------------------------------------\n";
    $detalleTexto .= "Monto Total de Contado: $" . number_format($montoTotalContado, 2) . "\n";
    $detalleTexto .= "Interes aplicado (2.6%): $" . number_format($interes, 2) . "\n";
    $detalleTexto .= "Cash Back aplicado (0.1%): $" . number_format($cashBack, 2) . "\n";
    $detalleTexto .= "Monto Final a Pagar: $" . number_format($montoFinalPagar, 2) . "\n";
    
    file_put_contents("estado_cuenta.txt", $detalleTexto);
    
    echo "<h1>Estado de Cuenta de Tarjeta de Credito</h1>";
    echo "<h3>Transacciones Registradas:</h3>";
    echo "<ul>";
    foreach ($transacciones as $t) {
        echo "<li><strong>ID:</strong> {$t['id']} - {$t['descripcion']} - <strong>Monto:</strong> $" . number_format($t['monto'], 2) . "</li>";
    }
    echo "</ul>";
    
    echo "<hr>";
    echo "<p><strong>Monto Total de Contado:</strong> $" . number_format($montoTotalContado, 2) . "</p>";
    echo "<p><strong>Monto con Interes (2.6%):</strong> $" . number_format($interes, 2) . "</p>";
    echo "<p><strong>Cash Back (0.1%):</strong> $" . number_format($cashBack, 2) . "</p>";
    echo "<h2>Monto Final a Pagar: $" . number_format($montoFinalPagar, 2) . "</h2>";
    echo "<p><em>(Se ha generado exitosamente el archivo 'estado_cuenta.txt' en el servidor).</em></p>";
}

registrarTransaccion(1, "Supermercado", 150.50);
registrarTransaccion(2, "Gasolina", 45.00);
registrarTransaccion(3, "Restaurante", 35.25);
registrarTransaccion(4, "Farmacia", 20.00);

generarEstadoDeCuenta();
?>