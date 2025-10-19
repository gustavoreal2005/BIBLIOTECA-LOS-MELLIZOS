<?php include __DIR__ . '/../partials/header.php'; ?>

<h2>Nuevo Libro</h2>

<form method="post" action="?url=book/store">
    <label>
        Título:
        <input type="text" name="title" required>
    </label>
    <br>

    <label>
        Autor:
        <select name="author_id" required>
            <option value="">-- Seleccionar --</option>
            <?php if (!empty($authors)): ?>
                <?php foreach ($authors as $a): ?>
                    <option value="<?= htmlspecialchars($a['id']) ?>">
                        <?= htmlspecialchars($a['name']) ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="">No hay autores registrados</option>
            <?php endif; ?>
        </select>
    </label>
    <br>

    <button type="submit">Guardar</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>
