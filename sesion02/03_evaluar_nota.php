<?php
// 03 - Evaluar nota

$nota = 4.7; 

echo "--- 03 - Evaluar Nota ---
";

if ($nota < 0) {
    echo "Error: La nota no puede ser menor a 0.
";
} elseif ($nota > 5) {
    echo "Error: La nota no puede ser mayor a 5.
";
} elseif ($nota > 4.5) {
    echo "Resultado: Excelente
";
} elseif ($nota >= 3.0) {
    echo "Resultado: Aprobado
";
} else {
    echo "Resultado: No aprobado
";
}

