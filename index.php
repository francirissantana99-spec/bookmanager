<?php
require_once __DIR__ . '/config/database.php';

$db = (new Database())->getConnection();

// Conteos para las tarjetas del inicio (consultas sin parámetros)
$totalTiendas = (int) $db->query('SELECT COUNT(*) FROM tiendas')->fetchColumn();
$totalTitulos = (int) $db->query('SELECT COUNT(*) FROM titulos')->fetchColumn();
$totalEditoriales = (int) $db->query('SELECT COUNT(*) FROM publicadores')->fetchColumn();

$base = '';
$tituloPagina = 'Inicio';
$menuActivo = 'inicio';
require __DIR__ . '/includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat shadow-sm h-100">
            <div class="card-body">
                <div class="text-uppercase small text-primary fw-bold">Tiendas</div>
                <div class="h3 mb-0"><?= $totalTiendas ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat green shadow-sm h-100">
            <div class="card-body">
                <div class="text-uppercase small text-success fw-bold">Títulos</div>
                <div class="h3 mb-0"><?= $totalTitulos ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat cyan shadow-sm h-100">
            <div class="card-body">
                <div class="text-uppercase small text-info fw-bold">Editoriales</div>
                <div class="h3 mb-0"><?= $totalEditoriales ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5">Bienvenida a BookManager</h2>
        <p class="mb-0">Sistema para gestionar el inventario de libros (títulos) y la red de distribución (tiendas).
            Usa el menú de la izquierda para administrar cada módulo.</p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
