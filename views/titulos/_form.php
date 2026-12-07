<?php
/**
 * Formulario compartido por crear.php y editar.php
 * Variables esperadas: $datos, $errores, $modo ('crear'|'editar'), $editoriales, $tipos
 */
$v = fn(string $campo): string => htmlspecialchars((string) ($datos[$campo] ?? ''));
$esEdicion = ($modo === 'editar');

// datetime-local necesita el formato 2024-05-30T10:00
$fecha = (string) ($datos['fecha_pub'] ?? '');
$fecha = $fecha !== '' ? str_replace(' ', 'T', substr($fecha, 0, 16)) : '';
?>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <strong>Corrige lo siguiente:</strong>
        <ul class="mb-0">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" novalidate>
    <div class="row g-3">
        <div class="col-md-3">
            <label for="id_titulo" class="form-label">ID del título</label>
            <input type="text" class="form-control" id="id_titulo" name="id_titulo" maxlength="6"
                   value="<?= $v('id_titulo') ?>" <?= $esEdicion ? 'readonly' : '' ?> required>
            <div class="form-text">Máximo 6 caracteres (ej. BU1032).</div>
        </div>
        <div class="col-md-9">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo" maxlength="60"
                   value="<?= $v('titulo') ?>" required>
        </div>

        <div class="col-md-4">
            <label for="tipo" class="form-label">Tipo</label>
            <select class="form-select" id="tipo" name="tipo" required>
                <option value="">-- Selecciona --</option>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?= htmlspecialchars($t) ?>" <?= ($datos['tipo'] ?? '') === $t ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-8">
            <label for="id_pub" class="form-label">Editorial</label>
            <select class="form-select" id="id_pub" name="id_pub" required>
                <option value="">-- Selecciona una editorial --</option>
                <?php foreach ($editoriales as $e): ?>
                    <option value="<?= htmlspecialchars($e['id_pub']) ?>"
                        <?= ($datos['id_pub'] ?? '') === $e['id_pub'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['nombre_pub']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio"
                   value="<?= $v('precio') ?>">
        </div>
        <div class="col-md-3">
            <label for="avance" class="form-label">Avance</label>
            <input type="number" step="0.01" min="0" class="form-control" id="avance" name="avance"
                   value="<?= $v('avance') ?>">
        </div>
        <div class="col-md-3">
            <label for="total_ventas" class="form-label">Ventas totales</label>
            <input type="number" step="1" min="0" class="form-control" id="total_ventas" name="total_ventas"
                   value="<?= $v('total_ventas') ?>">
        </div>
        <div class="col-md-3">
            <label for="contrato" class="form-label">Contrato</label>
            <select class="form-select" id="contrato" name="contrato">
                <option value="1" <?= ($datos['contrato'] ?? '0') === '1' ? 'selected' : '' ?>>Sí</option>
                <option value="0" <?= ($datos['contrato'] ?? '0') !== '1' ? 'selected' : '' ?>>No</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="fecha_pub" class="form-label">Fecha de publicación</label>
            <input type="datetime-local" class="form-control" id="fecha_pub" name="fecha_pub"
                   value="<?= htmlspecialchars($fecha) ?>" required>
        </div>
        <div class="col-md-8">
            <label for="notas" class="form-label">Notas</label>
            <textarea class="form-control" id="notas" name="notas" rows="3" maxlength="255"><?= $v('notas') ?></textarea>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> <?= $esEdicion ? 'Guardar cambios' : 'Crear título' ?>
        </button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
