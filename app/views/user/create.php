<?php include __DIR__ . '/../partials/header.php'; ?>

<h2>Nuevo Usuario</h2>

<form method="post" action="?url=user/store">
    <label>Nombre: <input type="text" name="name" required></label><br>
    <label>Email: <input type="email" name="email"></label><br>
    <label>Teléfono: <input type="text" name="phone"></label><br>
    <button type="submit">Guardar</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>
