<section id="pacotes" class="pacotes-section">
  <img class="background-galeria-fotos" src="<?= get_template_directory_uri(); ?>/assets/img/07-pacotes/background5.webp" alt="fundo">
  <div class="pacotes-bg-overlay"></div>

  <div class="pacotes-container">
    <div class="pacotes-header">
      <h1>PACOTES</h1>
      <div class="subtitle">QUE CABEM NO SEU BOLSO</div>
    </div>

    <div class="pacotes-cards" role="list">
      <article class="pacote-card" role="listitem">
        <div class="pacote-img img1">
          <img class="cardimage" src="<?= get_template_directory_uri(); ?>/assets/img/07-pacotes/card1.webp" alt="Pacote 1 - navegação">
          <img class="background-card" src="<?= get_template_directory_uri(); ?>/assets/img/07-pacotes/padrao.webp" alt="">
        </div>
        <div class="pacote-content">
          <h2>3 A 4 HORAS DE <span>NAVEGAÇÃO</span></h2>
          <p>para casamentos, aniversários ou eventos corporativos e muita diversão.</p>
        </div>
      </article>

      <article class="pacote-card" role="listitem">
        <div class="pacote-img img2">
          <img class="cardimage" src="<?= get_template_directory_uri(); ?>/assets/img/07-pacotes/card2.webp" alt="Pacote 2 - estrutura completa">
          <img class="background-card" src="<?= get_template_directory_uri(); ?>/assets/img/07-pacotes/padrao.webp" alt="">
        </div>
        <div class="pacote-content">
          <h2>CURTA A <span>ESTRUTURA<br>COMPLETA</span></h2>
          <p>no porto com lancha disponível para passeios pela orla de Fortaleza/CE.</p>
        </div>
      </article>
    </div>

    <div class="pacote-barco" aria-hidden="true"></div>
  </div>

  <style>
    /* Basic reset */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    .pacotes-section { font-family: 'Montserrat', Arial, sans-serif; position: relative; overflow: hidden; min-height: 100vh;
      background: linear-gradient( to bottom, #1c39a0ff 0%, #123c7005 40% );
    }
    .background-galeria-fotos { position: absolute; inset: 0; width: 100%; height: 100%; z-index: 0; object-fit: cover; }
    .pacotes-bg-overlay { position: absolute; inset: 0; z-index: 1; }

    .pacotes-container {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 1300px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      align-items: flex-start; /* desktop: left aligned */
    }

    .pacotes-header { text-align: left; margin-bottom: 40px;margin-left:100px; }
    .pacotes-header h1 {
      font-size: 4rem;
      font-weight: 900;
      color: #fff;
      letter-spacing: .15em;
      text-shadow: 0 6px 30px rgba(4,50,86,.6);
    }
    .subtitle {
      margin-top: 13px;
      font-size: 1.5rem;
      font-weight: 500;
      color: #286fc8;
      background: #fff;
      padding: 7px 28px;
      border-radius: 6px;
      width: fit-content;
      box-shadow: 0 2px 12px rgba(0,0,0,.06);
      letter-spacing: .06em;
    }

    /* Cards container: horizontal scroll on small screens; left aligned */
    .pacotes-cards {
      display: flex;
      gap: 30px;
      padding-left:100px;
      margin-bottom: 40px;
      z-index: 3;
      align-items: flex-start;
      justify-content: flex-start; /* ensure children start from left */
      flex-wrap: nowrap;            /* important: don't wrap, allow horizontal scroll */
      width: 100%;                  /* take full width so it can't be centered by parent */
    }

    /* Individual card */
    .pacote-card {
      background: #0b297e;
      border-radius: 20px;
      width: 330px;
      min-width: 330px;            /* important for horizontal scroll on desktop-type widths */
      box-shadow: 0 6px 28px rgba(25,59,102,.55);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform .25s, box-shadow .25s;
      flex: 0 0 auto;              /* keep card size in scroll container */
      scroll-snap-align: start;
    }
    .pacote-card:hover {
      transform: translateY(-10px) scale(1.04);
      box-shadow: 0 14px 40px rgba(11,41,126,.8);
    }

    .pacote-img {
      position: relative;
      height: 260px;
      background: #888;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
      overflow: hidden;
    }
    .cardimage {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .background-card {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      width: 100%;
      height: auto;
      object-fit: cover;
      opacity: 0.98;
    }

    .pacote-content {
      color: #fff;
      padding: 28px 25px 30px;
      text-align: left;
      position: relative;
      z-index: 2;
    }
    .pacote-content h2 {
      font-size: 1.35rem;
      font-weight: 800;
      letter-spacing: .03em;
      margin-bottom: .7em;
      line-height: 1.15;
    }
    .pacote-content h2 span { font-weight: 900; color: #1aa0e5; }
    .pacote-content p { font-size: 1rem; color: #f5faff; }

    .pacote-barco { position: absolute; bottom: 0; right: 0; width: 480px; height: 585px; z-index: 10; pointer-events: none; }

    /* Responsive: rearrange and enable horizontal scrolling with snap on small screens */
    @media (max-width: 1050px) {
      .pacote-barco { width: 300px; height: 350px; }
    }

    @media (max-width: 820px) {
      /* IMPORTANT: keep container from centering the cards.
         align-items: stretch makes children (pacotes-cards) take full width, preventing centralization */
      .pacotes-container {
        align-items: stretch; /* was center — causes centering effect */
      }

      .pacotes-header {
        width: 100%;
        margin-left:0px;
        display:flex;
        justify-content:center;
        align-items:center;
        flex-direction:column;
      }
      .pacotes-header h1 { font-size: 2.3rem; text-align:center; }
      .subtitle { font-size: 1rem; margin-top: 10px; }

      /* enable smooth horizontal scrolling + snap on small screens */
      .pacotes-cards {
        gap: 16px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x mandatory;
        justify-content: flex-start;
        align-items: flex-start;
        width: 100%;             /* ensures the cards-wrapper spans the available width */
        scroll-padding-left: 12px; /* nicer first-card alignment when snapping */
      }

      /* each card should be a fixed block that doesn't shrink; use viewport-based width so it looks like a carousel */
      .pacote-card {
        width: 94vw;             /* card occupies most of the viewport width */
        min-width: 94vw;         /* prevents shrinking and keeps consistent snap width */
        max-width: 360px;        /* limits size on slightly larger phones */
        border-radius: 14px;
      }

      .pacote-img { height: 200px; }
      .pacote-content { padding: 20px; }
      .pacote-content h2 { font-size: 1.5rem; }
      .pacote-barco { display: none; }
    }

    @media (max-width: 410px) {
      .pacote-content p { font-size: .85rem; }
      .pacote-content h2 { margin-bottom: .5rem; }
    }

    /* Optional: nicer scroll thumb */
    .pacotes-cards::-webkit-scrollbar { height: 10px; }
    .pacotes-cards::-webkit-scrollbar-thumb { background: rgba(0,0,0,.15); border-radius: 999px; }
    .pacotes-cards::-webkit-scrollbar-track { background: transparent; }
  </style>

  <script>
    // Small enhancement: keyboard accessibility to focus cards and snap into view
    document.addEventListener('DOMContentLoaded', function () {
      const cards = document.querySelectorAll('.pacote-card');
      cards.forEach(card => {
        card.setAttribute('tabindex', '0'); // make focusable
        card.addEventListener('focus', () => { card.scrollIntoView({behavior: 'smooth', inline: 'start'}); });
      });

      // Force initial scroll to the left (fixes some browsers that keep previous scroll)
      const wrapper = document.querySelector('.pacotes-cards');
      if (wrapper) wrapper.scrollLeft = 0;
    });
  </script>
</section>