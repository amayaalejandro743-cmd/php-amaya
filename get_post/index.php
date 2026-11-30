
    <h1>Validar si es apto para votar</h1>

    <form action="index.php" method="GET">

        Nombre:
        <input type="text" name="nombre" required>

        <br><br>

        Edad:
        <input type="number" name="edad" required>

        <br><br>

        <input type="submit" value="Validar">

    </form>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['nombre']) && isset($_GET['edad'])) {
        include("validar.php");
    }

    ?>

