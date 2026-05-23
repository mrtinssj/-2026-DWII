<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nome = "Joice Martins";
$pagina_atual = "contato";
$caminho_raiz = "../";
$titulo_pagina = "Obrigado!";

$nome_visitante = htmlspecialchars ($_GET[ 'nome' ] ?? 'visitante');
$assunto = htmlspecialchars ($_GET[ 'assunto' ] ?? 'sem assunto') ;
?>

    <?php include 'includes/cabecalho.php'; ?>
    <div class="container">
        <h1 class="obrigado">Obrigado, <?php echo $nome_visitante; ?>!</h1>
        <p class="msg">
            Sua mensagem foi enviada. Entrarei em contato em breve.<br>
            Assunto: <?php echo htmlspecialchars($assunto); ?>
        </p>
        <div class="btn">
            <a href="contato.php">Enviar outra mensagem</a>
        </div>
    </div>
<?php include 'includes/rodape.php'; ?>