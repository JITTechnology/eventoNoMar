<?php
// Substitua com suas imagens reais (DB, ACF etc.)
$images = [
    ['src' => '/assets/img/s04_depoimento/bar.webp', 'alt' => 'Bar personalizado 1', 'name' => 'Bar'],
    ['src' => '/assets/img/s04_depoimento/plataforma.webp', 'alt' => 'Bar personalizado 2', 'name' => 'Plataformas'],
    ['src' => '/assets/img/s04_depoimento/lancha2.webp', 'alt' => 'Bar personalizado 3', 'name' => 'Lancha'],
    ['src' => '/assets/img/s04_depoimento/adicional.webp', 'alt' => 'Bar personalizado 4', 'name' => 'Cozinha'],
    ['src' => '/assets/img/s04_depoimento/espaco.webp', 'alt' => 'Bar personalizado 5', 'name' => 'Espaço para eventos'],
    ['src' => '/assets/img/s04_depoimento/banho.webp', 'alt' => 'Bar personalizado 5', 'name' => 'Espaço para banho'],
    ['src' => '/assets/img/s04_depoimento/gerador.webp', 'alt' => 'Bar personalizado 5', 'name' => 'Energia e gerador'],
];
$initialIndex = 1;

foreach ( $images as &$img ) {
    $img['src'] = trailingslashit( get_template_directory_uri() ) . ltrim( $img['src'], '/' );
}
unset( $img ); // importantíssimo: remove referência residual


