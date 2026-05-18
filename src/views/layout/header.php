<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4ff; }
        .navbar { background-color: #4b74cd !important; }
        .navbar-brand, .nav-link { color: #ffffff !important; }
        .nav-link:hover { color: #c7d9ff !important; }
        .btn-outline-danger { border-color: #ff6b6b; color: #ff6b6b; }
        .btn-outline-danger:hover { background-color: #ff6b6b; color: #fff; }
        footer { background-color: #4b74cd !important; }
        .card { border: none; border-top: 3px solid #4b74cd; }
        .badge.bg-dark { background-color: #4b74cd !important; }
        .btn-dark { background-color: #4b74cd; border-color: #4b74cd; }
        .btn-dark:hover { background-color: #1648c0; border-color: #1648c0; }
        .btn-outline-dark { border-color: #4b74cd; color: #4b74cd; }
        .btn-outline-dark:hover { background-color: #4b74cd; color: #fff; }
        .btn-outline-secondary { border-color: #4b74cd; color: #4b74cd; }
        .btn-outline-secondary:hover { background-color: #4b74cd; color: #fff; }
        .table thead.table-dark { background-color: #4b74cd; }
        .is-invalid ~ .invalid-feedback { display: block; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_PATH ?>">Blog PHP</a>
        <div class="navbar-nav ms-auto align-items-center gap-2">
            <a class="nav-link" href="<?= BASE_PATH ?>">Inicio</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="nav-link" style="color:#c7d9ff;">Hola, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a class="nav-link" href="<?= BASE_PATH ?>gestion">Gestión</a>
                <?php endif; ?>
                <a class="nav-link btn btn-outline-danger btn-sm" href="<?= BASE_PATH ?>logout">Salir</a>
            <?php else: ?>
                <a class="nav-link" href="<?= BASE_PATH ?>login">Login</a>
                <a class="nav-link" href="<?= BASE_PATH ?>registro">Registro</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container">