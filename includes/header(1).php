<?php
/**
 * header.php
 * Variables que debe definir cada página ANTES de incluir este archivo:
 *   $base          -> ruta hacia la raíz del proyecto ('' , '../../')
 *   $tituloPagina  -> título que se muestra arriba
 *   $menuActivo    -> 'inicio' | 'tiendas' | 'titulos'
 */
$base         = $base         ?? '';
$tituloPagina = $tituloPagina ?? 'BookManager';
$menuActivo   = $menuActivo   ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina) ?> | BookManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= $base ?>assets/css/dashboard.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">

        <!-- Menú lateral -->
        <nav class="col-12 col-md-3 col-lg-2 p-0 sidebar">
            <div class="brand"><i class="bi bi-book-half me-2"></i>BookManager</div>
            <ul class="nav flex-column mt-2">
                <li class="nav-item">
                    <a class="nav-link <?= $menuActivo === 'inicio' ? 'active' : '' ?>" href="<?= $base ?>index.php">
                        <i class="bi bi-speedometer2 me-2"></i>Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $menuActivo === 'tiendas' ? 'active' : '' ?>" href="<?= $base ?>views/tiendas/index.php">
                        <i class="bi bi-shop me-2"></i>Tiendas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $menuActivo === 'titulos' ? 'active' : '' ?>" href="<?= $base ?>views/titulos/index.php">
                        <i class="bi bi-journal-bookmark me-2"></i>Títulos
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Contenido -->
        <main class="col-12 col-md-9 col-lg-10 p-0">
            <div class="topbar px-4 py-3 mb-4">
                <h1 class="h4 m-0 text-secondary"><?= htmlspecialchars($tituloPagina) ?></h1>
            </div>
            <div class="px-4 pb-4">
