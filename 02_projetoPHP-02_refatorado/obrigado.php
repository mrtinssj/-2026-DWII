<?php
/**
 * Disciplina: Desenvolvimento Web II (DWII)
 * Arquivo: logs.php
 * Descrição: Página de trilha de auditoria do sistema.
 * Exibe os logs registrados no banco de dados.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nome = "Joice Martins";
$pagina_atual = "contato";
$caminho_raiz = "./";
$titulo_pagina = "Obrigado";

$nome_visitante = htmlspecialchars($_GET['nome'] ?? 'visitante');
$assunto = htmlspecialchars($_GET['assunto'] ?? '');

?>

<?php include __DIR__ . '/includes/cabecalho.php'; ?>

<div class="container confirmacao">

    <h1 class="confirmacao-titulo">
        Obrigado, <?php echo $nome_visitante; ?>!
    </h1>

    <p class= "confirmacao-assunto">
        Assunto da mensagem: <?php echo $assunto; ?></p>

    <p class="confirmacao-texto">
        Sua mensagem foi recebida. Entrarei em contato em breve.
    </p>

    <a href="contato.php" class="btn">← Enviar outra mensagem</a>
</div>

<?php include __DIR__ . '/includes/rodape.php'; ?>