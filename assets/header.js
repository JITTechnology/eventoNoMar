// Header fade-in/out on scroll
// Adiciona/remova a classe "scrolled" no #site-header quando o usuário rola a página
(function(){
  const header = document.getElementById('site-header');
  if (!header) return;

  const threshold = 30; // px: quando passar esse valor, mostrar o fundo ciano
  let lastKnownScrollY = 0;
  let ticking = false;

  function update() {
    if (lastKnownScrollY > threshold) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  }

  function onScroll() {
    lastKnownScrollY = window.scrollY || window.pageYOffset;
    if (!ticking) {
      window.requestAnimationFrame(function() {
        update();
        ticking = false;
      });
      ticking = true;
    }
  }

  window.addEventListener('scroll', onScroll, {passive:true});
  // garante estado correto ao carregar
  onScroll();
})();
