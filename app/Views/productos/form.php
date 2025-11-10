<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>

<h1><?= esc($title ?? 'Producto') ?></h1>

<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $e): ?><div class="err">• <?= esc($e) ?></div><?php endforeach; ?>
<?php endif; ?>

<form action="<?= isset($producto['id']) ? site_url('productos/' . $producto['id']) : site_url('productos') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label>Nombre<br>
            <input name="nombre" value="<?= set_value('nombre', $producto['nombre'] ?? '') ?>" required>
        </label>
    </p>

    <p>
        <label>Precio<br>
            <input type="number" step="0.01" name="precio" value="<?= set_value('precio', $producto['precio'] ?? '0.00') ?>" required>
        </label>
    </p>

    <p>
        <label>Stock<br>
            <input type="number" name="stock" value="<?= set_value('stock', $producto['stock'] ?? '0') ?>" required>
        </label>
    </p>

    <p>
        <button class="btn primary"><?= isset($producto['id']) ? 'Actualizar' : 'Crear' ?></button>
        <a class="btn" href="<?= site_url('productos') ?>">Volver</a>
    </p>
</form>

<?= $this->endSection() ?>