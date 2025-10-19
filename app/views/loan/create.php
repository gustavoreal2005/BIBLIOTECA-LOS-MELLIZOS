<?php include __DIR__ . '/../partials/header.php'; ?>
<h2>Nuevo Préstamo</h2>
<form method="post" action="?url=loan/store" enctype="multipart/form-data">
    <label>Libro:
        <select name="book_id" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach($books as $b): ?>
                <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>

    <label>Usuario:
        <select name="user_id" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach($users as $u): ?>
                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </label><br>

    <label>Fecha inicio:
        <input type="date" name="start_date" required>
    </label><br>

    <label>Fecha vencimiento:
        <input type="date" name="due_date">
    </label><br>

    <label>Imagen:
        <input type="file" name="image" accept="image/*">
    </label><br>

    <button type="submit">Guardar</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>