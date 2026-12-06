<?php

require_once '../../config/database.php';
require_once '../../models/Tienda.php';
require_once '../../includes/header.php';

$database = new Database();
$db = $database->connect();

$tienda = new Tienda($db);

$tiendas = $tienda->getAll();

?>

<div class="d-flex justify-content-between mb-3">
    <h2>Listado de Tiendas</h2>

    <a href="crear.php" class="btn btn-success">Nueva Tienda</a>
</div>



<table class="table table-dark table-hover table-striped">

<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Ciudad</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php foreach($tiendas as $fila): ?>

<tr>

    <td><?= $fila['id_tienda']; ?></td>
    <td><?= $fila['nombre_tienda']; ?></td>
    <td><?= $fila['ciudad']; ?></td>
    <td><?= $fila['estado']; ?></td>

    <td>

        <a href="editar.php?id=<?= $fila['id_tienda']; ?>" class="btn btn-warning btn-sm">
            Editar
        </a>

        |

        <a href="eliminar.php?id=<?= $fila['id_tienda']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este registro?')">
            Eliminar
        </a>

    </td>

</tr>

<?php endforeach; ?>



</table>

<?php
require_once '../../includes/footer.php';
?>