<?php
$nombre = readline("ingrese su nombre: ");
$edad = readline("ingrese su edad: ");
if ($edad < 18){
	echo "señor/a " . $nombre . " no puede votar, la edad minima es 18 años";
} else {
	echo "señor/a ".$nombre." si puede votar";
}
