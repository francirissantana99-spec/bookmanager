<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? ($_POST['id_tienda'] ?? '');
$tienda = $tiendaModel->getById($id);

if ($tienda === null) {
    header('Location: index.php');
    exit;
}

// Ejecución: solo cuando el usuario confirma (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tiendaModel->delete($id);
    header('Location: index.php?msg=eliminada');
    exit;
}

$totalVentas = $tiendaModel->contarVentas($id);

$base = '../../';
$tituloPagina = 'Eliminar tienda';
$menuActivo = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<div class="card shadow-sm border-danger">
    <div class="card-body">
        <h2 class="h5 text-danger">¿Seguro que deseas eliminar esta tienda?</h2>
        <dl class="row mb-3">
            <dt class="col-sm-3">ID</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($tienda['id_tienda']) ?></dd>
            <dt class="col-sm-3">Nombre</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($tienda['nombre_tienda']) ?></dd>
            <dt class="col-sm-3">Dirección</dt>
            <dd class="col-sm-9"><?= htmlspecialchars($tienda['direcc_tienda']) ?>, <?= htmlspecialchars($tienda['ciudad']) ?></dd>
        </dl>

        <?php if ($totalVentas > 0): ?>
            <div class="alert alert-warning">
                Esta tienda tiene <strong><?= $totalVentas ?></strong> venta(s) registrada(s).
                Si la eliminas, esas ventas quedarán sin tienda asociada.
            </div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($tienda['id_tienda']) ?>">
            <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Sí, eliminar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
