<?php

require_once '../../config/database.php';
require_once '../../models/Titulo.php';
require_once '../../models/Publicador.php';

$database = new Database();
$db = $database->connect();

$titulo = new Titulo($db);
$publicador = new Publicador($db);

$id = $_GET['id'];

$registro = $titulo->getById($id);
$publicadores = $publicador->getAll();

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $titulo->update($id,$_POST);

    header("Location: index.php");
    exit;
}

require_once '../../includes/header.php';

?>

<h2>Editar Título</h2>

<form method="POST">

    <div class="mb-3">
        <label for="titulo">Título</label>

        <input
            type="text"
            name="titulo"
            value="<?= $registro['titulo']; ?>"
            class="form-control"
        >

    </div>

    <div class="mb-3">
        <label for="tipo">Tipo</label>

        <input
            type="text"
            name="tipo"
            value="<?= $registro['tipo']; ?>"
            class="form-control"
        >

    </div>

    <div class="mb-3">

        <label for="id_pub">Publicador</label>

        <select name="id_pub" class="form-select">

        <?php foreach($publicadores as $pub): ?>

            <option
                value="<?= $pub['id_pub']; ?>"
                <?= ($registro['id_pub'] == $pub['id_pub']) ? 'selected' : ''; ?>
            >
                <?= $pub['nombre_pub']; ?>
            </option>

        <?php endforeach; ?>

        </select>

    </div>

    <div class="mb-3">
        <label for="precio">Precio</label>

        <input
            type="number"
            step="0.01"
            name="precio"
            value="<?= $registro['precio']; ?>"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label for="avance">Avance</label>

        <input
            type="number"
            name="avance"
            value="<?= $registro['avance']; ?>"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label for="total_ventas">Total Ventas</label>

        <input
            type="number"
            name="total_ventas"
            value="<?= $registro['total_ventas']; ?>"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label for="notas">Notas</label>

        <textarea
            name="notas"
            class="form-control"
        ><?= $registro['notas']; ?></textarea>

    </div>

    <div class="mb-3">
        <label for="fecha_pub">Fecha Publicación</label>

        <input
            type="date"
            name="fecha_pub"
            value="<?= date('Y-m-d', strtotime($registro['fecha_pub'])); ?>"
            class="form-control"
        >
    </div>

    <div class="mb-3">

        <label for="contrato">Contrato</label>

        <select
            name="contrato"
            class="form-select"
        >
            <option value="1" <?= $registro['contrato'] == 1 ? 'selected' : ''; ?>>
                Sí
            </option>

            <option value="0" <?= $registro['contrato'] == 0 ? 'selected' : ''; ?>>
                No
            </option>
        </select>

    </div>

    <button type="submit" class="btn btn-primary">
        Actualizar
    </button>

</form>

<?php require_once '../../includes/footer.php'; ?>