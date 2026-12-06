<?php

require_once '../../config/database.php';
require_once '../../models/Tienda.php';

$database = new Database();
$db = $database->connect();

$tienda = new Tienda($db);

$id = $_GET['id'];

$tienda->delete($id);

header("Location: index.php");
exit;