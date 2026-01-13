<section id="hero" class="hero">

    <div class="informacoes">
        <img class="logo-hero" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/logo.webp" alt="imagem de fundo do barco.">
        <div class="fortaleza">
            <h1 class="titulo" style="color: #fff;"><span class="d01">Viva momentos únicos</span> <span class="d02">SOBRE AS ÁGUAS DE </span> <br> <span class="d03">FORTALEZA</span></h1>
        </div>
        <div class="botoes">
            <button class="botaotestegratis b-hero" onclick="window.open('https://wa.link/63646a', '_blank');" > <img class="IconeBotao" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/whatsapp-svgrepo-com.svg" alt="ícone Whatssap"> WhatsApp </button>
            <button class="botaotestegratis b-hero" onclick="window.open('https://www.instagram.com/eventonomar/', '_blank');" > <img class="IconeBotao" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/instagram-icon-svgrepo-com.svg" alt="ícone Whatssap"> Instagram </button>
        </div>
        
        
    </div>
    <div class="imagem-hero">
        <img src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/background.webp" alt="imagem de fundo do barco.">
    </div>
</section>

<style>
    .b-hero{
        width: 100% !important;
    }
    .fortaleza .titulo{
        @media (max-width: 580px),
                (max-width: 900px) and (max-height: 730px) {
            margin:0px !important;
        }
    }
    .hero{
        @media (max-width: 580px),
                (max-width: 900px) and (max-height: 730px) {
            height:100vh !important;
        }
    }

    .d032{
        text-shadow: none !important;
        -webkit-text-stroke: 2px #ffffffff;
        fill:white;font-size="60" ;fill="black" ;stroke="white" ;stroke-width="0.5" ;paint-order="stroke";

    }

    .title-hero{
        position:absolute;
        bottom:0;
        color:white !important;
        transform: scale(1.02);
    }

    .fortaleza{
        position: relative;
    }

    .logo-hero{
        height:100px;
        @media (max-width: 580px),
                (max-width: 900px) and (max-height: 730px) {
            height:50px;
        }

        @media (max-width: 856px) {
            height:45px;
        }
        
    }

    .imagem-hero{
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: -1;
    }

    .d01{
        background-color: white;
        color: black;
        font-family:fino;
        padding: 5px;
        border-radius: 5px;
        font-size: 2rem;

        @media  (max-width: 580px),
                (max-width: 900px) and (max-height: 730px) {
            font-size: 0.7rem !important;
            border-radius: 5px;
            padding: 2px;
        }

        @media (max-width: 856px) {
            height:45px;
            font-size: 1rem;
            border-radius: 5px;
            padding: 2px;
        }
        
    }

    .d02{
        text-shadow: 2px 2px 2px black;
        font-size: 2rem;
        @media (max-width: 580px),
                (max-width: 900px) and (max-height: 730px) {
            font-size: 0.7rem !important;
        }
        @media (max-width: 856px) {
            font-size: 0.9rem;
        }
    }

    .d03{
        text-shadow: 2px 2px 2px black;
        font-family: decorativa;
        font-size: 10rem;
        @media (max-width: 580px),
                (max-width: 900px) and (max-height: 730px) {
            font-size: 3.5rem !important;
        }
        @media (max-width: 856px) {
            font-size: 6rem;
        }
    }
    
    .IconeBotao{
        width: 24px;
        height: 24px;
        margin-right: 10px;
        filter: invert(100%) sepia(0%) saturate(0%) hue-rotate(117deg) brightness(103%) contrast(103%);
        @media (max-width:568px),
                (max-width: 900px) and (max-height: 730px) {
		    height: 15px !important;
	    }
    }

    .botoes{
        display: flex;
        align-items:center;
        justify-content:center;
        flex-direction: row;
        width: 100%;
        gap: 20px;
        @media (max-width: 580px),
                (max-width: 900px) and (max-height: 730px) {
            width:100%;
        }
    }

    .site-header-inner{
        padding-left:0px;
    }

    .site-header{
        padding-left:0px;
    }

    


</style>