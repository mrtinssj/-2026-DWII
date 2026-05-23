<?php
/**
 * ════════════════════════════════════════════════════════════
 * Disciplina : Desenvolvimento Web II (DWII)
 * Projeto    : Portfólio Pessoal — versão refatorada
 * Arquivo    : sobre.php
 * Autor      : Joice Martins
 * Data       : 19/04/2026
 * Descrição  : Página "Sobre" com informações acadêmicas
 *              organizadas em estrutura de dados (array).
 * ════════════════════════════════════════════════════════════
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pagina_atual = 'sobre';
$caminho_raiz = './';
$titulo_pagina = 'Sobre — Joice Martins';

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <?php
  /*
   * include injeta o conteúdo de cabecalho.php aqui dentro.
   * Ele gera: <meta>, <title>, <link rel="stylesheet"> e o <nav>.
   * __DIR__ garante o caminho correto independente de onde este
   * arquivo está sendo executado.
   */
  include __DIR__ . '/includes/cabecalho.php';
  ?>
</head>
<body>
<main>
    <section class="sobre">
        <h1>Sobre mim</h1>

        <p>
            Olá! Sou <strong>Joice Martins</strong>, trabalho na área de marketing, focando em criar soluções e projetos que funcionem de verdade no digital.
        </p>

        <p>
            Gosto de colocar a mão na massa e tirar ideias do papel. Minha experiência envolve desde o planejamento de estratégias de marketing e o desenvolvimento de aplicativos com foco comercial, até a criação de plataformas locais focadas em utilidade pública.

No fim das contas, meu objetivo é simples: entender o que o projeto precisa e usar a tecnologia e a criatividade para fazer a coisa acontecer, sem complicação e com foco em resultados reais.
        </p>


        <div class="btn">
            <a href="index.php">Voltar ao início</a>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/rodape.php'; ?>
</body>
</html>