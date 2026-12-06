<?php

require_once '../../config/database.php';
require_once '../../models/Tienda.php';
require_once '../../includes/header.php';

$database = new Database();
$db = $database->connect();

$tienda = new Tienda($db);

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $tienda->create($_POST);

    header("Location: index.php");
    exit;
}

?>

<form method="POST">

    <input type="text" name="id_tienda" placeholder="ID" required><br>

    <input type="text" name="nombre_tienda" placeholder="Nombre" required><br>

    <input type="text" name="direcc_tienda" placeholder="Dirección" required><br>

    <input type="text" name="ciudad" placeholder="Ciudad" required><br>

    <input type="text" name="estado" placeholder="Estado" required><br>

    <input type="text" name="pais" placeholder="País" required><br>

    <input type="text" name="cod_postal" placeholder="Código Postal" required><br>

    <input type="text" name="terminos" placeholder="Términos" required><br>

    <button type="submit">
        Guardar
    </button>

</form>

<?php
require_once '../../includes/footer.php';
?>