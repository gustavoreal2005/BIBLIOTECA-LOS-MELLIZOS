<?php include __DIR__ . '/../partials/header.php'; ?>
<h2>Editar Libro</h2>
<form method="post" action="?url=book/update/<?= $book['id'] ?>">
<label>Título: <input name="title" value="<?=htmlspecialchars($book['title'])?>" required></label><br>
<label>Autor:
<select name="author_id">
<option value="">-- Seleccionar --</option>
<?php foreach($authors as $a): ?>
<option value="<?=$a['id']?>" <?= $a['id']==$book['author_id'] ? 'selected' : '' ?>><?=htmlspecialchars($a['name'])?></option>
<?php endforeach; ?>
</select>
</label><br>
<label>Estado:
<select name="status">
<option value="disponible" <?= $book['status']=='disponible' ? 'selected':'' ?>>disponible</option>
<option value="prestado" <?= $book['status']=='prestado' ? 'selected':'' ?>>prestado</option>
<option value="en_biblioteca" <?= $book['status']=='en_biblioteca' ? 'selected':'' ?>>en_biblioteca</option>
<option value="devuelto" <?= $book['status']=='devuelto' ? 'selected':'' ?>>devuelto</option>
</select>
</label><br>
<button type="submit">Actualizar</button>
</form>
<?php include __DIR__ . '/../partials/footer.php'; ?>