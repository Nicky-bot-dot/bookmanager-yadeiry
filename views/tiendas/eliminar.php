<?php

require_once '../../config/database.php';
require_once '../../models/Tienda.php';
require_once '../../includes/header.php';

$database = new Database();
$db = $database->connect();

$tienda = new Tienda($db);

$id = $_GET['id'];

$tienda->delete($id);

header("Location: index.php");
exit;

<?php
require_once '../../includes/footer.php';
?>