<?php

require_once 'config/database.php';

$database = new Database();
$db = $database->connect();

$tiendas = $db->query("SELECT COUNT(*) FROM tiendas")->fetchColumn();

$titulos = $db->query("SELECT COUNT(*) FROM titulos")->fetchColumn();

$autores = $db->query("SELECT COUNT(*) FROM autores")->fetchColumn();

$publicadores = $db->query("SELECT COUNT(*) FROM publicadores")->fetchColumn();

require_once 'includes/header.php';

?>

<h1 class="mb-4">Dashboard BookManager</h1>

<div class="row">

    <div class="col-md-3">
        <div class="card bg-primary text-white mb-3">
            <div class="card-body">
                <i class="bi bi-shop"></i>
                <h5>Tiendas</h5>
                <h2><?= $tiendas ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white mb-3">
            <div class="card-body">
                <i class="bi bi-book"></i>
                <h5>Títulos</h5>
                <h2><?= $titulos ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark mb-3">
            <div class="card-body">
                <i class="bi bi-person-badge"></i>
                <h5>Autores</h5>
                <h2><?= $autores ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white mb-3">
            <div class="card-body">
                <i class="bi bi-building"></i>
                <h5>Publicadores</h5>
                <h2><?= $publicadores ?></h2>
            </div>
        </div>
    </div>

</div>

<div class="card mt-4">

    <div class="card-body">

        <h4>Bienvenido a BookManager</h4>

        <p>
            Sistema de gestión de librerías
            desarrollado con PHP, PDO,
            MySQL y Bootstrap.
        </p>

    </div>

</div>


<?php require_once 'includes/footer.php'; ?>