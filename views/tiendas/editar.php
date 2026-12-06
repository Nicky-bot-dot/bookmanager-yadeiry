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

    <div class="mb-3">
        <label for="nombre_tienda">Nombre</label>
        <input
        type="text"
        name="nombre_tienda"
        value="<?= $registro['nombre_tienda']; ?>"
        class="form-control"
        >
    </div>
    

    <div class="mb-3">
        <label for="direcc_tienda">Dirección</label>
        <input
        type="text"
        name="direcc_tienda"
        value="<?= $registro['direcc_tienda']; ?>"
        class="form-control"
        >
    </div>
    
    <div class="mb-3">
        <label for="ciudad">Ciudad</label>
        <input
        type="text"
        name="ciudad"
        value="<?= $registro['ciudad']; ?>"
        class="form-control"
        >
    </div>

    <div class="mb-3">
        <label for="estado">Estado</label>
        <input
        type="text"
        name="estado"
        value="<?= $registro['estado']; ?>"
        class="form-control"
        >
    </div>
    
    <div class="mb-3">
        <label for="pais">País</label>
        <input
        type="text"
        name="pais"
        value="<?= $registro['pais']; ?>"
        class="form-control"
        >
    </div>
    
    <div class="mb-3">
        <label for="cod_postal">Código Postal</label>
        <input
        type="text"
        name="cod_postal"
        value="<?= $registro['cod_postal']; ?>"
        class="form-control"
        >
    </div>

    <div class="mb-3">
        <label for="terminos">Términos</label>
        <input
        type="text"
        name="terminos"
        value="<?= $registro['terminos']; ?>"
        class="form-control"
        >
    </div>

    <button type="submit" class="btn btn-primary">
        Actualizar
    </button>

</form>

<?php
require_once '../../includes/footer.php';
?>