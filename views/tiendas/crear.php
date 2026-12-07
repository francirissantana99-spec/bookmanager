<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$datos = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $errores = $tiendaModel->create($_POST);

    if (empty($errores)) {
        header('Location: index.php?msg=creada');
        exit;
    }
}

$modo = 'crear';
$base = '../../';
$tituloPagina = 'Nueva tienda';
$menuActivo = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
