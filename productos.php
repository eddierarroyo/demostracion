<?php
require_once 'includes/db.php';

$categoria_id = $_GET['categoria'] ?? null;

// Obtener nombre de la categoría
$stmtCat = $pdo->prepare("SELECT nombre FROM categorias WHERE id = ?");
$stmtCat->execute([$categoria_id]);
$categoria = $stmtCat->fetchColumn();

if (!$categoria) {
    echo "Categoría no encontrada.";
    exit;
}

// Obtener productos disponibles de esa categoría
$stmt = $pdo->prepare("SELECT * FROM productos WHERE categoria_id = ? AND disponible = 1");
$stmt->execute([$categoria_id]);
$productos = $stmt->fetchAll();
?>

<h2 class="titulo-categoria">Productos en <?= htmlspecialchars($categoria) ?></h2>

<!-- Botón Regresar al Inicio -->
<div class="regresar">
    <a href="index.php" class="btn-regresar">Regresar al Inicio</a>
</div>

<!-- Sección de productos con fondo -->
<div class="productos-section">
    <div class="grid-productos">
        <?php foreach ($productos as $p): ?>
            <div class="card">
                <img src="imagenes/<?= $p['imagen'] ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
                <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                <p><?= htmlspecialchars($p['descripcion']) ?></p>
                <strong>$<?= number_format($p['precio'], 2) ?></strong>

                <!-- Indicador de disponibilidad con un cuadro -->
                <div class="disponibilidad">
                    <?php if ($p['disponible'] == 1): ?>
                        <span class="disponible">Disponible</span>
                    <?php else: ?>
                        <span class="no-disponible">No disponible</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
/* Título de la categoría */
.titulo-categoria {
    background-color: #5c4434; /* Fondo atractivo */
    color: white; /* Texto blanco */
    text-align: center; /* Centrado del texto */
    padding: 20px 0; /* Espaciado de arriba y abajo */
    font-size: 2.5em; /* Tamaño de fuente grande */
    border-radius: 12px; /* Bordes redondeados */
    margin-bottom: 30px; /* Espacio debajo del título */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra sutil */
    font-weight: bold; /* Negrita */
    text-transform: uppercase; /* Texto en mayúsculas */
    letter-spacing: 2px; /* Espaciado entre letras */
}

/* Sección de productos */
.productos-section {
    background-image: url('imagenes/fondo2.jpg'); /* Imagen de fondo */
    background-size: cover; /* Imagen cubriendo toda la sección */
    background-position: center center; /* Centrado de la imagen */
    background-attachment: fixed; /* Fija la imagen al hacer scroll */
    padding: 40px 20px;
    color: white;
    border-radius: 8px;
    margin-top: 30px;
    min-height: 200vh; /* Asegura que la sección cubra la altura completa */
}

/* Estilo de los productos */
.grid-productos {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

/* Estilo para las tarjetas de productos */
.card {
    border: 1px solid #fff;
    padding: 20px;
    border-radius: 10px;
    background: rgba(0, 0, 0, 0.6); /* Fondo oscuro transparente */
    text-align: center;
    transition: transform 0.3s ease;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
}

.card h3 {
    font-size: 1.5em;
    margin: 15px 0;
}

.card p {
    font-size: 1.1em;
    margin-bottom: 15px;
}

.card strong {
    font-size: 1.3em;
    margin-bottom: 20px;
}

/* Indicador de disponibilidad con borde */
.disponibilidad {
    margin-top: 10px;
    font-weight: bold;
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    text-align: center;
}

.disponible {
    color: white;
    background-color: #4CAF50; /* Verde para disponible */
    border: 2px solid #4CAF50; /* Borde verde */
}

.no-disponible {
    color: white;
    background-color: #FF5733; /* Rojo para no disponible */
    border: 2px solid #FF5733; /* Borde rojo */
}

/* Botón de regresar al inicio */
.regresar {
    text-align: center;
    margin-bottom: 20px;
}

.regresar .btn-regresar {
    padding: 10px 25px;
    background-color: #ca2929ff;
    color: white;
    font-size: 1.1em;
    text-decoration: none;
    border-radius: 6px;
    transition: background-color 0.3s ease;
}

.regresar .btn-regresar:hover {
    background-color: #5c4434;
}
</style>
