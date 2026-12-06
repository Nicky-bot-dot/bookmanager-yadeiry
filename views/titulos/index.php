<?php

require_once '../../config/database.php';
require_once '../../models/Titulo.php';
require_once '../../includes/header.php';

$database = new Database();
$db = $database->connect();

$titulo = new Titulo($db);
$titulos = $titulo->getAll();

?>

<div class="d-flex justify-content-between mb-3">
    <h2>Gestión de Títulos</h2>

    <a href="crear.php" class="btn btn-success">
        Nuevo Título
    </a>
</div>

<table class="table table-dark table-hover table-bordered">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Tipo</th>
            <th>Publicador</th>
            <th>Precio</th>
            <th>Contrato</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach($titulos as $fila): ?>

        <tr>

            <td><?= $fila['id_titulo']; ?></td>

            <td><?= $fila['titulo']; ?></td>

            <td><?= $fila['tipo']; ?></td>

            <td><?= $fila['nombre_pub']; ?></td>

            <td><?= $fila['precio']; ?></td>

            <td><?= $fila['contrato']; ?></td>

            <td>

                <a
                    href="editar.php?id=<?= $fila['id_titulo']; ?>"
                    class="btn btn-warning btn-sm"
                >
                    Editar
                </a>

                <a
                    href="eliminar.php?id=<?= $fila['id_titulo']; ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('¿Eliminar este registro?')"
                >
                    Eliminar
                </a>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

<?php require_once '../../includes/footer.php'; ?>