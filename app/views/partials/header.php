<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Biblioteca MVC</title>
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="?url=book/index">BIBLIOTECA LOS MELLIZOS</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="?url=book/index">Libros</a></li>
        <li class="nav-item"><a class="nav-link" href="?url=user/index">Usuarios</a></li>
        <li class="nav-item"><a class="nav-link" href="?url=loan/index">Préstamos</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<?php if(!empty($_SESSION['message'])): ?>
  <div class="alert alert-<?= htmlspecialchars($_SESSION['message_type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($_SESSION['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
  <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
<?php endif; ?>
