<?php

require_once '../../config/database.php';
require_once '../../models/Titulo.php';

$database = new Database();
$db = $database->connect();

$titulo = new Titulo($db);

$id = $_GET['id'];

$titulo->delete($id);

header("Location: index.php");
exit;