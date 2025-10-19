<?php include __DIR__ . '/../partials/header.php'; ?>

<h2 class="mb-3">📚 Lista de Libros</h2>

<p>
  <a href="?url=book/create" class="btn btn-success btn-sm">
    ➕ Nuevo Libro
  </a>
</p>

<table class="table table-striped table-bordered align-middle text-center">
  <thead class="table-primary">
    <tr>
      <th>ID</th>
      <th>Título</th>
      <th>Autor</th>
      <th>Estado</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($books as $b): ?>
    <tr>
      <td><?= htmlspecialchars($b['id']) ?></td>
      <td><?= htmlspecialchars($b['title']) ?></td>
      <td><?= htmlspecialchars($b['author_name']) ?></td>
      <td>
        <?php if($b['status'] == 'prestado'): ?>
          <span class="badge bg-warning text-dark">Prestado</span>
        <?php else: ?>
          <span class="badge bg-success">Disponible</span>
        <?php endif; ?>
      </td>
      <td>
        <a href="?url=book/edit/<?= $b['id'] ?>" class="btn btn-warning btn-sm">
          ✏️ Editar
        </a>
        <a href="?url=book/delete/<?= $b['id'] ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('¿Estás seguro de eliminar este libro?')">
           🗑️ Eliminar
        </a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../partials/footer.php'; ?>
