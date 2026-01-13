<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style> body { margin: 0; font-family: 'Poppins', sans-serif; background-color: #fff; } section#mapa-section { display: flex; position: relative; align-items: center; justify-content: space-between; width: 100%; height: 400px; margin-top:200px; margin-bottom:100px; /* Usando media query padrão */ @media (max-width:870px) { flex-direction: column; height: 500px; justify-content:center; } } /* ====== LADO ESQUERDO ====== */ .mapa-left { flex:1; height:100%; background: linear-gradient(to bottom, #0a2a6c, #1f5ae0); display: flex; align-items: center; justify-content: center; gap: 20px; @media (max-width:1094px) { justify-content: flex-start; padding-top:20px; width: 100%; } @media (max-width:870px) { flex-direction:column; justify-content: flex-start; padding-top:20px; width: 100%; } } .card { background: #fff; border-radius: 20px; width: 180px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.25); transition: transform 0.3s; @media (max-width:870px) { border-radius: 5px; height:80px; width: 90%; } } .card:hover { transform: translateY(-10px); } .card img { width: 100%; height: 200px; object-fit: cover; @media (max-width:870px) { height:50%; } } .card ul { list-style: none; padding: 10px 15px; margin: 0; } .card li { color: #0033cc; font-size: 14px; font-weight: 500; margin-bottom: 5px; } /* ====== CENTRO (Barco) ====== */ /* O CSS para .mapa-center e .mapa-svg foi removido pois os elementos não existem mais. */ /* ====== DIREITA (Mapa) ====== */ .mapa-right { flex: 1; position: relative; height: 100%; z-index: 1; @media (max-width:870px) { width: 100%; } } /* Este CSS garante que o iframe preencha o container */ .mapa-right iframe { border: none; width: 100%; height: 100%; } /* ====== CSS DO BARCO ====== */ .barco-localizacao{ position:absolute; left: 50%; transform: translate(-50%, 0); z-index: 10; height:170%; pointer-events: none; /* Impede o barco de bloquear cliques no mapa */ @media (max-width:870px) { height:70vw; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(90deg); } @media (max-width:580px) { height:100vw; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(90deg); } } /* CSS removido para os textos SVG (#text-fill, #text-stroke, #text-middle) */ </style>
</head>

<body>

<section id="mapa-section">

  <img class="barco-localizacao" 
       src="<?= get_template_directory_uri(); ?>/assets/img/08-localizacao/barco.webp" 
       alt="Barco" />

  <div class="mapa-left">

    <!-- CARD: Mucuripe -->
    <div class="card"
         data-map="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7960.631201898235!2d-38.4915!3d-3.7225!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7c748e3e3a9cdb%3A0x3d546e8d9f82b3bb!2sMucuripe!5e0!3m2!1spt-BR!2sbr!4v1762957777777">
      <img src="<?= get_template_directory_uri(); ?>/assets/img/08-localizacao/praia-mucuripe.webp" alt="Mucuripe">
      <ul><li>Mucuripe</li></ul>
    </div>

    <!-- CARD: Praia de Iracema -->
    <div class="card"
         data-map="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7962.817240745438!2d-38.520659713702074!3d-3.720725528744241!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7c74846ef10cb9b%3A0x552177f0f96cc058!2sPraia%20de%20Iracema%2C%20Fortaleza%20-%20CE!5e0!3m2!1spt-BR!2sbr!4v1762956983302">
      <img src="<?= get_template_directory_uri(); ?>/assets/img/08-localizacao/praia-iracema.webp" alt="Praia de Iracema">
      <ul><li>Praia de Iracema</li></ul>
    </div>

  </div>

  <div id="map" class="mapa-right">
    <iframe id="iframe-map"
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7962.817240745438!2d-38.520659713702074!3d-3.720725528744241!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7c74846ef10cb9b%3A0x552177f0f96cc058!2sPraia de Iracema%2C Fortaleza - CE!5e0!3m2!1spt-BR!2sbr!4v1762956983302">
    </iframe>
  </div>

</section>

<!-- ========== JS PARA TROCAR O MAPA ========== -->
<script>
document.querySelectorAll('.card').forEach(card => {
  card.addEventListener('click', function() {
    const newMap = this.getAttribute('data-map');
    const iframe = document.getElementById('iframe-map');

    iframe.src = newMap;   // Altera o mapa 🎯
  });
});
</script>

</body>
</html>
