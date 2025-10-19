<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary">👥 Usuarios Registrados</h2>
    <a href="?url=user/create" class="btn btn-success btn-sm">
      ➕ Nuevo Usuario
    </a>
  </div>

  <?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-<?= htmlspecialchars($_SESSION['message_type'] ?? 'info') ?> alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_SESSION['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
  <?php endif; ?>

  <table class="table table-striped table-bordered align-middle text-center shadow-sm">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u['id']) ?></td>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['phone']) ?></td>
        <td>
          <a href="?url=user/edit/<?= $u['id'] ?>" class="btn btn-warning btn-sm">
            ✏️ Editar
          </a>
          <a href="?url=user/delete/<?= $u['id'] ?>" 
             class="btn btn-danger btn-sm"
             onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">
             🗑️ Eliminar
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
