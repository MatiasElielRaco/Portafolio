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
                <h1 class="presentation__title">¡Hola! Soy Matías Raco</h1>
                <p class="presentation__description">Desarrollador web apasionado por crear aplicaciones y sitios web interactivos.</p>
            </div>
        </section>

        <section class="projects" id="projects">
            <h2 class="projects__title">Proyectos</h2>
            <div class="projects__grid">
                <div class="projects__card">
                    <div class="projects__card--info">
                        <span class="projects__card--title">AdminStock</span>
                        <p>Descripción breve del proyecto 1.</p>
                    </div>
                    <a href="https://proyecto1.com" class="projects__card--link" target="_blank">Ver sitio</a>
                </div>
                <div class="projects__card">
                    <div class="projects__card--info">
                        <span class="projects__card--title">DevWebcamp</span>
                        <p>Descripción breve del proyecto 2.</p>
                    </div>
                    <a href="https://proyecto2.com" class="projects__card--link" target="_blank">Ver sitio</a>
                </div>
                <div class="projects__card">
                    <div class="projects__card--info">
                        <span class="projects__card--title">BrainCentre</span>
                        <p>Descripción breve del proyecto 3.</p>
                    </div>
                    <a href="https://proyecto3.com" class="projects__card--link" target="_blank">Ver sitio</a>
                </div>
                <div class="projects__card">
                    <div class="projects__card--info">
                        <span class="projects__card--title">UpTask</span>
                        <p>Descripción breve del proyecto 4.</p>
                    </div>
                    <a href="https://proyecto4.com" class="projects__card--link" target="_blank">Ver sitio</a>
                </div>
                <div class="projects__card">
                    <div class="projects__card--info">
                        <span class="projects__card--title">AppSalon</span>
                        <p>Descripción breve del proyecto 5.</p>
                    </div>
                    <a href="https://proyecto5.com" class="projects__card--link" target="_blank">Ver sitio</a>
                </div>
            </div>
        </section>

        <section id="skills" class="skills">
            <h2 class="skills__title">Habilidades</h2>
            <div class="skills__list">
                <img src="build/img/html5.svg" alt="HTML5" title="HTML5">
                <img src="build/img/sass.svg" alt="Sass" title="Sass">
                <img src="build/img/js.svg" alt="JavaScript" title="JavaScript">
                <img src="build/img/php.svg" alt="PHP" title="PHP">
                <img src="build/img/mysql.svg" alt="MySQL" title="MySQL">
            </div>
            <ul>
                <li>HTML</li>
                <li>Sass</li>
                <li>JavaScript</li>
                <li>PHP</li>
                <li>MySQL</li>
            </ul>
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
