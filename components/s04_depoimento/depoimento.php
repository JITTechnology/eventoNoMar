<section id="incluso" class="incluso-adicional">
    <div class="incluso">
        <img  class="background-sobre-int backincluso"
            src="<?= get_template_directory_uri(); ?>/assets/img/s04_depoimento/incluso.webp"
            alt="foto do barco"
        >
        <div class="incluso-informacoes">
            <div class="incluso-informacoes-item">
                <p></p>
            </div>
        </div>
    </div>
    <div class="incluso">
        <img  class="background-sobre-int backincluso"
            src="<?= get_template_directory_uri(); ?>/assets/img/s04_depoimento/adicional.webp"
            alt="foto do barco"
        >
    </div>
    <div class="informacoes-Iincluso">
        <h1 class="titulo "><span class="fonte-diferente  fino">INCLUSO</span> <br> E ADICIONAIS </h1>
            <p>Ao contratar nossos serviços você terá direito a utilizar muitos benefícios e dependendo do <span class="grosso">seu evento contratar outros serviços adicionais. </span></p>
            <button class="botaotestegratis" onclick="window.location.href='https://app.licitta.com.br/register';" >  Saiba Mais </button>
        </div>
</section>

<style>
    .incluso-adicional{
        width: 100%;
        
    }


    .grosso{
        font-family: titulo !important;
    }
    .informacoes-Iincluso{
        text-align:baseline !important;
        display: flex;
        flex-direction: column;
        width: 30%;
    }

    .incluso-adicional{
        display: flex;
        flex-direction: row;
        gap: 50px;
        justify-content: center;
        align-items: center;
        margin-top: 100px;
    }
    .incluso{
        background: linear-gradient(
        to bottom,
        rgb(6, 46, 91) 0%,      /* topo transparente */
        rgba(6,46,91,0.98) 30%,  /* centro azul escuro */
        rgba(6,46,91,0.98) 70%,
        rgba(6,46,91,0.98) 100%     /* base transparente */
        ) !important;
        height: 600px;
        width: 20%;
        position: relative;
    
    }
    .background-sobre-int{
        object-fit: cover;
        width: 100%;
        height: 100%;
        background: linear-gradient(
        to bottom,
        rgb(6, 46, 91) 0%,      /* topo transparente */
        rgba(6,46,91,0.98) 30%,  /* centro azul escuro */
        rgba(6,46,91,0.98) 70%,
        rgba(6,46,91,0.98) 100%     /* base transparente */
        );
    }

    .backincluso{
        position:absolute;
    }

</style>