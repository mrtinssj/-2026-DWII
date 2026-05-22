<?php
    require_once __DIR__ . '/includes/conexao.php';

    $pdo = conectar();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        require '404.php';
        exit;
    }

    $stmt = $pdo->prepare(
        "SELECT * FROM projetos 
        WHERE id = :id 
        AND status = 'publicado'"
    );

    $stmt->execute([':id' => $id]);

    $projeto = $stmt->fetch();

    if (!$projeto) {
        require '404.php';
        exit;
    }

    $pagina_atual = 'projetos';
    $titulo_pagina = $projeto['nome'] . ' - Portfólio';
    $caminho_raiz = './';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php require_once __DIR__ . '/includes/cabecalho.php'; ?>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1><?php echo htmlspecialchars($projeto['nome']); ?></h1>

            <p><?php echo htmlspecialchars($projeto['descricao']); ?></p>

            <p>
                <strong>Tecnologias:</strong>
                <?php echo htmlspecialchars($projeto['tecnologias']); ?>
            </p>

            <p>
                <strong>Ano:</strong>
                <?php echo htmlspecialchars($projeto['ano']); ?>
            </p>

            <?php if ($projeto['link_github']): ?>
                <a href="<?php echo htmlspecialchars($projeto['link_github']); ?>" target="_blank">
                    Ver no GitHub
                </a>
            <?php endif; ?>
        </div>

        <a class="voltar" href="projetos.php">Voltar</a>
    </div>
    <?php require_once __DIR__ . '/includes/rodape.php'; ?>
</body>
</html>
