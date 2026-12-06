<?php

require_once '../../config/database.php';
require_once '../../models/Tienda.php';
require_once '../../includes/header.php';

$database = new Database();
$db = $database->connect();

$tienda = new Tienda($db);

$id = $_GET['id'];

$registro = $tienda->getById($id);

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $tienda->update($id,$_POST);

    header("Location: index.php");
    exit;
}
?>

<form method="POST">

    <input
        type="text"
        name="nombre_tienda"
        value="<?= $registro['nombre_tienda']; ?>"
    ><br>

    <input
        type="text"
        name="direcc_tienda"
        value="<?= $registro['direcc_tienda']; ?>"
    ><br>

    <input
        type="text"
        name="ciudad"
        value="<?= $registro['ciudad']; ?>"
    ><br>

    <input
        type="text"
        name="estado"
        value="<?= $registro['estado']; ?>"
    ><br>

    <input
        type="text"
        name="pais"
        value="<?= $registro['pais']; ?>"
    ><br>

    <input
        type="text"
        name="cod_postal"
        value="<?= $registro['cod_postal']; ?>"
    ><br>

    <input
        type="text"
        name="terminos"
        value="<?= $registro['terminos']; ?>"
    ><br>

    <button type="submit">
        Actualizar
    </button>

</form>

<?php
require_once '../../includes/footer.php';
?>