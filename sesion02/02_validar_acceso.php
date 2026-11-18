<?php
// 02 - Validar acceso

$edad = 20; 
$registrado = true; 

echo "--- 02 - Validar Acceso ---
";

if ($edad >= 18) {
    if ($registrado == true) {
        echo "Acceso concedido. Bienvenido.
";
    } else {
        echo "Acceso denegado. No estas registrado.
";
    }
} else {
    echo "Acceso denegado. Eres menor de edad.
";
}

