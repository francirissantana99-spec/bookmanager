<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? '';
$titulo = $tituloModel->getById($id);

if ($titulo === null) {
    header('Location: index.php');
    exit;
}

$datos = $titulo;   // formulario precargado
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $datos['id_titulo'] = $id;
    $errores = $tituloModel->update($id, $_POST);

    if (empty($errores)) {
        header('Location: index.php?msg=actualizado');
        exit;
    }
}

$editoriales = $tituloModel->getEditoriales();
$tipos = Titulo::TIPOS;

$modo = 'editar';
$base = '../../';
$tituloPagina = 'Editar título';
$menuActivo = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
