// Scroll suave en los enlaces del nav
document.querySelectorAll('.navbar__links a').forEach(enlace => {
  enlace.addEventListener('click', function(e) {
    const destino = document.querySelector(this.getAttribute('href'));
    if(destino) {
      e.preventDefault();
      // Si es el enlace de Inicio, vuelve arriba
      if(this.getAttribute('href') === '#presentation') {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else {
        destino.scrollIntoView({ behavior: 'smooth' });
      }
    }
  });
});

// Navbar fija al hacer scroll
window.addEventListener('scroll', () => {
  const navbar = document.querySelector('.navbar');
  if(navbar) {
    if(window.scrollY > 80) {
      navbar.classList.add('navbar--fixed');
    } else {
      navbar.classList.remove('navbar--fixed');
    }
  }
});

// Modo claro/oscuro usando el botón del HTML
const btnModo = document.getElementById('btn-modo');
btnModo.addEventListener('click', () => {
  document.body.classList.toggle('modo-claro');
  btnModo.textContent = document.body.classList.contains('modo-claro') ? '☀️' : '🌙';
});