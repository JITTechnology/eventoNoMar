<?php wp_footer(); ?>
    <section class="footer-evento">
            <div class="footer-header">
                <div class="info1">
                    <img class="logo" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/logo.webp" alt="ícone Whatssap">
                    <h1>Inspirados pelo vento, <br> <span>conectados com o mar</span></h1>
                </div>
                <div class="info2">
                    <img class="logojit" src="<?= get_template_directory_uri(); ?>/assets/img/footer/jit-logo.webp" alt="ícone Whatssap">
                </div>
            </div>
            <div class="contatos">
                <a href="https://wa.link/63646a"><img class="IconeBotao" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/whatsapp-svgrepo-com.svg" alt="ícone Whatssap"></a>
                <a href='https://www.instagram.com/eventonomar/'><img class="IconeBotao" src="<?= get_template_directory_uri(); ?>/assets/img/s01_hero/instagram-icon-svgrepo-com.svg" alt="ícone Whatssap"></a>
            </div>
    </section>
    
</body>
</html>

   <style>
        .footer-evento{
            background-color: #132674;
            width: 100%;
            padding:50px;
            @media (max-width:568px) {
		        padding:20px;
	        }

        } 
        .footer-evento .logo{
            height:70px;
            @media (max-width:568px) {
		        height:30px;
	        }
        }
        .footer-evento .logojit{
            height:50px;
            @media (max-width:568px) {
		        height:20px;
	        }
        }
        .footer-header{
            display:flex;
            flex-direction:row;
            justify-content:center;
            align-items:center;
            @media (max-width:568px) {
		        justify-content:space-between;
                align-items:flex-end;

	        }
	        
        }
        .info1{
            display:flex;
            flex-direction:row;  
            justify-content:center;
            align-items:flex-end;       
        }
        .info1 h1{
            color:white;
            font-size:18px !important;
            margin-left:30px;
            @media (max-width:568px) {
		        font-size:10px !important;
                margin-left:10px !important;
                margin-top:0px !important;

	        }
        }
        .info1 span{
            font-family: fino !important;
        }
        .info2{
            display:flex;
            flex-direction:row;
            margin-left:auto;
        }
        .contatos{
            margin-top:20px;
            @media (max-width:568px) {
		        justify-content:center;
                display:flex;

	        }
        }
    </style>