<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

// Mensajes permitidos (lista blanca)
$mensajes = [
    'creada'      => 'Tienda creada correctamente.',
    'actualizada' => 'Tienda actualizada correctamente.',
    'eliminada'   => 'Tienda eliminada correctamente.',
];
$msg = $_GET['msg'] ?? '';

$base = '../../';
$tituloPagina = 'Tiendas';
$menuActivo = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($mensajes[$msg]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold text-primary">Listado de tiendas (<?= count($tiendas) ?>)</span>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nueva tienda</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>Cód. postal</th>
                    <th>Términos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tiendas)): ?>
                    <tr><td colspan="9" class="text-center text-muted">No hay tiendas registradas.</td></tr>
                <?php endif; ?>
                <?php foreach ($tiendas as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['id_tienda']) ?></td>
                        <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                        <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                        <td><?= htmlspecialchars($t['ciudad']) ?></td>
                        <td><?= htmlspecialchars($t['estado']) ?></td>
                        <td><?= htmlspecialchars($t['pais']) ?></td>
                        <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                        <td><?= htmlspecialchars($t['terminos']) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
