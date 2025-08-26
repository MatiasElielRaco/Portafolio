<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Nata+Sans:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="build/css/app.css">
    <title>Portafolio</title>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="navbar__logo">
                <h3>Matías Raco</h3>
            </div>
            <ul class="navbar__links">
                <li><a href="#presentation">Inicio</a></li>
                <li><a href="#projects">Proyectos</a></li>
                <li><a href="#skills">Habilidades</a></li>
                <li><a href="#about">Sobre mí</a></li>
                <li><a href="#contact">Contacto</a></li>
            </ul>
            <div class="social">
                <a href="https://github.com/MatiasElielRaco" target="_blank"><img src="build/img/github.svg" alt="GitHub" /></a>
                <a href="https://linkedin.com/in/tuusuario" target="_blank"><img src="build/img/linkedin.svg" alt="LinkedIn" /></a>
            </div>
        </nav>
    </header>
    
    <button id="btn-modo" class="btn-modo" type="button" aria-label="Cambiar modo">🌙</button>

    <main>
        <section id="presentation" class="presentation">
            <div class="presentation__icon">
                <img src="build/img/dev-icon.svg" alt="Desarrollador" />
            </div>
            <div>
                <h1 class="presentation__title">Desarrollador Web Full Stack</h1>
                <p class="presentation__description">Desarrollador web apasionado por crear aplicaciones y sitios web interactivos.</p>
            </div>
        </section>

        <section class="projects" id="projects">
            <h2 class="projects__title">Proyectos</h2>
            <div class="projects__grid">
                <div class="projects__card" tabindex="0" onclick="window.open('https://proyecto1.com','_blank')">
                    <div class="projects__card--flip">
                        <div class="projects__card--front">
                            <picture>
                                <source srcset="build/img/gallery/full/proyecto1.avif" type="image/avif">
                                <source srcset="build/img/gallery/full/proyecto1.webp" type="image/webp">
                                <img src="build/img/gallery/full/proyecto1.png" alt="AdminStock" class="projects__card--img">
                            </picture>
                        </div>
                        <div class="projects__card--back">
                            <span class="projects__card--title">AdminStock</span>
                            <p>Gestión de stock para pymes y comercios.</p>
                            <span class="projects__card--link">Ver sitio</span>
                        </div>
                    </div>
                </div>
                <div class="projects__card" tabindex="0" onclick="window.open('https://proyecto2.com','_blank')">
                    <div class="projects__card--flip">
                        <div class="projects__card--front">
                            <picture>
                                <source srcset="build/img/gallery/full/proyecto2.avif" type="image/avif">
                                <source srcset="build/img/gallery/full/proyecto2.webp" type="image/webp">
                                <img src="build/img/gallery/full/proyecto2.png" alt="DevWebcamp" class="projects__card--img">
                            </picture>
                        </div>
                        <div class="projects__card--back">
                            <span class="projects__card--title">DevWebcamp</span>
                            <p>Gestión de stock para pymes y comercios.</p>
                            <span class="projects__card--link">Ver sitio</span>
                        </div>
                    </div>
                </div>
                <div class="projects__card" tabindex="0" onclick="window.open('https://proyecto3.com','_blank')">
                    <div class="projects__card--flip">
                        <div class="projects__card--front">
                            <picture>
                                <source srcset="build/img/gallery/full/proyecto3.avif" type="image/avif">
                                <source srcset="build/img/gallery/full/proyecto3.webp" type="image/webp">
                                <img src="build/img/gallery/full/proyecto3.png" alt="AppSalón" class="projects__card--img">
                            </picture>
                        </div>
                        <div class="projects__card--back">
                            <span class="projects__card--title">AppSalón</span>
                            <p>Gestión de stock para pymes y comercios.</p>
                            <span class="projects__card--link">Ver sitio</span>
                        </div>
                    </div>
                </div>
                <div class="projects__card" tabindex="0" onclick="window.open('https://proyecto4.com','_blank')">
                    <div class="projects__card--flip">
                        <div class="projects__card--front">
                            <picture>
                                <source srcset="build/img/gallery/full/proyecto4.avif" type="image/avif">
                                <source srcset="build/img/gallery/full/proyecto4.webp" type="image/webp">
                                <img src="build/img/gallery/full/proyecto4.png" alt="UpTask" class="projects__card--img">
                            </picture>
                        </div>
                        <div class="projects__card--back">
                            <span class="projects__card--title">UpTask</span>
                            <p>Gestión de stock para pymes y comercios.</p>
                            <span class="projects__card--link">Ver sitio</span>
                        </div>
                    </div>
                </div>
                <div class="projects__card" tabindex="0" onclick="window.open('https://proyecto5.com','_blank')">
                    <div class="projects__card--flip">
                        <div class="projects__card--front">
                            <picture>
                                <source srcset="build/img/gallery/full/proyecto5.avif" type="image/avif">
                                <source srcset="build/img/gallery/full/proyecto5.webp" type="image/webp">
                                <img src="build/img/gallery/full/proyecto5.png" alt="BrainCentre" class="projects__card--img">
                            </picture>
                        </div>
                        <div class="projects__card--back">
                            <span class="projects__card--title">BrainCentre</span>
                            <p>Gestión de stock para pymes y comercios.</p>
                            <span class="projects__card--link">Ver sitio</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills" class="skills">
          <h2 class="skills__title">Habilidades</h2>
          <div class="skills__bloques">
            <div class="skills__bloque">
              <h3 class="skills__subtitle">Lenguajes</h3>
              <div class="skills__list">
                <img src="build/img/html5.svg" alt="HTML5" title="HTML5">
                <img src="build/img/js.svg" alt="JavaScript" title="JavaScript">
                <img src="build/img/php.svg" alt="PHP" title="PHP">
                <img src="build/img/sql.svg" alt="SQL" title="SQL">
              </div>
              <ul>
                <li>HTML</li>
                <li>JavaScript</li>
                <li>PHP</li>
                <li>SQL</li>
              </ul>
            </div>
            <div class="skills__bloque">
              <h3 class="skills__subtitle">Tecnologías y Frameworks</h3>
              <div class="skills__list">
                <img src="build/img/sass.svg" alt="Sass" title="Sass">
                <img src="build/img/mysql.svg" alt="MySQL" title="MySQL">
                <img src="build/img/git.svg" alt="Git" title="Git">
                <!-- Agrega aquí otros frameworks/tecnologías como React, Laravel, etc. -->
              </div>
              <ul>
                <li>Sass</li>
                <li>MySQL</li>
                <li>Git</li>
                <!-- Agrega aquí otros frameworks/tecnologías -->
              </ul>
            </div>
          </div>
        </section>

        <section id="about" class="about">
          <h2 class="about__title">Sobre mí</h2>
          <p class="about__text">Hola, soy Matías Raco, un desarrollador web apasionado por crear aplicaciones y sitios web interactivos.</p>
        </section>

        <section id="contact" class="contacto">
          <h2 class="contacto__title">Contacto</h2>
          <p class="contacto__info">
            Puedes contactarme a través de mi correo electrónico:
            <a href="mailto:matiasraco99@gmail.com">matiasraco99@gmail.com</a>
          </p>
        </section>
    </main>

    <footer class="footer">
      <p>&copy; <?php echo date("Y"); ?> Matías Raco</p>
    </footer>

    <script src="build/js/app.js"></script>
</body>
</html>
