

<section id="sobre" class="funcionamento">
   
    <div class="informacoes-sobre">
    <h1 class="titulo funcionamento-titulo branco"><span class="fonte-diferente branco fino">Somos um serviço localizado em Fortaleza/CE </span> <br> focado em realização de eventos em alto-mar! </h1>
        <div class="bloco-texto-sobre">
            <p class="texto-bloco-texto-sobre">Com bar exclusivo, suítes aconchegantes e espaço amplo para 60 pessoas.</p>
            <p class="texto-bloco-texto-sobre">É Vento no Mar transforma qualquer ocasião em um evento memorável.</p>
        </div>
    </div>
     <img  class="logo-sobre"
        src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/logo.webp"
        alt="foto do barco"
    >
    <div class="background-sobre">
        <img  class="background-sobre-int"
        src="<?= get_template_directory_uri(); ?>/assets/img/s02_aumente/back.webp"
        alt="foto do barco">

    </div>
     
</section>

<style>

    .background-sobre-int{
        object-fit: cover;
        width: 100%;
        height: 100%;
    }

    .branco{
        color: white;
        font-size:1.7rem !important;
        font-family:fino ;

        @media (max-width:568px) {
		    font-size: 1rem !important;
            width: 60%;
	    }
    }

    .fino{
        font-family:fino !important;
        text-align: center;
    }

    .texto-bloco-texto-sobre{
        background-color: rgba(255, 255, 255, 1);
        padding: 20px;
        color: black;
        width: 30%;
        @media (max-width:568px) {
		    padding: 10px;
            width:80%;
            padding:5px;
            height:100px;
            display:flex;
            justify-content:center;
            align-items:center;
	    }
    }

    .bloco-texto-sobre{
        display: flex;
        flex-direction: row;
        gap: 100px;
        text-align: center;
        width: 100%;
        justify-content: center;
        @media (max-width:568px) {
		    gap: 5px;
            font-size:10px;
            padding:10px;
	    }
    }

    .informacoes-sobre{
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .funcionamento{
        background: linear-gradient(
            to bottom,   
            #000e1fff 10%,
            #2448da75  100%     
        );

    }

</style>