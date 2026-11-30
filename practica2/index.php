<?php
session_start();
echo "<h1> Login ADSO </h1>";
require_once "usuarios.php";

if (!isset($_SESSION["intentos"])) $_SESSION["intentos"] = 0;
if (!isset($_SESSION["bloqueado_hasta"])) $_SESSION["bloqueado_hasta"] = 0;
if (!isset($_SESSION["ciclos_bloqueo"])) $_SESSION["ciclos_bloqueo"] = 0;

$mensaje = "";
$ahora = time();
$bloqueado = ($ahora < $_SESSION["bloqueado_hasta"]);

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$bloqueado) {
    $usuario = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";
    $encontrado = null;

    foreach ($usuarios as $persona) {
        if ($persona["usuario"] === $usuario && $persona["password"] === $password) {
            $encontrado = $persona;
            break;
        }
    }

    if ($encontrado !== null) {
        $_SESSION["intentos"] = 0;
        $_SESSION["bloqueado_hasta"] = 0;
        $_SESSION["ciclos_bloqueo"] = 0;
        $_SESSION["nombre"] = $encontrado["nombre"];
        header("Location: bienvenida.php");
        exit;
    } else {
        $_SESSION["intentos"]++;
        if ($_SESSION["intentos"] >= 3) {
            $_SESSION["ciclos_bloqueo"]++;
            $segundos = ($_SESSION["ciclos_bloqueo"] === 1) ? 30 : 60;
            $_SESSION["bloqueado_hasta"] = time() + $segundos;
            $_SESSION["intentos"] = 0;
            $bloqueado = true;
            $mensaje = "Fallaste 3 veces. Espera $segundos segundos.";
        } else {
            $restantes = 3 - $_SESSION["intentos"];
            $mensaje = "Datos incorrectos. Te quedan $restantes intento(s).";
        }
    }
}

if ($bloqueado) {
    $restante = $_SESSION["bloqueado_hasta"] - time();
    echo "<p>Bloqueado. Espera $restante segundo(s) y recarga la página.</p>";
} else {
    if ($mensaje !== "") {
        echo "<p>$mensaje</p>";
    }
    echo '<form method="POST" action="index.php">';
    echo 'Usuario: <input type="text" name="usuario" required><br><br>';
    echo 'Contraseña: <input type="password" name="password" required><br><br>';
    echo '<button type="submit">Ingresar</button>';
    echo '</form>';
}