<section class="locais">
    <div class="container-locais">
        <div class="local-item">
            <img class="local-thumb"
                src="<?= get_template_directory_uri(); ?>/assets/img/s02_aumente/local1.webp"
                alt="foto do barco"
            >
            <div class="local-item-informacoes">
                <img class="local-wave"
                    src="<?= get_template_directory_uri(); ?>/assets/img/s02_aumente/onda.svg"
                    alt=""
                    aria-hidden="true"
                >
                <h3>Praia do Mucuripe</h3>
            </div>
        </div>

        <div class="local-item">
            <img class="local-thumb"
                src="<?= get_template_directory_uri(); ?>/assets/img/s02_aumente/local2.webp"
                alt="Praia de Iracema"
            >
            <div class="local-item-informacoes">
                <img class="local-wave"
                    src="<?= get_template_directory_uri(); ?>/assets/img/s02_aumente/onda.svg"
                    alt=""
                    aria-hidden="true"
                >
                <h3>Praia de Iracema</h3>
            </div>
        </div>

        <div class="local-item">
            <img class="local-thumb"
                src="<?= get_template_directory_uri(); ?>/assets/img/s02_aumente/local3.webp"
                alt="Hotel Marina Park"
            >
            <div class="local-item-informacoes">
                <img class="local-wave"
                    src="<?= get_template_directory_uri(); ?>/assets/img/s02_aumente/onda.svg"
                    alt=""
                    aria-hidden="true"
                >
                <h3>Hotel Marina Park</h3>
            </div>
        </div>
    </div>

    <!-- Botão modificado para abrir o modal -->
    <a id="agenda-button" class="botaotestegratis botao-local" href="#" rel="noopener noreferrer">
        Consulte a agenda de evento
    </a>
</section>

<!-- NOVO: POP-UP (Modal) -->
<div id="agenda-modal" class="modal-overlay">
    <div class="modal-content">
        <button id="close-modal-btn" class="modal-close-btn">X</button>
        <div class="modal-body">
            <h2 class="modal-title">Em Breve: Agenda de Eventos</h2>
            <p>Estamos finalizando os detalhes da nossa agenda de eventos. Fique de olho para as datas e locais disponíveis!</p>
            <p class="modal-footer-text">Obrigado pela sua compreensão.</p>
        </div>
    </div>
</div>


<style>
/* Reset & layout */
.locais {
    padding: 32px 0;
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* Container with horizontal scroll on small screens */
.container-locais {
    width: 100%;
    display: flex;
    gap: 40px;
    justify-content: center;
    align-items: flex-start;
    flex-wrap: nowrap; /* don't wrap; allow scrolling instead */
}

/* Individual card */
.local-item {
    height: 250px;
    width: 250px;
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    transition: transform 0.3s ease;
    flex: 0 0 auto; /* important for horizontal scrolling: keep size */
    background-color: #f0f0f0;
}
.local-item:hover {
    transform: scale(1.05);
}

/* Main image */
.local-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Overlay info */
.local-item-informacoes {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    padding: 8px 12px 20px;
    background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.05) 0%,
        rgba(0,0,0,0.9) 100%
    );
    width: 100%; /* Adicionado para garantir o gradiente completo */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

/* Small wave icon */
.local-wave {
    height: 40px;
    width: auto;
    margin-bottom: 6px;
}

/* Title */
.local-item-informacoes h3 {
    color: #fff;
    margin: 0;
    padding: 0;
    font-size: 18px;
    line-height: 1;
}

/* Button / link */
.botao-local {
    margin-top: 40px;
    background-color: #fff;
    color: #132674;
    width: 40% !important;
    padding: 12px 20px;
    border-radius: 8px;
    border: 2px solid #132674;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.25s ease, color 0.25s ease;
}
.botao-local:hover,
.botao-local:focus {
    background-color: #132674;
    color: #fff;
    outline: none;
}

/* --- NOVO: ESTILOS DO POP-UP DE AVISO --- */

