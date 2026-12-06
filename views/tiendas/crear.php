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

    <div class="mb-3">
        <label for="id_tienda">ID</label>
        <input type="text" name="id_tienda" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label for="nombre_tienda">Nombre</label>
        <input type="text" name="nombre_tienda" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label for="direcc_tienda">Dirección</label>
        <input type="text" name="direcc_tienda" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label for="ciudad">Ciudad</label>
        <input type="text" name="ciudad" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="estado">Estado</label>
        <input type="text" name="estado" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="pais">País</label>
        <input type="text" name="pais" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="cod_postal">Código Postal</label>
        <input type="text" name="cod_postal" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="terminos">Términos</label>
        <input type="text" name="terminos" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">
        Guardar
    </button>

</form>

<?php
require_once '../../includes/footer.php';
?>