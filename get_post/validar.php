<?php

$nombre = $_GET['nombre'];
$edad = $_GET['edad'];

echo "<h1>$nombre</h1>";

if ($edad >= 18) {
    echo "<p>Usted es apto para votar</p>";
} else {
    echo "<p>Usted no es apto para votar</p>";
}

?>