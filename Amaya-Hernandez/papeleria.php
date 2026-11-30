<?php
// Integrantes: Alejandro Amaya y Endri Hernandez

echo "=== INVENTARIO INICIAL ===\n\n";

$productos = [
    101 => ["nombre" => "Lápiz", "precio" => 1500, "stock" => 10],
    102 => ["nombre" => "Cuaderno", "precio" => 8000, "stock" => 6],
    103 => ["nombre" => "Borrador", "precio" => 1000, "stock" => 8],
    104 => ["nombre" => "Marcador", "precio" => 3500, "stock" => 4],
    105 => ["nombre" => "Regla", "precio" => 2500, "stock" => 5]
];


echo "1. Listado:\n";
foreach ($productos as $codigo => $prod) {
    echo "Código: $codigo | {$prod['nombre']} | Precio: {$prod['precio']} | Stock: {$prod['stock']}\n";
}

echo "\n2. Búsqueda:\n";
$codigoBuscado = 102; // variable para buscar 
if (isset($productos[$codigoBuscado])) {
    echo "Producto encontrado: {$productos[$codigoBuscado]['nombre']}\n";
}

echo "\n3. Código inexistente(prueba):\n";
$codigoBuscado = 999; // variable para probar inexiste
if (!isset($productos[$codigoBuscado])) {
    echo "El producto con código $codigoBuscado no existe.\n";
}

echo "\n4. Pocas existencias:\n";
foreach ($productos as $codigo => $prod) {
    if ($prod['stock'] < 5) {
        echo "{$prod['nombre']} tiene menos de 5 unidades (Stock: {$prod['stock']})\n";
    }
}

echo "\n5. Totales:\n";
$totalUnidades = 0;
$valorInventario = 0;
foreach ($productos as $prod) {
    $totalUnidades += $prod['stock'];
    $valorInventario += ($prod['precio'] * $prod['stock']);
}
echo "Unidades en total: $totalUnidades\n";
echo "Valor del inventario: $$valorInventario\n";

//cambios en el inventario
$productos[106] = ["nombre" => "Carpeta", "precio" => 3000, "stock" => 7];
$productos[104]["precio"] = 4000;
$productos[101]["stock"] += 5;
unset($productos[105]);

echo "\n\n=== INVENTARIO ACTUALIZADO ===\n\n";
foreach ($productos as $codigo => $prod) {
    echo "Código: $codigo | {$prod['nombre']} | Precio: {$prod['precio']} | Stock: {$prod['stock']}\n";
}


echo "\n--- COMPROBANTE DE VENTA ---\n";

$codigoVenta = 102; //codigo de la venta
$cantidadVenta = 2; //cantidad de la venta


if (!isset($productos[$codigoVenta])) {
    echo "Rechazo por producto inexistente. Inventario sin cambios.\n";

} elseif (!is_int($cantidadVenta) || $cantidadVenta <= 0) {
    echo "Rechazo por cantidad inválida.\n";

} elseif ($productos[$codigoVenta]["stock"] < $cantidadVenta) {
    echo "Rechazo por existencias insuficientes.\n";

} else {
    // Cálculo y descuento
    $total = $productos[$codigoVenta]["precio"] * $cantidadVenta;
    $productos[$codigoVenta]["stock"] -= $cantidadVenta;

    // Mostrar el comprobante
    echo "Producto: {$productos[$codigoVenta]['nombre']}\n";
    echo "Cantidad: $cantidadVenta\n";
    echo "Total: $$total\n";
    echo "Existencias restantes: {$productos[$codigoVenta]['stock']}\n";
}
?>