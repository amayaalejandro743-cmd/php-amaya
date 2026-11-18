<?php
// 01 - Calculadora ampliada

$num1 = 10;
$num2 = 2; 

echo "--- 01 - Calculadora Ampliada ---
";

$suma = $num1 + $num2;
echo "Suma: " . $suma . "
";

$resta = $num1 - $num2;
echo "Resta: " . $resta . "
";

$multiplicacion = $num1 * $num2;
echo "Multiplicacion: " . $multiplicacion . "
";

if ($num2 == 0) {
    echo "Division: Error (No se puede dividir entre cero)
";
    echo "Modulo: Error (No se puede dividir entre cero)
";
} else {
    $division = $num1 / $num2;
    echo "Division: " . $division . "
";
    
    $modulo = $num1 % $num2;
    echo "Modulo: " . $modulo . "
";
}

$potencia = $num1 ** $num2;
echo "Potencia: " . $potencia . "
";

