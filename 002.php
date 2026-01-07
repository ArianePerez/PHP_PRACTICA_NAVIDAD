<?php

// EJERCICIO 002: Simulador de un carrito de compras


// 1. Carrito de la compra:
$carrito = [
    ["producto" => "Portátil", "precio" => 1200, "cantidad" => 1],
    ["producto" => "Ratón", "precio" => 25, "cantidad" => 2],
    ["producto" => "Teclado", "precio" => 45, "cantidad" => 1],
];




// 2. Función muestra el nombre, precio unitario, cantidad y subtotal de cada producto:
foreach ($carrito as $item) {
    $subtotal = $item['precio'] * $item['cantidad'];
    echo "\n-----------------------\n";

    echo "Producto: " . $item['producto'] . "\n";
    echo "Precio unitario: " . $item['precio'] . "€\n";
    echo "Cantidad: " . $item['cantidad'] . "\n";
    echo "Subtotal: " . number_format($subtotal, 2) . "€\n";
}

echo "\n-----------------------\n";




// 3. Función que calcula el total general.
function calcularTotal($carrito) {
    $suma = 0;
    foreach ($carrito as $item) {
        $suma += $item['precio'] * $item['cantidad'];
    }
    return $suma;
}

$totalSinDescuento = calcularTotal($carrito);




// 4. Aplicar descuentos:

    // 4.1 Si el total > 1000 → 10% de descuento
$ahorro10 = ($totalSinDescuento > 1000) ? ($totalSinDescuento * 0.10) : 0;


    // 4.2 Si el total > 500 → 5% de descuento
$ahorro5 = ($totalSinDescuento > 500) ? ($totalSinDescuento * 0.05) : 0;


    // 4.3 Si no → sin descuento
$descuentoAplicadoFinal = 0;


if ($totalSinDescuento > 1000) {
    $descuentoAplicadoFinal = $ahorro10;
} elseif ($totalSinDescuento > 500) {
    $descuentoAplicadoFinal = $ahorro5;
} else {
    $descuentoAplicadoFinal = 0;
}

$cantidadDescontada = $descuentoAplicadoFinal;

$totalFinal = $totalSinDescuento - $cantidadDescontada;




// 5. Resultados finales:
echo "\n--- RESUMEN DE LA COMPRA ---\n";


    // 5.1 Total sin descuento
printf("\n %-5s %1.2f€\n", "Total a pagar sin descuento:", $totalSinDescuento);


    // 5.2 Descuento aplicado
printf("\n %-10s %1.2f€\n", "Descuento del 10%, si la compra es superior a 1000€:", -$ahorro10);

printf("\n %-10s %1.2f€\n", "Descuento del 5%, si la compra es superior a 500€:", -$ahorro5);


    // 5.3 Total final
printf("\n %-10s %1.2f€\n", "Total final a pagar:", $totalFinal);
?>