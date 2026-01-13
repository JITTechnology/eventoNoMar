<?php
// Você pode colocar aqui qualquer código PHP necessário (opcional)
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Site em Manutenção</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        overflow: hidden; /* Impede rolagem atrás do modal */
        background: #f1f1f1;
    }

    /* Fundo escuro bloqueando o site inteiro */
    #modal-block {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.85);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 999999;
    }

    /* Caixa da janela */
    .modal-content {
        background: white;
        padding: 40px;
        max-width: 400px;
        width: 90%;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 0 20px rgba(0,0,0,0.4);
        animation: zoomIn 0.35s ease;
    }

    .modal-content h1 {
        margin: 0;
        font-size: 28px;
        color: #222;
    }

    .modal-content p {
        margin-top: 15px;
        font-size: 18px;
        color: #444;
    }

    @keyframes zoomIn {
        from {
            transform: scale(0.6);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .iconmanutencao{
        height:100px;
    }
</style>
</head>

<body>

<!-- Modal obrigatório -->
<div id="modal-block">
    <div class="modal-content">
        <img class="iconmanutencao"
            src="<?= get_template_directory_uri(); ?>/assets/img/header/manu.webp"
            alt="logo: é vento no mar"
        >
        <h1>O site está em manutenção</h1>
        <p>novas informações em breve</p>
    </div>
</div>

<script>
// Impede fechar o modal com teclado, ESC, clique, etc.
document.addEventListener("keydown", function(e) {
    e.preventDefault();
    e.stopPropagation();
}, true);

document.addEventListener("click", function(e) {
    e.stopPropagation();
}, true);

// Impede interação geral com o site
document.body.addEventListener("touchstart", e => e.preventDefault(), {passive:false});
</script>

</body>
</html>
