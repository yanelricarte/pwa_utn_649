<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title><?= esc($title ?? 'Catálogo') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: system-ui, Arial;
            margin: 2rem;
        }

        table {
            border-collapse: collapse;
            width: 100%
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: .6rem;
        }

        th {
            background: #f2f2f2
        }

        .topbar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem
        }

        .btn {
            padding: .45rem .7rem;
            border: 1px solid #333;
            text-decoration: none;
            display: inline-block
        }

        .btn.primary {
            background: #333;
            color: #fff
        }

        .msg {
            margin: .7rem 0;
            padding: .5rem .8rem;
            background: #eef;
            border: 1px solid #99c
        }

        .err {
            color: #b00
        }

        input {
            width: 100%;
            padding: .5rem
        }

        form {
            max-width: 480px
        }
    </style>
</head>

<body>
    <div class="topbar">
        <a class="btn" href="<?= site_url('productos') ?>">Productos</a>
        <a class="btn primary" href="<?= site_url('productos/crear') ?>">Nuevo</a>
    </div>

    <?php if (session()->getFlashdata('msg')): ?>
        <div class="msg"><?= esc(session()->getFlashdata('msg')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('err')): ?>
        <div class="msg" style="background:#fee;border-color:#f99"><?= esc(session()->getFlashdata('err')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</body>

</html>