<?php
/**
 * Disciplina: Desenvolvimento Web II (DWII)
 * Arquivo: logs.php
 * Descrição: Página de trilha de auditoria do sistema.
 * Exibe os logs registrados no banco de dados.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/conexao.php';

requer_login();

$pagina_atual = 'logs';
$titulo_pagina = 'Histórico do Sistema';
$caminho_raiz = './';

$pdo = conectar();

$registrosLog = $pdo
    ->query("SELECT * FROM logs ORDER BY criado_em DESC")
    ->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php require_once __DIR__ . '/includes/cabecalho.php'; ?>
</head>

<body>

<div class="container">

    <h1 class="titulo-secao">Histórico de atividades</h1>

    <?php if (!$registrosLog): ?>

        <div class="card">
            <p>Não existem registros disponíveis.</p>
        </div>

    <?php else: ?>

        <table class="tabela">

            <thead>
                <tr>
                    <th>Registro</th>
                    <th>Ação realizada</th>
                    <th>Usuário</th>
                    <th>Descrição</th>
                    <th>Data e hora</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($registrosLog as $registro): ?>

                    <?php
                    $dataFormatada = date(
                        'd/m/Y H:i',
                        strtotime($registro['criado_em'])
                    );
                    ?>

                    <tr>
                        <td><?php echo (int) $registro['registro_id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($registro['acao']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($registro['usuario_login']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($registro['detalhes']); ?>
                        </td>

                        <td>
                            <?php echo $dataFormatada; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/rodape.php'; ?>

</body>
</html>