<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

// Obtener el producto
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    echo "Producto no encontrado.";
    exit;
}

// Obtener categorías
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();

// Actualizar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $categoria_id = $_POST['categoria_id'] ?? 0;
    $disponible = $_POST['disponible'] ?? 1;

    // Imagen nueva
    if (!empty($_FILES['imagen']['name'])) {
        $nombreImagen = time() . '_' . $_FILES['imagen']['name'];
        move_uploaded_file($_FILES['imagen']['tmp_name'], '../imagenes/' . $nombreImagen);
        $imagen = $nombreImagen;
    } else {
        $imagen = $producto['imagen']; // conservar la imagen actual
    }

    $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, imagen=?, categoria_id=?, disponible=? WHERE id=?");
    $stmt->execute([$nombre, $descripcion, $precio, $imagen, $categoria_id, $disponible, $id]);

    header("Location: dashboard.php");
    exit;
}
?>

<style>
/* Estilos generales */
body {
    font-family: Arial, sans-serif;
    background-color: #f7f7f7;
    margin: 0;
    padding: 0;
}

.admin-container {
    max-width: 800px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

/* Título de la sección */
.admin-container h2 {
    text-align: center;
    font-size: 2em;
    color: #5c4434;
    margin-bottom: 20px;
}

/* Estilos del formulario */
.form-producto {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.form-producto input,
.form-producto textarea,
.form-producto select {
    padding: 10px;
    font-size: 1em;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #f4f4f4;
}

.form-producto textarea {
    resize: vertical;
}

.form-producto button {
    padding: 12px 20px;
    background-color: #7f5539;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
    font-size: 1.1em;
}

.form-producto button:hover {
    background-color: #a47148;
}

/* Imagen actual */
.form-producto img {
    margin-bottom: 20px;
    border-radius: 8px;
}

/* Estilos de los selectores */
select {
    background-color: #f9f9f9;
    border: 1px solid #ccc;
}

/* Estilo del cuadro de selección de archivo */
input[type="file"] {
    background-color: #f9f9f9;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* Estilo del formulario y campos */
.form-producto label {
    font-weight: bold;
    margin-bottom: 5px;
}

.form-producto .form-group {
    margin-bottom: 20px;
}
</style>

<div class="admin-container">
    <h2>Editar Producto</h2>
    <form method="post" enctype="multipart/form-data" class="form-producto">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" required><?= htmlspecialchars($producto['descripcion']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="precio">Precio</label>
            <input type="number" id="precio" name="precio" value="<?= $producto['precio'] ?>" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="categoria_id">Categoría</label>
            <select name="categoria_id" id="categoria_id" required>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $producto['categoria_id'] ? 'selected' : '' ?>>
                        <?= $cat['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="disponible">Disponible</label>
            <select name="disponible" id="disponible">
                <option value="1" <?= $producto['disponible'] ? 'selected' : '' ?>>Sí</option>
                <option value="0" <?= !$producto['disponible'] ? 'selected' : '' ?>>No</option>
            </select>
        </div>

        <div class="form-group">
            <label for="imagen">Imagen Actual</label><br>
            <img src="../imagenes/<?= $producto['imagen'] ?>" width="120" alt="Imagen actual del producto"><br><br>

            <label for="imagen">Cambiar Imagen</label><br>
            <input type="file" name="imagen" id="imagen"><br><br>
        </div>

        <button type="submit">Actualizar</button>
    </form>
</div>
