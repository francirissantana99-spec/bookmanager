<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if ($tienda === null) {
    header('Location: index.php');
    exit;
}

$datos = $tienda;   // formulario precargado con los datos actuales
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $datos['id_tienda'] = $id;
    $errores = $tiendaModel->update($id, $_POST);

    if (empty($errores)) {
        header('Location: index.php?msg=actualizada');
        exit;
    }
}

$modo = 'editar';
$base = '../../';
$tituloPagina = 'Editar tienda';
$menuActivo = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
