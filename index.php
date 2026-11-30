<?php
session_start();
if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0b1020">
  <meta name="description" content="Portafolio personal de Yolin Keren Sandoval, estudiante de Diseño y Desarrollo de Software en TECSUP.">
  <title>Yolin Keren Sandoval | Portafolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
  <link rel="icon" href="assets/img/logo.jpg">
</head>
<body>
  <div class="scroll-progress" id="scrollProgress"></div>
  <header class="header" id="top">
    <nav class="nav container" aria-label="Navegación principal">
      <a class="brand" href="#inicio" aria-label="Yolin Keren, inicio"><span class="brand-mark">YK<span>.</span></span><span class="brand-name">YOLIN KEREN</span></a>
      <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú" aria-expanded="false"><span></span><span></span></button>
      <div class="nav-links" id="navLinks">
        <a class="nav-link active" href="#inicio">Inicio</a>
        <a class="nav-link" href="#sobre-mi">Sobre mí</a>
        <a class="nav-link" href="#proyectos">Proyectos</a>
        <a class="nav-link" href="#galeria">Galería</a>
        <a class="nav-link" href="#contacto">Contacto</a>
      </div>
      <button class="theme-toggle" id="themeToggle" aria-label="Cambiar tema"><span id="themeIcon">☼</span></button>
    </nav>
  </header>

  <main>
    <section class="hero section" id="inicio">
      <div class="hero-glow glow-one"></div><div class="hero-glow glow-two"></div>
      <div class="container hero-grid">
        <div class="hero-copy reveal">
          <div class="eyebrow"><span class="status-dot"></span> PORTAFOLIO PERSONAL <span class="eyebrow-line"></span> 2026</div>
          <p class="hero-kicker">Hola, soy</p>
          <h1>Yolin Keren<br><span class="gradient-text">Sandoval.</span></h1>
          <h2 class="hero-role">Estudiante de <span id="typingText">Diseño y Desarrollo de Software</span><i class="cursor">|</i></h2>
          <p class="hero-description">Me apasiona convertir ideas en experiencias digitales. Exploro el diseño, la tecnología y el desarrollo para crear soluciones útiles, atractivas y centradas en las personas.</p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="#proyectos">Explorar proyectos <span>↗</span></a>
            <a class="btn btn-ghost" href="#contacto">Hablemos <span>↗</span></a>
          </div>
          <div class="hero-meta"><div class="meta-item"><strong>TECSUP</strong><span>Formación profesional</span></div><div class="meta-divider"></div><div class="meta-item"><strong>Creatividad + Código</strong><span>Mi forma de crear</span></div></div>
        </div>
        <div class="hero-visual reveal">
          <div class="hero-image-frame"><div class="image-backdrop"></div><img src="assets/img/perfil.jpg" alt="Fotografía de perfil de Yolin Keren Sandoval" class="hero-photo"><div class="image-tag"><span class="tag-spark">✳</span><span>CREANDO<br>EL FUTURO</span></div></div>
          <div class="floating-card card-code"><span class="code-icon">&lt;/&gt;</span><div><b>Ideas en acción</b><small>Diseño · Desarrollo · Innovación</small></div></div>
          <div class="floating-orbit"></div>
        </div>
      </div>
      <a class="scroll-cue" href="#sobre-mi"><span></span> DESLIZA PARA DESCUBRIR</a>
    </section>

    <section class="section about-section" id="sobre-mi">
      <div class="container">
        <div class="section-heading reveal"><div><p class="eyebrow">01 / CONÓCEME</p><h2>Diseñando ideas,<br><span class="gradient-text">desarrollando posibilidades.</span></h2></div><p class="heading-note">La curiosidad es el inicio de cada proyecto. Aprender, experimentar y mejorar es parte de mi proceso.</p></div>
        <div class="about-grid">
          <div class="about-photo-wrap reveal"><img src="assets/img/programando.jpg" alt="Espacio de trabajo y programación"><div class="photo-caption"><span>01 —</span> Aprender haciendo</div></div>
          <div class="about-content reveal"><p class="lead">Soy <strong>Yolin Keren Sandoval</strong>, estudiante de Diseño y Desarrollo de Software en <strong>TECSUP</strong>.</p><p>Me interesa el mundo digital y cómo la tecnología puede resolver necesidades reales. Disfruto explorar nuevas herramientas, trabajar en equipo y transformar conceptos en proyectos funcionales.</p><p>Estoy construyendo mi camino profesional con dedicación, creatividad y una mentalidad de aprendizaje constante. Cada reto representa una oportunidad para crecer.</p>
            <div class="values-grid"><div class="value"><span>✦</span><div><b>Creatividad</b><small>Ideas con intención</small></div></div><div class="value"><span>⌘</span><div><b>Aprendizaje</b><small>Curiosidad constante</small></div></div><div class="value"><span>◎</span><div><b>Colaboración</b><small>Crecer en equipo</small></div></div><div class="value"><span>↗</span><div><b>Compromiso</b><small>Calidad en cada detalle</small></div></div></div>
          </div>
        </div>
        <div class="skills-panel reveal"><div class="skills-title"><p class="eyebrow">MI CAJA DE HERRAMIENTAS</p><h3>Habilidades en desarrollo</h3><p>Conocimientos que sigo fortaleciendo en mi formación.</p></div><div class="skill-list"><div class="skill"><div class="skill-top"><span>HTML5</span><span>Maquetación web</span></div><div class="skill-track"><i style="--level:88%"></i></div></div><div class="skill"><div class="skill-top"><span>CSS3</span><span>Estilos y responsive</span></div><div class="skill-track"><i style="--level:82%"></i></div></div><div class="skill"><div class="skill-top"><span>JavaScript</span><span>Interactividad</span></div><div class="skill-track"><i style="--level:65%"></i></div></div><div class="skill"><div class="skill-top"><span>Diseño UI</span><span>Prototipado y composición</span></div><div class="skill-track"><i style="--level:70%"></i></div></div></div></div>
      </div>
    </section>

    <section class="section projects-section" id="proyectos">
      <div class="container">
        <div class="section-heading reveal"><div><p class="eyebrow">02 / LO QUE HAGO</p><h2>Proyectos que cuentan<br><span class="gradient-text">mi evolución.</span></h2></div><p class="heading-note">Una selección visual de prácticas y trabajos de aprendizaje. Cada proyecto es una oportunidad para experimentar y mejorar.</p></div>
        <div class="project-filters reveal"><button class="filter-btn active" data-filter="all">Todos <span>06</span></button><button class="filter-btn" data-filter="web">Desarrollo web</button><button class="filter-btn" data-filter="design">Diseño</button></div>
        <div class="projects-grid">
          <article class="project-card reveal" data-category="web"><div class="project-image"><img src="assets/img/proyecto0.png" alt="Vista previa del proyecto uno"><span class="project-number">01</span><span class="project-type">DESARROLLO WEB</span><button class="project-open" aria-label="Ver detalles del proyecto" data-title="Proyecto web 01" data-description="Práctica de desarrollo web realizada durante mi formación. Un espacio para aplicar estructura, estilos y organización visual.">↗</button></div><div class="project-info"><div><h3>Experiencia web</h3><p>Interfaces · Estructura · Diseño</p></div><span class="project-arrow">↗</span></div></article>
          <article class="project-card reveal" data-category="design"><div class="project-image"><img src="assets/img/proyecto1.jpg" alt="Vista previa del proyecto dos"><span class="project-number">02</span><span class="project-type">DISEÑO</span><button class="project-open" aria-label="Ver detalles del proyecto" data-title="Proyecto visual 02" data-description="Exploración visual y composición gráfica como parte de mi proceso de aprendizaje en diseño digital.">↗</button></div><div class="project-info"><div><h3>Concepto visual</h3><p>Composición · Creatividad</p></div><span class="project-arrow">↗</span></div></article>
          <article class="project-card reveal" data-category="web"><div class="project-image"><img src="assets/img/proyecto2.jpg" alt="Vista previa del proyecto tres"><span class="project-number">03</span><span class="project-type">DESARROLLO WEB</span><button class="project-open" aria-label="Ver detalles del proyecto" data-title="Proyecto web 03" data-description="Ejercicio práctico para fortalecer mis conocimientos de desarrollo y construcción de experiencias digitales.">↗</button></div><div class="project-info"><div><h3>Solución digital</h3><p>Desarrollo · Funcionalidad</p></div><span class="project-arrow">↗</span></div></article>
          <article class="project-card reveal" data-category="design"><div class="project-image"><img src="assets/img/proyecto3.jpg" alt="Vista previa del proyecto cuatro"><span class="project-number">04</span><span class="project-type">DISEÑO</span><button class="project-open" aria-label="Ver detalles del proyecto" data-title="Proyecto creativo 04" data-description="Propuesta visual para practicar jerarquía, equilibrio y comunicación mediante elementos gráficos.">↗</button></div><div class="project-info"><div><h3>Diseño creativo</h3><p>Identidad · Comunicación</p></div><span class="project-arrow">↗</span></div></article>
          <article class="project-card reveal" data-category="web"><div class="project-image"><img src="assets/img/proyecto4.jpg" alt="Vista previa del proyecto cinco"><span class="project-number">05</span><span class="project-type">DESARROLLO WEB</span><button class="project-open" aria-label="Ver detalles del proyecto" data-title="Proyecto web 05" data-description="Trabajo de práctica enfocado en aplicar herramientas y conceptos aprendidos en clase.">↗</button></div><div class="project-info"><div><h3>Aplicación práctica</h3><p>Programación · Aprendizaje</p></div><span class="project-arrow">↗</span></div></article>
          <article class="project-card reveal" data-category="design"><div class="project-image"><img src="assets/img/proyecto5.jpg" alt="Vista previa del proyecto seis"><span class="project-number">06</span><span class="project-type">DISEÑO</span><button class="project-open" aria-label="Ver detalles del proyecto" data-title="Proyecto visual 06" data-description="Exploración de recursos visuales y soluciones de diseño dentro de mi portafolio académico.">↗</button></div><div class="project-info"><div><h3>Exploración gráfica</h3><p>Diseño · Experimentación</p></div><span class="project-arrow">↗</span></div></article>
        </div>
        <p class="project-disclaimer">Nota: los títulos y descripciones son editables y se presentan como ejemplos. Sustitúyelos por los datos reales de cada trabajo antes de publicar.</p>
      </div>
    </section>

    <section class="section gallery-section" id="galeria">
      <div class="container">
        <div class="section-heading reveal"><div><p class="eyebrow">03 / DETRÁS DE ESCENA</p><h2>Mi mundo en<br><span class="gradient-text">imágenes.</span></h2></div><p class="heading-note">Un vistazo a mis espacios de trabajo, procesos creativos y momentos de aprendizaje.</p></div>
        <div class="gallery-grid">
          <button class="gallery-item gallery-large reveal" data-image="assets/img/programando1.jpg" data-caption="Explorando nuevas ideas"><img src="assets/img/programando1.jpg" alt="Momento de programación"><span>01 <b>Explorar</b></span><i>↗</i></button>
          <button class="gallery-item reveal" data-image="assets/img/computadora.jpg" data-caption="Tecnología y creatividad"><img src="assets/img/computadora.jpg" alt="Computadora y espacio tecnológico"><span>02 <b>Crear</b></span><i>↗</i></button>
          <button class="gallery-item reveal" data-image="assets/img/programando2.jpg" data-caption="Aprendizaje en proceso"><img src="assets/img/programando2.jpg" alt="Trabajo de programación"><span>03 <b>Aprender</b></span><i>↗</i></button>
          <button class="gallery-item reveal" data-image="assets/img/contacto.jpg" data-caption="Ideas que conectan"><img src="assets/img/contacto.jpg" alt="Imagen relacionada con contacto"><span>04 <b>Conectar</b></span><i>↗</i></button>
        </div>
        <div class="testimonials reveal"><div class="testimonial-heading"><div><p class="eyebrow">PALABRAS QUE INSPIRAN</p><h3>Crecer también es<br><span class="gradient-text">hacerlo en equipo.</span></h3></div><div class="quote-mark">“</div></div><div class="testimonial-grid">
          <article class="quote-card"><div class="quote-stars">✳ ✳ ✳ ✳ ✳</div><p>“La colaboración y las ganas de aprender hacen que cada proyecto sea una experiencia enriquecedora.”</p><div class="quote-person"><img src="assets/img/testimonio.jpg" alt="Imagen ilustrativa de testimonio"><div><b>Compañero/a de estudios</b><small>Texto de muestra · Reemplazar por testimonio real</small></div></div></article>
          <article class="quote-card"><div class="quote-stars">✳ ✳ ✳ ✳ ✳</div><p>“La constancia, la curiosidad y el compromiso son cualidades importantes para seguir creciendo profesionalmente.”</p><div class="quote-person"><img src="assets/img/testimonio1.jpg" alt="Imagen ilustrativa de testimonio"><div><b>Docente</b><small>Texto de muestra · Reemplazar por testimonio real</small></div></div></article>
        </div><p class="testimonial-note"></p></div>
      </div>
    </section>

    <section class="section contact-section" id="contacto">
      <div class="container">
        <div class="contact-card reveal"><div class="contact-copy"><p class="eyebrow">04 / HABLEMOS</p><h2>¿Tienes una idea?<br><span class="gradient-text">Hagámosla realidad.</span></h2><p>Estoy abierta a conectar, aprender y colaborar en nuevas oportunidades. Cuéntame qué tienes en mente.</p><div class="contact-detail"><span class="contact-icon">✉</span><div><small>Correo de contacto</small><b>Mensajes guardados directamente en la base de datos</b></div></div><div class="contact-detail"><span class="contact-icon">⌖</span><div><small>Formación</small><b>TECSUP · Diseño y Desarrollo de Software</b></div></div><div class="social-row"><a href="https://github.com/" target="_blank" rel="noopener">GitHub ↗</a><a href="https://www.linkedin.com/" target="_blank" rel="noopener">LinkedIn ↗</a></div></div>
          <form class="contact-form" id="contactForm" method="post" action="guardar_contacto.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"><div class="form-top"><span>✳</span><div><h3>Envíame un mensaje</h3><p>Completa los campos y conversemos.</p></div></div><label for="name">Tu nombre</label><input id="name" name="name" type="text" placeholder="¿Cómo te llamas?" required minlength="2"><label for="email">Tu correo electrónico</label><input id="email" name="email" type="email" placeholder="nombre@correo.com" required><label for="phone">Tu teléfono (opcional)</label><input id="phone" name="phone" type="tel" placeholder="+51 999 999 999" maxlength="30"><label for="subject">Asunto</label><input id="subject" name="subject" type="text" placeholder="¿De qué te gustaría hablar?" required><label for="message">Tu mensaje</label><textarea id="message" name="message" rows="4" placeholder="Escribe tu mensaje aquí..." required minlength="10"></textarea><input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true"><button class="btn btn-primary submit-btn" type="submit">Enviar mensaje <span>↗</span></button><p class="form-feedback" id="formFeedback" role="status">Tus datos se enviarán de forma segura y se guardarán en nuestra base de datos.</p></form>
        </div>
      </div>
    </section>
  </main>
  <footer class="footer"><div class="container footer-inner"><a class="brand" href="#inicio"><span class="brand-mark">YK<span>.</span></span><span class="brand-name">YOLIN KEREN</span></a><p>Diseñado y desarrollado con intención. © <span id="year"></span> Yolin Keren Sandoval.</p><a href="#top" class="back-top">VOLVER ARRIBA ↑</a></div></footer>

  <div class="lightbox" id="lightbox" aria-hidden="true"><button class="lightbox-close" id="lightboxClose" aria-label="Cerrar">×</button><img id="lightboxImage" src="" alt=""><p id="lightboxCaption"></p></div>
  <div class="modal" id="projectModal" aria-hidden="true"><div class="modal-box"><button class="modal-close" id="modalClose" aria-label="Cerrar">×</button><p class="eyebrow">DETALLE DEL PROYECTO</p><h3 id="modalTitle"></h3><p id="modalDescription"></p><span class="modal-hint">Actualiza esta información con los detalles reales de tu trabajo.</span></div></div>
  <script src="assets/js/script.js"></script>
</body>
</html>