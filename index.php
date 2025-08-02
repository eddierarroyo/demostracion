<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Obtener categorías
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
?>

<!-- Conexión correcta al CSS global -->
<link rel="stylesheet" href="assets/css/stilos.css">

<!-- Banner principal -->
<section class="banner">
  <h1>Bienvenido a Muebles Jumerg</h1>
  <p>Diseño, calidad y elegancia para tu hogar y oficina</p>
</section>

<!-- Sección: ¿Quiénes somos? -->
<section class="quienes-somos">
  <div class="contenido">
    <h2>¿Quiénes somos?</h2>
    <div class="info">
      <img src="imagenes/mueble.jpg" alt="Nosotros" class="imagen-nosotros">
      <div class="texto">
        <p>En <strong>Muebles Jumerg</strong> nos especializamos en crear muebles únicos para hogar y oficina, fusionando funcionalidad y diseño.</p>
        <p>Comprometidos con la calidad, trabajamos con materiales duraderos y atención al detalle para ofrecer soluciones a medida.</p>
      </div>
    </div>
  </div>
</section>

<!-- Sección: Categorías -->
<section class="categorias">
  <h2>Explora por categoría</h2>
  <div class="grid-categorias">
    <?php foreach ($categorias as $cat): ?>
      <a href="productos.php?categoria=<?= $cat['id'] ?>" class="btn-categoria">
        <?= htmlspecialchars($cat['nombre']) ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- Sección: Contacto -->
<section class="contacto" id="contacto">
  <div class="contenido">
    <h2>Contáctanos</h2>
    <p>¿Tienes un proyecto en mente o necesitas más información? Estamos para ayudarte.</p>
    <a href="https://wa.me/573150554827" target="_blank" class="btn-whatsapp">
      Escríbenos por WhatsApp
    </a>
  </div>
</section>

<!-- Sección: Mapa de ubicación -->
<section class="ubicacion">
  <div class="contenido">
    <h2>¿Dónde estamos?</h2>
    <p>Visítanos en nuestro taller o tienda física. ¡Te esperamos!</p>
    <div class="mapa">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!2m12!1m3!1d3976.8146896437743!2d-74.077644!3d4.609710!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0000000000000000!2sMi%20Negocio!5e0!3m2!1ses!2sco!4v1690000000000"
        width="100%"
        height="350"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
