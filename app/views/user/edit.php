<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="container mt-4">
  <h2>Editar usuario</h2>
  <form method="post" action="?url=user/update/<?= $user['id'] ?>">
    <div class="mb-3">
      <label class="form-label">Nombre</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Teléfono</label>
      <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>">
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="?url=user/index" class="btn btn-secondary">Volver</a>
  </form>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
