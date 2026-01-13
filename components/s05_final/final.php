<section id="fotos" class="galeria-de-fotos">

    <img class="background-galeria-fotos" src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/background3.webp" alt="ícone Whatssap">

    <div class="informacoes">
        <h1 class="title1">NOS CONHEÇA</h1>
        <a href="#contato"><h1 class="subtitulo2">SE SURPREENDA E CONTATE AGORA</h1> </a>
    </div>

    <div class="photo-galery">

        <div class="buttons">
            <button class="button-82-pushable" role="button" id="prev">
                <img  class="seta seta-reverse" 
                    src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/seta.webp" 
                    alt="foto do barco"
                >
        
            </button>


            <button class="button-82-pushable" role="button" id="next">
                <img  class="seta" 
                    src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/seta.webp" 
                    alt="foto do barco"
                >
            </button>
        </div>
    
        <div id="carousel" class="carousel">

            <div id='item_1' class="hideLeft">
                <img src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/image1.webp">
            </div>

            <div id='item_2' class="prevLeftSecond">
                <img src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/image2.webp">
            </div>

            <div id='item_3' class="prev">
                <img src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/image3.webp">
            </div>

            <div id='item_4' class="selected">
                <img src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/image4.webp">
            </div>

            <div id='item_5' class="next">
                <img src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/image5.webp">
            </div>

            <div id='item_6' class="nextRightSecond">
                <img src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/image6.webp">
            </div>

            <div id='item_7' class="hideRight">
                <img src="<?= get_template_directory_uri(); ?>/assets/img/s05_final/image7.webp">
            </div>

        </div>
    </div>


    </div>


    <style>
            .background-galeria-fotos{
                position: absolute;
                width: 100%;
                height:100%;
                z-index: -1 !important;
                object-fit:cover;
            }

            

            .galeria-de-fotos .informacoes{
                display:flex;
                flex-direction:column;
                justify-content:center;
                align-items:center;
                width:100%;
                @media (max-width:568px) {
                    margin-top: 70px !important;
                }
            }
            .galeria-de-fotos .title1{
                margin: 0px !important;
                padding:0px !important;
                @media (max-width:568px) {
                    font-size: 35px !important;
                }
            }
            .galeria-de-fotos .subtitulo2{
                font-size:1.5rem !important;
                margin: 0px !important;
                padding:0px !important;
                background-color:white;
                color:black;
                padding:10px !important;
                border-radius:10px;
                font-family:fino !important;
                font-weight: 50px !important;
                @media (max-width:568px) {
                    font-size: 13px !important;
                }
                
            }
            .galeria-de-fotos{
                width: 100%;
                display:flex;
                position:relative;
                flex-direction: column;
                justify-content: center;
                text-align: center;
                padding-top:300px;
                padding-bottom:300px;
                background: linear-gradient( to top, #1c39a0ff 0%, #123c7005 40% );
                
                @media (max-width:568px) {
                    padding-top:100px;
                    padding-bottom:0px;
                    background: linear-gradient( to top, #1c39a0ff 0%, #123c7005 40% );
                }
            }
            .galeria-de-fotos h1{
                color:white;
                font-size:5rem !important;
            }
            .seta{
                height:100%;
                width: 100%;
                
            }

            .seta-reverse{
                transform: scaleX(-1); 
            }


            .photo-galery{
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                position: relative;
                margin-top: 60px;
                margin-bottom: 60px;
                --slide-size: 20vw; /* base width for the active slide */
                --slide-height: 600px; /* base height for slides (set this to control height) */
                --scale-prev: 0.75;  /* scale for prev/next */
                --scale-second: 0.5; /* scale for second neighbors */
                @media (max-width:1350px) {
                    /* Configure the slider sizes here: change --slide-size to affect all slides */
                    --slide-size: 90vw; /* base width for the active slide */
                    --slide-height: 600px; /* base height for slides (set this to control height) */
                    --scale-prev: 0.75;  /* scale for prev/next */
                    --scale-second: 0.5; /* scale for second neighbors */
                }
                @media (max-width:568px) {
                    --slide-size: 80vw !important; 
                    --slide-height: 70vh;
                    margin-top: 30px;
                    margin-bottom: 30px;
                }
            }
           #carousel {
                position: relative;
                display:flex;
                
                align-items: center;
                height: var(--slide-height);
                width: 100%;
                top: 50%;
                overflow: hidden;
                }
                #carousel div {
                position: absolute;
                transition: transform 400ms, left 400ms, opacity 400ms, z-index 0s;
                opacity: 1;
                }
                #carousel div img {
                width: var(--slide-size);
                height: var(--slide-height);
                object-fit: cover;
                -webkit-user-drag: none;
                transition: width 400ms, height 400ms, transform 400ms, opacity 300ms;
                box-shadow: rgb(38, 57, 77) 0px 20px 30px -10px;
                border-radius: 10px;
                }
                #carousel div.hideLeft {
                left: 0%;
                opacity: 0;
                transform: translateX(-50%);
                }
                #carousel div.hideLeft img {
                /* use transform scaling for smooth transitions */
                transform: scale(var(--scale-second));
                opacity: 0;
                }
                #carousel div.hideRight {
                left: 100%;
                opacity: 0;
                transform: translateX(-50%);
                }
                #carousel div.hideRight img {
                /* use transform scaling for smooth transitions */
                transform: scale(var(--scale-second));
                opacity: 0;
                }
                #carousel div.prev {
                z-index: 5;
                left: 30%;
                transform:  translateX(-50%);
                }
                #carousel img:hover {
                cursor: 
                }
                #carousel div.prev img {
                /* scale down neighbour slides instead of changing width */
                transform: scale(var(--scale-prev));
                }
                #carousel div.prevLeftSecond {
                z-index: 4;
                left: 15%;
                transform: translateX(-50%);
                opacity: 0.7;
                }
                #carousel div.prevLeftSecond img {
                transform: scale(var(--scale-second));
                opacity: 0.7;
                }
                #carousel div.selected {
                z-index: 10;
                left: 50%;
                transform: translateY(0px) translateX(-50%);
                }
                /* ensure selected image is full size */
                #carousel div.selected img { transform: scale(1); }
                #carousel div.next {
                z-index: 5;
                left: 70%;
                transform:  translateX(-50%);
                }
                #carousel div.next img {
                transform: scale(var(--scale-prev));
                }
                #carousel div.nextRightSecond {
                z-index: 4;
                left: 85%;
                transform: translateX(-50%);
                }
                #carousel div.nextRightSecond img {
                transform: scale(var(--scale-second));
                }

                /*previous or next buttons css*/

                .buttons {
                    position: absolute;
                    z-index: 90;
                    left: 50%;
                    transform: translateX(-50%);
                    align-self: center;
                    width: 50%;
                    display:flex;
                    justify-content: space-between;
                    @media (max-width:568px) {
                        width: 95%;
                    }
                }

                .button-82-pushable {
                    opacity:0.5;
                    position: relative;
                    border: none;
                    background: transparent;
                    padding: 0;
                    height: 60px;
                    width: 60px;
                    cursor: pointer;
                    outline-offset: 4px;
                    transition: filter 250ms;
                    user-select: none;
                    -webkit-user-select: none;
                    touch-action: manipulation;
                    transition: opacity 350ms ease;
                    @media (max-width:568px) {
                        height: 40px;
                        width: 40px;
                    }
                }

                .button-82-pushable:hover {
                    opacity:1;
                    transition: opacity 350ms ease;
                
                }

                .button-82-shadow {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                border-radius: 12px;
                background: hsl(0deg 0% 0% / 0.25);
                will-change: transform;
                transform: translateY(2px);
                transition:
                    transform
                    600ms
                    cubic-bezier(.3, .7, .4, 1);
                }

                .button-82-edge {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                border-radius: 12px;
                background: linear-gradient(
                    to left,
                    hsl(340deg 100% 16%) 0%,
                    hsl(340deg 100% 32%) 8%,
                    hsl(340deg 100% 32%) 92%,
                    hsl(340deg 100% 16%) 100%
                );
                }

                .button-82-front {
                display: block;
                position: relative;
                padding: 12px 27px;
                border-radius: 12px;
                font-size: 1.1rem;
                color: white;
                background: hsl(345deg 100% 47%);
                will-change: transform;
                transform: translateY(-4px);
                transition:
                    transform
                    600ms
                    cubic-bezier(.3, .7, .4, 1);
                }

                @media (min-width: 768px) {
                .button-82-front {
                    font-size: 1.25rem;
                    padding: 12px 42px;
                }
                }

                .button-82-pushable:hover {
                filter: brightness(110%);
                -webkit-filter: brightness(110%);
                }

                .button-82-pushable:hover .button-82-front {
                transform: translateY(-6px);
                transition:
                    transform
                    250ms
                    cubic-bezier(.3, .7, .4, 1.5);
                }

                .button-82-pushable:active .button-82-front {
                transform: translateY(-2px);
                transition: transform 34ms;
                }

                .button-82-pushable:hover .button-82-shadow {
                transform: translateY(4px);
                transition:
                    transform
                    250ms
                    cubic-bezier(.3, .7, .4, 1.5);
                }

                .button-82-pushable:active .button-82-shadow {
                transform: translateY(1px);
                transition: transform 34ms;
                }

                .button-82-pushable:focus:not(:focus-visible) {
                outline: none;
                }
                /* Responsive variable overrides: change --slide-size to control all slides */
                @media (max-width: 970px) {
                    .photo-galery{ --slide-size: 300px; --scale-prev: 0.78; --scale-second: 0.48; }
                }
                @media (max-width: 568px) {
                    .photo-galery{ --slide-size: 160px; --scale-prev: 0.9; --scale-second: 0.45; }
                    /* hide far neighbors on small screens */
                    #carousel div.prevLeftSecond, #carousel div.nextRightSecond { opacity: 0; pointer-events: none; }
                }
    </style>

    <script>