?>
<section id="incluso" class="incluso-adicionais">
  <div class="incluso-wrapper">
    <!-- Slider (com seletor DENTRO do slider) -->
    <div class="incluso-slider">
      <div class="incluso-main-image" aria-live="polite" tabindex="0">
        <div class="filtro"></div>
        <img id="incluso-main-img"
             src="<?php echo esc_url( $images[$initialIndex]['src'] ); ?>"
             alt="<?php echo esc_attr( $images[$initialIndex]['alt'] ); ?>"
             loading="lazy">
        <div class="container-info">
          <div class="informacoes-controles">
            <div class="incluso-labels">
              <div class="incluso-top-label">
                INCLUSOS
                <div class="botoes-cont">
                  <button class="incluso-nav-btn prev" id="incluso-prev" aria-label="Anterior" type="button">&lsaquo;</button>
                  <button class="incluso-nav-btn next" id="incluso-next" aria-label="Próximo" type="button">&rsaquo;</button>
                </div>
              </div>
              <div class="incluso-subtitle" id="incluso-current-name">
                <?php echo esc_html( $images[$initialIndex]['name'] ); ?>
              </div>
            </div>
            <div class="incluso-thumbs-inside" id="incluso-thumbs" role="tablist" aria-label="Selecionar imagem">
              <?php foreach ( $images as $i => $img ): ?>
                <button class="thumb-btn <?php echo ( $i === $initialIndex ) ? 'active' : ''; ?>"
                        type="button"
                        data-index="<?php echo esc_attr( $i ); ?>"
                        aria-selected="<?php echo ( $i === $initialIndex ) ? 'true' : 'false'; ?>"
                        role="tab"
                        title="<?php echo esc_attr( $img['name'] ); ?>">
                  <img src="<?php echo esc_url( $img['src'] ); ?>"
                      alt="<?php echo esc_attr( $img['alt'] ); ?>"
                      loading="lazy">
                </button>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Seletor mobile (scroll horizontal) também dentro do slider, mas mostra somente em mobile -->
        <div class="incluso-thumbs-mobile-inside" id="incluso-thumbs-mobile" aria-hidden="true">
          <?php foreach ( $images as $i => $img ): ?>
            <button class="thumb-mobile-btn <?php echo ( $i === $initialIndex ) ? 'active' : ''; ?>"
                    type="button"
                    data-index="<?php echo esc_attr( $i ); ?>"
                    title="<?php echo esc_attr( $img['name'] ); ?>">
              <img src="<?php echo esc_url( $img['src'] ); ?>"
                   alt="<?php echo esc_attr( $img['alt'] ); ?>"
                   loading="lazy">
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Lado direito: texto e botão -->
    <aside class="incluso-info">
      <h2>INCLUSO<br><span>E ADICIONAIS</span></h2>
      <p>
        Ao contratar nossos serviços você terá direito a utilizar muitos benefícios e dependendo do
        seu evento contratar outros <strong>serviços adicionais</strong>.
      </p>
    </aside>
  </div>

  <script>
    (function () {
      const images = <?php echo json_encode( $images ); ?>;
      let currentIndex = <?php echo json_encode( $initialIndex ); ?>;

      const mainImg = document.getElementById('incluso-main-img');
      const currentNameEl = document.getElementById('incluso-current-name');
      const thumbs = document.getElementById('incluso-thumbs');
      const thumbsMobile = document.getElementById('incluso-thumbs-mobile');
      const prevBtn = document.getElementById('incluso-prev');
      const nextBtn = document.getElementById('incluso-next');

      function setActive(index, { focus = false } = {}) {
        if (index < 0) index = images.length - 1;
        if (index >= images.length) index = 0;
        const item = images[index];

        // Adiciona o efeito de fade-out
        mainImg.classList.add('fade-out');

        // Aguarda o fim da animação de saída antes de trocar o src
        setTimeout(() => {
          mainImg.src = item.src;
          mainImg.alt = item.alt;
          currentNameEl.textContent = item.name;

          // Quando a imagem carregar, faz o fade-in
          mainImg.onload = () => {
            mainImg.classList.remove('fade-out');
          };
        }, 300); // mesmo tempo da animação (0.3s)

        currentIndex = index;

        // Atualiza thumbs desktop
        const thumbButtons = thumbs.querySelectorAll('.thumb-btn');
        thumbButtons.forEach(btn => {
          const idx = Number(btn.dataset.index);
          const isActive = idx === index;
          btn.classList.toggle('active', isActive);
          btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
          if (isActive && focus) {
            // Usar preventScroll para evitar que o browser role a página para o elemento focado
            try {
              btn.focus({ preventScroll: true });
            } catch (e) {
              // fallback para navegadores que não suportam a opção
              btn.focus();
            }
          }
        });

        // Atualiza thumbs mobile
        const mobileButtons = thumbsMobile.querySelectorAll('.thumb-mobile-btn');
        mobileButtons.forEach(btn => {
          const idx = Number(btn.dataset.index);
          btn.classList.toggle('active', idx === index);
          // Não forçar foco verticalmente no mobile aqui (evita jump). Se quiser focar, use preventScroll.
        });
      }

      // Delegation para thumbs desktop
      thumbs.addEventListener('click', function (e) {
        const btn = e.target.closest('.thumb-btn');
        if (!btn) return;
        const idx = Number(btn.dataset.index);
        setActive(idx, { focus: true });
      });

      // Delegation para thumbs mobile
      thumbsMobile.addEventListener('click', function (e) {
        const btn = e.target.closest('.thumb-mobile-btn');
        if (!btn) return;
        const idx = Number(btn.dataset.index);

        // Não solicitar foco que provoque scroll; apenas atualizar estado visual
        setActive(idx, { focus: false });

        // Fazer scroll horizontal suave sem deslocamento vertical (block: 'nearest')
        try {
          btn.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
        } catch (err) {
          // fallback simples
          btn.scrollIntoView();
        }

        // Se quiser focar por questões de acessibilidade sem causar scroll:
        try {
          btn.focus({ preventScroll: true });
        } catch (err) {
          // fallback: não focar
        }
      });

      prevBtn.addEventListener('click', () => setActive(currentIndex - 1, { focus: true }));
      nextBtn.addEventListener('click', () => setActive(currentIndex + 1, { focus: true }));

      // Keyboard navigation quando o wrapper tem foco
      document.querySelector('.incluso-wrapper').addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') setActive(currentIndex - 1);
        else if (e.key === 'ArrowRight') setActive(currentIndex + 1);
      });

      // Touch swipe simples
      let startX = 0;
      mainImg.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
      }, { passive: true });
      mainImg.addEventListener('touchend', (e) => {
        const endX = (e.changedTouches && e.changedTouches[0].clientX) || 0;
        const diff = endX - startX;
        if (diff > 30) setActive(currentIndex - 1);
        else if (diff < -30) setActive(currentIndex + 1);
      });

      setActive(currentIndex);

      window.__incluso = { setActive };
    })();
  </script>

  <style>
    .informacoes-controles{
      position: relative;
      width: 100%;
      height:100%;
    }
    .container-info{
      position:absolute;
      top:0;
      right:0;
      width: 70%;
      height:100%;
      @media (max-width: 1378px) {
        width:90%;
      }
    }
    /* Container e alinhamento: slider encostado à esquerda */
    .incluso-adicionais { font-family: "Helvetica Neue", Arial, sans-serif; color: #111; margin-bottom:100px; }
    .incluso-wrapper {
      display: flex;
      gap: 40px;
      align-items: center;
      justify-content:center;
      width: 100%;
      margin-top:100px;
    }

    .incluso-main-img{
      background: linear-gradient(to bottom, #00126dec 10%, #2448dad0 40%,#2448da00 100%);

    }

    .filtro{
      background: linear-gradient(to left, #010103b4 0%, rgba(0, 0, 0, 0) 100%);
      width: 100%;
      height:100%;
      position: absolute;
      z-index: 8;

      @media (max-width:568px) {
        background: linear-gradient(to right, #010103 0%, #010103c0 30%, rgba(0, 0, 0, 0) 100%);
      }
    }

    /* Faz o slider "encostado" à esquerda — remover margem/padding padrão e controlar largura */
    .incluso-slider { width: 50%; position: relative; margin: 0; }
    .incluso-main-image {
      position: relative;
      border-radius: 8px;
      overflow: hidden;
      background: #000;
      margin-left: 0;
    }
    .incluso-main-image img {
      width: 100%;
      height: auto;
      display: block;
      object-fit: cover;
      aspect-ratio: 16/10;
    }

    /* Labels sobre a imagem */
    .incluso-labels {
      position: absolute;
      z-index: 9;
      left: 0;
      width:100%;
      bottom: 110px; /* espaço para thumbs dentro do slider */
      color: #fff;
      text-shadow: 0 1px 3px rgba(0,0,0,0.6);
         border-bottom-style: solid;
    }
    .incluso-top-label {
      font-weight: 800; font-size: 60px; letter-spacing: 0.5px; font-family:titulo; display:flex; flex-direction:row;  
      @media (max-width:568px) {
		    padding-inline-start: 0px;
	    } 
    }
    .incluso-subtitle { font-weight: 700; font-size: 40px; letter-spacing: 0.6px;width:100%; }
    .botoes-cont{
        display:flex;
        flex-direction:row;
        justify-content:center;
        align-items:center;
        margin-left:30px;
        @media (max-width:568px) {
          margin-left:10px;
        }
    }
    /* Botões de navegação sobre a imagem */
    .incluso-nav-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: none;
      background: rgba(255,255,255,0.9);
      color: #111;
      font-size: 20px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      margin:10px;
    }
    .incluso-nav-btn.prev { left: 14px; }
    .incluso-nav-btn.next { right: 14px; }
    .incluso-nav-btn:focus { outline: 2px solid #0747a6; }
    .info-incluso-adicionais{width: 50%; height:50%; position: absolute;}

    /* Thumbnails INSIDE (desktop) - posicionadas sobre a parte inferior da imagem */
    .incluso-thumbs-inside {
      position: absolute;
      z-index: 9;
      left: 0px;
      right: 0px;
      bottom: 0px;
      display: flex;
      gap: 10px; /* ficam encostadas à direita do bloco interno */
      padding-bottom: 30px;
      padding-right:30px;
      border-radius: 6px;
      pointer-events: auto;
    }
    .thumb-btn {
      border: 2px solid transparent;
      border-radius: 6px;
      overflow: hidden;
      padding: 0;
      background: rgba(255,255,255,0.06);
      cursor: pointer;
      width: 72px;
      height: 56px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
    .thumb-btn img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .thumb-btn.active { border-color: #ffffffff; box-shadow: 0 4px 10px rgba(11,74,166,0.22); }
    .thumb-btn:focus { outline: 2px solid #ffffffff; }

    /* Thumbs mobile INSIDE: linha rolável mostrada só em mobile */
    .incluso-thumbs-mobile-inside {
      display: none;
      position: absolute;
      left: 12px;
      right: 12px;
      bottom: 10px;
      gap: 8px;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      padding: 6px;
      z-index: 10;
    }
    .incluso-thumbs-mobile-inside::-webkit-scrollbar { display: none; }
    .thumb-mobile-btn {
      flex: 0 0 auto;
      width: 64px;
      height: 64px;
      border-radius: 8px;
      border: 2px solid transparent;
      overflow: hidden;
      padding: 0;
      background: rgba(255,255,255,0.04);
      cursor: pointer;
    }
    .thumb-mobile-btn img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .thumb-mobile-btn.active { border-color: #ffffffff; box-shadow: 0 4px 10px rgba(255, 255, 255, 0.22); }

    /* Lado direito info (permanece igual) */
    .incluso-info { flex: 0 0 36%;}
    .incluso-info h2 { font-size: 34px; margin: 0 0 14px 0; line-height: 1.05; }
    .incluso-info h2 span { font-weight: 300; display: block; margin-top: 6px; }
    .incluso-info p { color: #333; line-height: 1.6; }
    .btn-saiba { display: inline-block; margin-top: 18px; background: #163a7a; color: #fff; padding: 10px 16px; border-radius: 6px; text-decoration: none; font-weight: 700; font-size: 13px; }

    /* Responsividade: mobile mostra thumbs mobile dentro do slider, e slider fica full width acima do conteúdo */
    @media (max-width: 1378px) {
      .incluso-wrapper { gap: 18px; padding: 16px; }
      .incluso-info {  } /* opcional: esconder texto lateral em telas pequenas */
    }

    @media (max-width: 1378px) {
      .incluso-wrapper { flex-direction: column; }
      .incluso-slider { 
        width: 100%; 
      }
      .incluso-main-image img { aspect-ratio: 4/3; }

      /* esconder desktop thumbs e mostrar mobile thumbs (ambas dentro do slider) */
      .incluso-thumbs-inside { display: none; }
      .incluso-thumbs-mobile-inside { display: flex; }

      .incluso-labels { right: 12px; bottom: 120px; width:100% }
      .incluso-top-label { font-size: 25px; align-items:flex-end }
      .incluso-subtitle { font-size: 25px; }
    }
    /* ===== Transição suave da imagem principal ===== */
    #incluso-main-img {
      transition: opacity 0.3s ease-in-out;
      opacity: 1;

      @media (max-width: 1378px) {
        height:80vh!important;
      }
    }

    #incluso-main-img.fade-out {
      opacity: 0;
    }

  </style>
</section>