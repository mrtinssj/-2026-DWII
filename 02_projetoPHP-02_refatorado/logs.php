<?php
    require_once __DIR__ . '/includes/auth.php';
    require_once __DIR__ . '/includes/conexao.php';

    requer_login();

    $pdo = conectar();

    $logs = $pdo->query(
        "SELECT * FROM logs ORDER BY criado_em DESC"
    )->fetchAll();

    $pagina_atual = 'logs';
    $titulo_pagina = 'Logs do Sistema';
    $caminho_raiz = './';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php require_once __DIR__ . '/includes/cabecalho.php'; ?>
</head>

<body>

<main>
    <div class="container">

        <h1 class="titulo-secao">Logs do Sistema</h1>

        <?php if (empty($logs)): ?>

            <p>Nenhum log registrado.</p>

        <?php else: ?>

            <table class="tabela">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ação</th>
                        <th>Usuário</th>
                        <th>Detalhes</th>
                        <th>Data</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($logs as $log): ?>

                        <tr>

                            <td>
                                <?php echo (int) $log['registro_id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($log['acao']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($log['usuario_login']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($log['detalhes']); ?>
                            </td>

                            <td>
                                <?php echo date(
                                    'd/m/Y H:i',
                                    strtotime($log['criado_em'])
                                ); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    </div>
</main>

<?php require_once __DIR__ . '/includes/rodape.php'; ?>

</body>
</html>