const $ = s => document.querySelector(s);

(function () {
    if (!window.app) window.app = {};

    function getX(e) {
        if (e.touches?.length) return e.touches[0].clientX;
        if (e.changedTouches?.length) return e.changedTouches[0].clientX;
        return e.clientX;
    }

    app.carousel = {
        state: { downX: 0 },

        reorder() {
            let children = $("#carousel").children;
            [...children].forEach((el, i) => el.dataset.pos = i);
        },

        move(target) {
            let selected = target;

            if (typeof target === "string") {
                selected = (target === "next")
                    ? $(".selected").nextElementSibling
                    : $(".selected").previousElementSibling;
            }

            if (!selected) return;

            let cur = parseInt(app.selected.dataset.pos);
            let newP = parseInt(selected.dataset.pos);
            let dir = cur > newP ? 1 : -1;
            let shift = Math.abs(cur - newP);

            for (let i = 0; i < shift; i++) {
                if (dir === -1) {
                    $("#carousel").append($("#carousel").firstElementChild);
                } else {
                    $("#carousel").prepend($("#carousel").lastElementChild);
                }
            }

            this.reorder();

            app.selected = selected;
            const children = [...$("#carousel").children];

            children.forEach(el => el.className = "hideRight");

            let idx = children.indexOf(selected);
            let prev = children[idx - 1];
            let next = children[idx + 1];
            let prev2 = children[idx - 2];
            let next2 = children[idx + 2];

            selected.className = "selected";
            if (prev) prev.className = "prev";
            if (next) next.className = "next";
            if (prev2) prev2.className = "prevLeftSecond";
            if (next2) next2.className = "nextRightSecond";
        },

        doDown(e) {
            app.carousel.state.downX = getX(e);
        },

        doUp(e) {
            let downX = app.carousel.state.downX;
            if (!downX) return;

            let upX = getX(e);
            let diff = downX - upX;

            if (Math.abs(diff) > 25) {
                if (diff > 0) app.carousel.move("next");
                else app.carousel.move("prev");
            }

            app.carousel.state.downX = 0;
        },

        init() {
            const car = $("#carousel");

            car.addEventListener("mousedown", this.doDown);
            car.addEventListener("mouseup", this.doUp);

            car.addEventListener("touchstart", this.doDown, { passive: true });
            car.addEventListener("touchend", this.doUp);  // ← CORRIGIDO!

            $("#prev").addEventListener("click", () => this.move("prev"));
            $("#next").addEventListener("click", () => this.move("next"));

            this.reorder();
            app.selected = $(".selected");
        }
    };

    app.carousel.init();
})();
</script>


</section>