.modal-overlay {
    /* Esconde por padrão */
    display: none; 
    
    /* Overlay */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.85); /* Fundo escuro */
    z-index: 10000;
    
    /* Centraliza o conteúdo */
    justify-content: center;
    align-items: center;
    padding: 20px;
    /* Faz com que o clique pegue o fundo, mesmo com outros elementos por cima */
    cursor: pointer; 
}

/* Garante que o modal fique visível quando ativo */
.modal-overlay.active {
    display: flex;
}

.modal-content {
    background-color: #fff;
    color: #132674;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
    position: relative;
    max-width: 450px; /* Limite de largura para desktop */
    width: 100%;
    text-align: center;
    cursor: default; /* Restaura o cursor normal dentro do conteúdo */
    
    /* Animação simples de entrada */
    animation: fadeIn 0.3s ease-out;
}

.modal-close-btn {
    position: absolute;
    top: 10px;
    right: 15px;
    background: none;
    border: none;
    font-size: 24px;
    font-weight: bold;
    color: #333;
    cursor: pointer;
    line-height: 1;
    padding: 5px;
    transition: color 0.2s;
}

.modal-close-btn:hover {
    color: #132674;
}

.modal-title {
    font-size: 24px;
    margin-top: 10px;
    margin-bottom: 20px;
    /* Se a fonte 'titulo' não estiver carregada, use uma fallback */
    font-family: 'titulo', sans-serif; 
}

.modal-body p {
    font-size: 16px;
    line-height: 1.5;
    margin-bottom: 15px;
}

.modal-footer-text {
    font-size: 14px;
    opacity: 0.7;
}

/* Keyframes para animação */
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

@media (max-width: 600px) {
    .container-locais {
        justify-content: flex-start !important;
    }
}

/* --- MOBILE / SMALL SCREENS --- */
@media (max-width: 847px) {
    .container-locais {
        gap: 16px;
        padding: 0 16px;
        justify-content: center;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch; 
        scroll-snap-type: x mandatory;
    }

    .local-item {
        height: 190px;
        width: 190px;
        min-width: 190px; 
        scroll-snap-align: start;
        border-radius: 8px;
    }

    .local-item-informacoes h3 {
        font-size: 15px;
        margin-bottom: 10px;
    }

    .local-wave {
        height: 32px;
    }

    .botao-local {
        width: 80% !important;
    }
    
    /* Responsividade do Modal */
    .modal-content {
        max-width: 90%;
        padding: 20px;
    }
    .modal-title {
        font-size: 20px;
    }
}

/* Optional: hide scrollbar but keep scroll functionality */
.container-locais::-webkit-scrollbar {
    display:none;
}
.container-locais::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,0.15);
    border-radius: 999px;
    display:none;
}
.container-locais::-webkit-scrollbar-track {
    background: transparent;
    display:none;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const agendaButton = document.getElementById('agenda-button');
        const modalOverlay = document.getElementById('agenda-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');

        // Função para fechar o modal
        function closeModal() {
            modalOverlay.classList.remove('active');
            // Remove a classe que impede o scroll, caso tenha sido adicionada
            document.body.style.overflow = ''; 
        }

        // 1. Mostrar o modal ao clicar no botão
        if (agendaButton) {
            agendaButton.addEventListener('click', function(event) {
                event.preventDefault(); // Impede o link de navegar (essencial!)
                modalOverlay.classList.add('active');
                // Opcional: Impedir scroll do body enquanto o modal estiver aberto
                document.body.style.overflow = 'hidden'; 
            });
        }

        // 2. Fechar ao clicar no 'X'
        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', closeModal);
        }

        // 3. Fechar ao clicar fora (no overlay)
        if (modalOverlay) {
            modalOverlay.addEventListener('click', function(event) {
                // Verifica se o clique ocorreu exatamente no fundo escuro (o elemento .modal-overlay)
                if (event.target === modalOverlay) { 
                    closeModal();
                }
            });
        }
    });
</script>