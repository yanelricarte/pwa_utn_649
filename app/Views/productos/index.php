<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<?php $title = 'Productos'; ?>

<h1>Productos</h1>

<?php if (session()->getFlashdata('msg')): ?>
  <div class="msg"><?= esc(session()->getFlashdata('msg')) ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('err')): ?>
  <div class="msg" style="background:#fee;border-color:#f99"><?= esc(session()->getFlashdata('err')) ?></div>
<?php endif; ?>

<table border="1" cellpadding="6">
  <thead>
    <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
  </thead>
  <tbody>
  <?php foreach (($productos ?? []) as $p): ?>
    <tr>
      <td><?= esc($p['id']) ?></td>
      <td><?= esc($p['nombre']) ?></td>
      <td>$<?= number_format((float)$p['precio'], 2, ',', '.') ?></td>
      <td><?= esc($p['stock']) ?></td>
      <td>
        <a href="<?= site_url('productos/'.$p['id'].'/editar') ?>">Editar</a>
        <form action="<?= site_url('productos/'.$p['id'].'/eliminar') ?>" method="post" style="display:inline">
          <?= csrf_field() ?>
          <button onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?= $this->endSection() ?>
<p>
    <a class="btn primary" href="<?= site_url('productos/crear') ?>">Nuevo Producto</a>
