<?php
require_once '../includes/db.php';

// INSERTAR PRODUCTO
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'])) {
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $categoria_id = $_POST['categoria_id'] ?? 0;
    $disponible = $_POST['disponible'] ?? 1;

    // Subida de imagen
    $imagen = '';
    if (!empty($_FILES['imagen']['name'])) {
        // Generar un nombre único para la imagen
        $nombreImagen = time() . '_' . $_FILES['imagen']['name'];
        // Mover la imagen al directorio de imágenes
        move_uploaded_file($_FILES['imagen']['tmp_name'], '../imagenes/' . $nombreImagen);
        $imagen = $nombreImagen;
    }

    // Insertar el producto con la imagen
    $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, categoria_id, disponible) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $imagen, $categoria_id, $disponible]);
    header("Location: dashboard.php"); // Redirigir a la página del dashboard para evitar el reenvío del formulario
    exit;
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$_GET['eliminar']]);
    header("Location: dashboard.php"); // Redirigir a la página del dashboard
    exit;
}

// CONSULTAR PRODUCTOS Y CATEGORÍAS
$productos = $pdo->query("SELECT p.*, c.nombre as categoria_nombre FROM productos p JOIN categorias c ON p.categoria_id = c.id")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
?>

<style>
/* Estilos generales */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #f4f4f4;
    color: #333;
}

/* Contenedor principal del panel de administración */
.admin-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

/* Títulos */
.admin-container h2 {
    text-align: center;
    font-size: 2em;
    color: #5c4434;
    margin-bottom: 20px;
}

/* Formulario de productos */
.form-producto input,
.form-producto textarea,
.form-producto select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.form-producto button {
    padding: 12px 20px;
    background-color: #7f5539;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
}

.form-producto button:hover {
    background-color: #a47148;
}

/* Tabla de productos */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
}

.admin-table th,
.admin-table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

.admin-table th {
    background-color: #f4f1ee;
    color: #5c4434;
}

.admin-table td img {
    border-radius: 6px;
}

/* Botones de acciones */
.admin-table .btn-editar,
.admin-table .btn-eliminar {
    padding: 8px 15px;
    color: white;
    border-radius: 6px;
    text-decoration: none;
}

.admin-table .btn-editar {
    background-color: #4e89ae;
}

.admin-table .btn-editar:hover {
    background-color: #6fa3c7;
}

.admin-table .btn-eliminar {
    background-color: #b0413e;
}

.admin-table .btn-eliminar:hover {
    background-color: #d9534f;
}
</style>

<div class="admin-container">
    <!-- Formulario para agregar producto -->
    <h2>Agregar Producto</h2>
    <form method="post" enctype="multipart/form-data" class="form-producto">
        <input type="text" name="nombre" placeholder="Nombre" required><br>
        <textarea name="descripcion" placeholder="Descripción" required></textarea><br>
        <input type="number" name="precio" placeholder="Precio" required><br>
        <select name="categoria_id" required>
            <option value="">Seleccione categoría</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= $cat['nombre'] ?></option>
            <?php endforeach; ?>
        </select><br>
        <label>Disponible:</label>
        <select name="disponible">
            <option value="1">Sí</option>
            <option value="0">No</option>
        </select><br>
        <input type="file" name="imagen" required><br>
        <button type="submit">Guardar</button>
    </form>

    <!-- Productos registrados -->
    <h2>Productos registrados</h2>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Disponible</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><img src="../imagenes/<?= $p['imagen'] ?>" width="80"></td>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td><?= htmlspecialchars($p['categoria_nombre']) ?></td>
                    <td>$<?= number_format($p['precio'], 2) ?></td>
                    <td><?= $p['disponible'] ? 'Sí' : 'No' ?></td>
                    <td>
                        <a href="editar.php?id=<?= $p['id'] ?>" class="btn-editar">Editar</a> |
                        <a href="dashboard.php?eliminar=<?= $p['id'] ?>" class="btn-eliminar" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
