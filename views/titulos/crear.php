<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$datos = ['contrato' => '0'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $errores = $tituloModel->create($_POST);

    if (empty($errores)) {
        header('Location: index.php?msg=creado');
        exit;
    }
}

$editoriales = $tituloModel->getEditoriales();
$tipos = Titulo::TIPOS;

$modo = 'crear';
$base = '../../';
$tituloPagina = 'Nuevo título';
$menuActivo = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
