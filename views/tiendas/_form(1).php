<?php
/**
 * Formulario compartido por crear.php y editar.php
 * Variables esperadas: $datos (array), $errores (array), $modo ('crear' | 'editar')
 */
$v = fn(string $campo): string => htmlspecialchars($datos[$campo] ?? '');
$esEdicion = ($modo === 'editar');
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
            <label for="id_tienda" class="form-label">ID de la tienda</label>
            <input type="text" class="form-control" id="id_tienda" name="id_tienda" maxlength="4"
                   value="<?= $v('id_tienda') ?>" <?= $esEdicion ? 'readonly' : '' ?> required>
            <div class="form-text">Máximo 4 caracteres.</div>
        </div>
        <div class="col-md-9">
            <label for="nombre_tienda" class="form-label">Nombre de la tienda</label>
            <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="40"
                   value="<?= $v('nombre_tienda') ?>" required>
        </div>
        <div class="col-md-12">
            <label for="direcc_tienda" class="form-label">Dirección</label>
            <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="40"
                   value="<?= $v('direcc_tienda') ?>" required>
        </div>
        <div class="col-md-4">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input type="text" class="form-control" id="ciudad" name="ciudad" maxlength="15"
                   value="<?= $v('ciudad') ?>" required>
        </div>
        <div class="col-md-2">
            <label for="estado" class="form-label">Estado</label>
            <input type="text" class="form-control" id="estado" name="estado" maxlength="2"
                   value="<?= $v('estado') ?>" required>
        </div>
        <div class="col-md-2">
            <label for="pais" class="form-label">País</label>
            <input type="text" class="form-control" id="pais" name="pais" maxlength="3"
                   value="<?= $v('pais') ?>" required>
        </div>
        <div class="col-md-2">
            <label for="cod_postal" class="form-label">Cód. postal</label>
            <input type="text" class="form-control" id="cod_postal" name="cod_postal" maxlength="5"
                   value="<?= $v('cod_postal') ?>" required>
        </div>
        <div class="col-md-2">
            <label for="terminos" class="form-label">Términos</label>
            <input type="text" class="form-control" id="terminos" name="terminos" maxlength="6"
                   value="<?= $v('terminos') ?>" placeholder="Net 30" required>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> <?= $esEdicion ? 'Guardar cambios' : 'Crear tienda' ?>
        </button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
