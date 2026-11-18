<?php
// 04 - Descuento de compra

$subtotal = 120000; 
$descuento = 0;

echo "--- 04 - Descuento de Compra ---
";

if ($subtotal > 100000) {
    $descuento = $subtotal * 0.10;
}

$total = $subtotal - $descuento;

echo "Subtotal: " . $subtotal . "
";
echo "Descuento: " . $descuento . "
";
echo "Total a pagar: " . $total . "
";

