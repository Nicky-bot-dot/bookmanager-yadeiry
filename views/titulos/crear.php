<?php

require_once '../../config/database.php';
require_once '../../models/Titulo.php';
require_once '../../models/Publicador.php';

$database = new Database();
$db = $database->connect();

$titulo = new Titulo($db);
$publicador = new Publicador($db);

$publicadores = $publicador->getAll();

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $titulo->create($_POST);

    header("Location: index.php");
    exit;
}

require_once '../../includes/header.php';

?>

<h2>Nuevo Título</h2>

<form method="POST">

    <div class="mb-3">
        <label for="id_titulo">ID Título</label>
        <input type="text" name="id_titulo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="titulo">Título</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="tipo">Tipo</label>
        <input type="text" name="tipo" class="form-control">
    </div>

    <div class="mb-3">
        <label for="id_pub">Publicador</label>

        <select name="id_pub" class="form-select">

            <?php foreach($publicadores as $pub): ?>

            <option value="<?= $pub['id_pub']; ?>">
                <?= $pub['nombre_pub']; ?>
            </option>

            <?php endforeach; ?>

        </select>

    </div>

    <div class="mb-3">
        <label for="precio">Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control">
    </div>

    <div class="mb-3">
        <label for="avance">Avance</label>
        <input type="number" name="avance" class="form-control">
    </div>

    <div class="mb-3">
        <label for="total_ventas">Total Ventas</label>
        <input type="number" name="total_ventas" class="form-control">
    </div>

    <div class="mb-3">
        <label for="notas">Notas</label>
        <textarea name="notas" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label for="fecha_pub">Fecha Publicación</label>
        <input type="date" name="fecha_pub" class="form-control">
    </div>

    <div class="mb-3">
        <label for="contrato">Contrato</label>

        <select name="contrato" class="form-select">
            <option value="1">Sí</option>
            <option value="0">No</option>
        </select>

    </div>

    <button type="submit" class="btn btn-success">
        Guardar
    </button>

</form>

<?php require_once '../../includes/footer.php'; ?>