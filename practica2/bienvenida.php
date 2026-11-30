<?php
session_start();

if (!isset($_SESSION["nombre"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["salir"])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

echo "<h1>hola, " . htmlspecialchars($_SESSION["nombre"]) . " bienvenido a ADSO</h1>";
echo '<form method="POST" action="bienvenida.php">';
echo '<button type="submit" name="salir">Cerrar sesión</button>';
echo '</form>';
