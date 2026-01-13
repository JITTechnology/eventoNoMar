<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/assets/favicon.png" type="image/x-icon" sizes="32x32">
  <title>É Vento no Mar</title>

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

  <header id="site-header" class="site-header">
    <div class="site-header-inner">
      <div class="site-branding">
        <a href="#hero"><img class="LogoHeader"
        src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/logo.webp"
        alt="logo: é vento no mar"> </a>
      <div class="header-infos">
        <a href="#sobre">Sobre</a>
        <a href="#incluso">Incluso</a>
        <a href="#fotos">Fotos</a>
        <a href="#pacotes">Pacotes</a>
        <a href="#mapa-section">Localização</a>
        <a href="#contato">Contato</a>
      </div>
        <img id="menu-toggle" class="menuheader" 
        src="<?= get_template_directory_uri(); ?>/assets/img/header/menu.webp"
        alt="Menu de navegação">
      </div>

      <nav class="site-navigation">
        <?php
        if ( has_nav_menu( 'primary' ) ) {
          wp_nav_menu(array('theme_location' => 'primary', 'container' => false));
        }
        ?>
      </nav>
    </div>
  </header>
  
  <div id="mobile-menu" class="mobile-menu">
    <div id="close-menu-btn" class="close-btn">X</div>

    <div class="mobile-menu-inner">
        <a href="#sobre">Sobre</a>
        <a href="#incluso">Incluso</a>
        <a href="#fotos">Fotos</a>
        <a href="#pacotes">Pacotes</a>
        <a href="#mapa-section">Localização</a>
        <a href="#contato">Contato</a>
    </div>
  </div>


  <style>
    /* -------------------------------------- */
    /* ESTILOS BASE E FIXOS                   */
    /* -------------------------------------- */
    html, body {
        scroll-behavior: smooth !important; 
        /* Ajuste para o header fixo */
    }

    .close-menu-btn{
      font-family:titulo;
    }
    
    .site-header{
        position:fixed;
        display:flex;
        align-items:center;
        justify-content:center;
        top:0;
        left:0;
        width:100%;
        z-index:9999;
        padding: 20px;
        background-color: rgba(0,0,0,0); /* transparente no topo */
        transition: background-color 350ms ease, box-shadow 350ms ease;
        -webkit-backdrop-filter: none;
        backdrop-filter: none;
    }

    .site-header-inner{
        display:flex;
        align-items:center;
        justify-content:center;
        width: 100%; 
        max-width: 1200px; 
        margin: 0 auto;
    }

    .site-header.scrolled{
        background-color: #010b32ff; /* ciano */
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
    }
    
    .site-branding{
        display:flex;
        flex-direction:row;
        justify-content:center;
        align-items:center;
        gap:30px;
    }

    .LogoHeader{
        width: 150px;
        margin-right: 50px; 
    }

    .site-navigation{ /* menu simples */
        display:flex;
        align-items:center;
    }

    /* -------------------------------------- */
    /* ESTILOS DA NAVEGAÇÃO DESKTOP           */
    /* -------------------------------------- */
    .header-infos{
        display:flex;
        flex-direction:row;
        gap:30px;
    }
    
    .header-infos a{
        color:white;
        font-size:0.8rem !important;
        cursor: pointer;
        font-family:titulo;
        text-decoration: none; /* Remove sublinhado */
        transition: color 0.2s ease;
    }
    
    .header-infos a:hover {
        color: #ddd; /* Um leve hover para desktop */
    }


    /* -------------------------------------- */
    /* ESTILOS DO MENU MOBILE LATERAL (NOVO)  */
    /* -------------------------------------- */
    .mobile-menu {
        position: fixed;
        top: 0;
        right: -300px; /* Esconde o menu para a direita */
        width: 300px;
        height: 100%;
        background-color: #010b32; /* Cor de fundo do menu lateral */
        z-index: 10000;
        box-shadow: -4px 0 10px rgba(0, 0, 0, 0.5);
        transition: right 0.35s ease-in-out;
        display: none; 
    }

    .mobile-menu.open {
        right: 0; 
    }

    /* NOVO ESTILO PARA O BOTÃO FECHAR */
    .close-btn {
        position: absolute;
        top: 25px; /* Posição no topo */
        right: 25px; /* Posição na direita */
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        line-height: 1; /* Alinha o "X" corretamente */
        opacity: 0.8;
        transition: opacity 0.2s;
        z-index: 10001;
    }

    .close-btn:hover {
        opacity: 1;
    }

    .mobile-menu-inner {
        display: flex;
        flex-direction: column;
        padding: 100px 30px 30px; 
    }

    .mobile-menu a {
        color: white;
        text-decoration: none;
        padding: 15px 0;
        font-size: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        text-transform: uppercase;
        font-family: titulo;
    }
    .menuheader{
            display:none !important; 
            height:20px;
            cursor: pointer;
    }

    /* -------------------------------------- */
    /* RESPONSIVIDADE (580px)                 */
    /* -------------------------------------- */
    @media (max-width: 970px) {
        
        .LogoHeader{
            width: 100px;
            margin-right: 0; 
        }
        
        .header-infos{
            display:none !important; 
        }
        
        .menuheader{
            display:block !important; 
            height:20px;
            cursor: pointer;
        }

        .mobile-menu {
            display: block; 
        }
    }
    
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // ------------------------------------
      // FUNCIONALIDADE: Header Scrolled
      // ------------------------------------
      const header = document.getElementById('site-header');
      const scrollPoint = 50; 

      function updateHeaderClass() {
        if (window.scrollY > scrollPoint) {
          header.classList.add('scrolled');
        } else {
          header.classList.remove('scrolled');
        }
      }
      window.addEventListener('scroll', updateHeaderClass);
      updateHeaderClass();

      // ------------------------------------
      // FUNCIONALIDADE: Menu Mobile
      // ------------------------------------
      const menuToggle = document.getElementById('menu-toggle');
      const mobileMenu = document.getElementById('mobile-menu');
      // NOVO: Seleciona o botão de fechar
      const closeMenuBtn = document.getElementById('close-menu-btn'); 
      const mobileLinks = mobileMenu.querySelectorAll('a');
      
      // Função para fechar o menu (reutilizável)
      function closeMobileMenu() {
        mobileMenu.classList.remove('open');
        document.body.classList.remove('menu-open');
      }

      // Abre o menu ao clicar no ícone de hambúrguer
      menuToggle.addEventListener('click', function() {
          mobileMenu.classList.toggle('open');
          document.body.classList.toggle('menu-open'); 
      });

      // NOVO: Fecha o menu ao clicar no X
      closeMenuBtn.addEventListener('click', closeMobileMenu);

      // Fecha o menu ao clicar em qualquer link
      mobileLinks.forEach(link => {
          link.addEventListener('click', closeMobileMenu);
      });
    });
  </script>

  <?php wp_footer(); ?>
</body>
</html>