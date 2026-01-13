<section id="contato" class="prefooter">
    <img class="background-galeria-fotos" src="<?= get_template_directory_uri(); ?>/assets/img/09-prefooter/background.webp" alt="ícone Whatssap">
    <div class="logo"><img class="logo-prefooter" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/logo.webp" alt="ícone Whatssap"></div>
    <div class="prefooter-informacoes">
        <h1>Fale conosco agora e faça seu <span>evento ser algo inesquecível!<span></h1>
        <div class="botoes">
            <button class="botaotestegratis" onclick="window.open('https://wa.link/63646a', '_blank');"> 
                <img class="IconeBotao" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/whatsapp-svgrepo-com.svg" alt="ícone Whatssap"> WhatsApp 
            </button>
            <button class="botaotestegratis" onclick="window.open('https://www.instagram.com/eventonomar/', '_blank');"> <img class="IconeBotao" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/instagram-icon-svgrepo-com.svg" alt="ícone Whatssap"> Instagram </button>
        </div>
    </div>


</section>

<style>
    .logo-prefooter{
        width: 100%;
        height:100%;
    }
    .prefooter{
        margin-top:200px;
        width:100%;
        position:relative;
        background: linear-gradient( to left, #000000ff 0%, #123c7005 100% );
        display:flex;
        justify-content:center;
        align-items:center;
        padding-top:100px;
        padding-bottom:100px;
        @media (max-width:1187px) {
            flex-direction:column;
            margin-top:100px;
            
        }
    }
    .prefooter .logo{
        height:50% !important;
        margin-left:100px;
        @media (max-width:1187px) {
            height: 60px !important;
            margin:0;
        }
    }
    .prefooter-informacoes{
        width: 30%;
         @media (max-width:1187px) {
            width: 80%;
        }
    }
    .prefooter-informacoes h1{
        color:white;
        margin-left:100px;
        @media (max-width:1187px) {
            margin-left:0px;
            text-align:center;
        }
    }
    .prefooter-informacoes span{
        font-family:fino !important;
    }
    .prefooter-informacoes .botoes{
        justify-content:start;
        margin-left:100px;
        @media (max-width:1187px) {
            margin-left:0px;
            justify-content:center;
        }
    }
</style>