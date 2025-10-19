<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary">📖 Préstamos Registrados</h2>
    <a href="?url=loan/create" class="btn btn-success btn-sm">
      ➕ Nuevo Préstamo
    </a>
  </div>

  <table class="table table-striped table-bordered align-middle text-center shadow-sm">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Libro</th>
        <th>Usuario</th>
        <th>Inicio</th>
        <th>Vence</th>
        <th>Devuelto</th>
        <th>Estado</th>
        <th>Imagen</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($loans as $l): ?>
      <?php
        // Color del estado
        $badgeClass = match($l['state']) {
          'devuelto' => 'bg-success',
          'prestado' => 'bg-warning text-dark',
          default => 'bg-danger',
        };
      ?>
      <tr>
        <td><?= htmlspecialchars($l['id']) ?></td>
        <td><?= htmlspecialchars($l['book_title']) ?></td>
        <td><?= htmlspecialchars($l['user_name']) ?></td>
        <td><?= htmlspecialchars($l['start_date']) ?></td>
        <td><?= htmlspecialchars($l['due_date']) ?></td>
        <td><?= htmlspecialchars($l['return_date'] ?? '-') ?></td>
        <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($l['state']) ?></span></td>
        <td>
          <?php if(!empty($l['image'])): ?>
            <img src="<?= htmlspecialchars($l['image']) ?>" width="70" height="70"
                 class="rounded border" style="object-fit:cover;">
          <?php else: ?>
            <span class="text-muted">Sin imagen</span>
          <?php endif; ?>
        </td>
        <td>
          <?php if($l['state'] != 'devuelto'): ?>
            <a href="?url=loan/returnLoan/<?= $l['id'] ?>" 
               class="btn btn-sm btn-warning">
               🔄 Marcar Devuelto
            </a>
          <?php else: ?>
            <span class="text-muted">✅ Devuelto</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
