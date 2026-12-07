<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? ($_POST['id_titulo'] ?? '');
$titulo = $tituloModel->getById($id);

if ($titulo === null) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tituloModel->delete($id);
    header('Location: index.php?msg=eliminado');
    exit;
}

$totalVentas = $tituloModel->contarVentas($id);

$base = '../../';
$tituloPagina = 'Eliminar título';
$menuActivo = 'titulos';
require __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm border-danger">
    <div class="card-body">
        <h2 class="h5 text-danger">¿Seguro que deseas eliminar este título?</h2>
        <dl class="row mb-3">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($titulo['id_titulo']) ?></dd>
            <dt class="col-sm-3">Título</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($titulo['titulo']) ?></dd>
            <dt class="col-sm-3">Tipo</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($titulo['tipo']) ?></dd>
        </dl>

        <?php if ($totalVentas > 0): ?>
            <div class="alert alert-warning">
                Este título aparece en <strong><?= $totalVentas ?></strong> detalle(s) de venta.
                Si lo eliminas, esos registros quedarán sin título asociado.
            </div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($titulo['id_titulo']) ?>">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
