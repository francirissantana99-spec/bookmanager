<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$mensajes = [
    'creado'      => 'Título creado correctamente.',
    'actualizado' => 'Título actualizado correctamente.',
    'eliminado'   => 'Título eliminado correctamente.',
];
$msg = $_GET['msg'] ?? '';

$base = '../../';
$tituloPagina = 'Títulos';
$menuActivo = 'titulos';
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
        <span class="fw-bold text-primary">Listado de títulos (<?= count($titulos) ?>)</span>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Nuevo título</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Tipo</th>
                    <th>Editorial</th>
                    <th class="text-end">Precio</th>
                    <th class="text-end">Ventas</th>
                    <th>Publicado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($titulos)): ?>
                    <tr><td colspan="8" class="text-center text-muted">No hay títulos registrados.</td></tr>
                <?php endif; ?>
                <?php foreach ($titulos as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['id_titulo']) ?></td>
                        <td><?= htmlspecialchars($t['titulo']) ?></td>
                        <td><?= htmlspecialchars($t['tipo']) ?></td>
                        <td><?= htmlspecialchars($t['nombre_pub'] ?? '—') ?></td>
                        <td class="text-end"><?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?></td>
                        <td class="text-end"><?= $t['total_ventas'] !== null ? number_format((int) $t['total_ventas']) : '—' ?></td>
                        <td><?= htmlspecialchars(substr($t['fecha_pub'], 0, 10)) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-danger btn-sm">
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
