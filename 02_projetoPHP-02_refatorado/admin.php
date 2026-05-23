<?php
/**
 * Disciplina: Desenvolvimento Web II (DWII)
 * Aula: 13 - Refatoração Parte V: Painel admin
 * Descrição: Painel administrativo de projetos em página única.
 * Lista, cadastra, edita e arquiva (soft delete).
 * Toda operação e registra na tabela de logs.
 */

    require_once __DIR__ . '/includes/auth.php';
    require_once __DIR__ . '/includes/conexao.php';
    requer_login();
    $pdo = conectar();
    $erro = '';
    $em_edicao = null;

    function registrar_log(PDO $pdo, string $acao, int $registro_id, string $detalhes): void {
        $stmt = $pdo->prepare(
            "INSERT INTO logs (tabela_afetada, registro_id, acao, usuario_login, detalhes)
            VALUES ('projetos', :id, :acao, :usuario, :detalhes)"
        );
        $stmt->execute([
            ':id' => $registro_id,
            ':acao' => $acao,
            ':usuario' => usuario_atual(),
            ':detalhes' => $detalhes,
        ]);
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $acao = $_POST['acao'] ?? '';
        if ($acao === 'salvar') {
            $id = (int) ($_POST['id'] ?? 0);
            $nome = trim($_POST['nome'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');
            $tecnologias = trim($_POST['tecnologias'] ?? '');
            $link_github = trim($_POST['link_github'] ?? '');
            $ano = (int) ($_POST['ano'] ?? date('Y'));
            $status = $_POST['status'] ?? 'rascunho';
        if ($nome === '' || $descricao === '' || $tecnologias === '') {
            $erro = 'Preencha todos os campos obrigatorios.';
        } else {
            $link = $link_github !== '' ? $link_github : null;
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "UPDATE projetos
                    SET nome = :nome, descricao = :descricao, tecnologias = :tecnologias, link_github = :link, ano = :ano, status = :status
                    WHERE id = :id"
                );
                $stmt->execute([
                    ':nome' => $nome, ':descricao' => $descricao, ':tecnologias' => $tecnologias, ':link' => $link,
                    ':ano' => $ano, ':status' => $status, ':id' => $id,
                ]);
                registrar_log($pdo, 'UPDATE', $id, "Projeto editado: $nome");
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO projetos
                    (nome, descricao, tecnologias, link_github, ano, status) 
                    VALUES (:nome, :descricao, :tecnologias, :link, :ano, :status)"
                );
                $stmt->execute([
                    ':nome' => $nome, ':descricao' => $descricao,
                    ':tecnologias' => $tecnologias, ':link' => $link,
                    ':ano' => $ano, ':status' => $status,
                ]);
                $id = (int) $pdo->lastInsertId();
                registrar_log($pdo, 'INSERT', $id, "Projeto criado: $nome");
            }
            header('Location: admin.php?ok=salvo');
            exit;
        }
        $em_edicao = [
            'id' => $id, 'nome' => $nome, 'descricao' => $descricao,
            'tecnologias' => $tecnologias, 'link_github' => $link_github,
            'ano' => $ano, 'status' => $status,
        ];
        }
        if ($acao === 'arquivar') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "UPDATE projetos SET status = 'arquivado' WHERE id = :id"
                );
                $stmt->execute([':id' => $id]);
                registrar_log($pdo, 'STATUS', $id, 'Status alterado para arquivado');
            }
            header('Location: admin.php?ok=arquivado');
            exit;
        }
        if ($acao === 'desarquivar') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare(
                "UPDATE projetos
                SET status = 'rascunho'
                WHERE id = :id"
            );
            $stmt->execute([
                ':id' => $id
            ]);
            registrar_log(
                $pdo,
                'STATUS',
                $id,
                'Projeto desarquivado'
            );
        }
        header('Location: admin.php?ok=desarquivado');
        exit;
        }
    }
    if ($em_edicao === null && isset($_GET['editar'])) {
        $stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = :id");
        $stmt->execute([':id' => (int) $_GET['editar']]);
        $em_edicao = $stmt->fetch() ?: null;
    }
    $filtros_validos = ['todos', 'rascunho', 'publicado', 'arquivado'];
    $filtro = $_GET['filtro'] ?? 'todos';
    $busca = trim($_GET['busca'] ?? '');
    if (!in_array($filtro, $filtros_validos, true)) {
        $filtro = 'todos';
    }
   $sql = "SELECT * FROM projetos WHERE 1=1";
    $params = [];

    if ($filtro !== 'todos') {
        $sql .= " AND status = :status";
        $params[':status'] = $filtro;
    }

    if ($busca !== '') {
        $sql .= " AND nome LIKE :busca";
        $params[':busca'] = '%' . $busca . '%';
    }

    $sql .= " ORDER BY criado_em DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $projetos = $stmt->fetchAll();

    $pagina_atual = 'crud';
    $titulo_pagina = 'Painel Admin - Portfolio';
    $caminho_raiz = './';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <?php require_once __DIR__  . '/includes/cabecalho.php'; ?>
</head>
<body>
    <main>
        <div class="container">
            <h1 class="titulo-secao">Painel Administrativo</h1>
            
            <?php if (isset($_GET['ok'])): ?>
                <div class="alerta-sucesso">
                    <p>Operacao realizada com sucesso.</p>
                </div>
            <?php endif; ?>
            <?php if ($erro !== ''): ?>
                <div class="alerta-erro">
                    <p><?php echo htmlspecialchars($erro); ?></p>
                </div>
            <?php endif; ?>
            <h2 class="titulo-secao">
                <?php echo $em_edicao ? 'Editar projeto' : 'Novo projeto'; ?>
            </h2>
            <form action="admin.php" method="post" class="formulario">
                <input type="hidden" name="acao" value="salvar">
                <input type="hidden" name="id" value="<?php echo (int) ($em_edicao['id'] ?? 0); ?>">
                
                <div class="campo">
                    <label class="label-campo">Nome *</label>
                    <input type="text" name="nome" class="input-texto"
                    value="<?php echo htmlspecialchars($em_edicao['nome'] ?? ''); ?>">
                </div>

                <div class="campo">
                    <label class="label-campo">Descricao *</label>
                    <textarea name="descricao" class="input-texto" rows="4"><?php echo htmlspecialchars($em_edicao['descricao'] ?? '')?></textarea>
                </div>

                <div class="campo">
                    <label class="label-campo">Tecnologias *</label>
                    <input type="text" name="tecnologias" class="input-texto"
                    value="<?php echo htmlspecialchars($em_edicao['tecnologias'] ?? ''); ?>">
                </div>

                <div class="campo">
                    <label class="label-campo">Link GitHub (opcional)</label>
                    <input type="url" name="link_github" class="input-texto"
                    value="<?php echo htmlspecialchars($em_edicao['link_github'] ?? ''); ?>">
                </div>

                <div class="campo">
                    <label class="label-campo">Ano *</label>
                    <input type="number" name="ano" class="input-texto" min="2000" max="2099"
                    value="<?php echo (int) ($em_edicao['ano'] ?? date('Y')); ?>">
                </div>

                <div class="campo">
                    <label class="label-campo">Status *</label>
                    <select name="status" class="input-texto">
                        <?php $st = $em_edicao['status'] ?? 'rascunho'; ?>
                        <?php foreach (['rascunho', 'publicado', 'arquivado'] as $op): ?>
                            <option value="<?php echo $op; ?>" <?php echo $op === $st? 'selected': ''; ?>>
                                <?php echo ucfirst($op); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grupo-botoes">
                    <button type="submit" class="btn-primario">Salvar</button>
                    <?php if ($em_edicao): ?>
                        <a href="admin.php" class="btn-secundario">Cancelar edicao</a>
                    <?php endif; ?>
                </div>
            </form>

            <h2 class="titulo-secao">Projetos cadastrados</h2>
            <form action="admin.php" method="get" class="filtro-admin">
                <label class="label-campo">Buscar projeto</label>
                <input
                    type="search"
                    name="busca"
                    class="input-texto"
                    placeholder="Digite o nome..."
                    value="<?php echo htmlspecialchars($_GET['busca'] ?? ''); ?>">
                <label class="label-campo">Filtrar por status</label>
                <select name="filtro" class="input-texto" onchange="this.form.submit()">
                    <?php foreach ($filtros_validos as $op): ?>
                        <option value="<?php echo $op; ?>" <?php echo $op === $filtro? 'selected': ''; ?>>
                            <?php echo ucfirst($op); ?>
                        </option>
                    <?php endforeach; ?>
                    </select>
            </form>

            <?php if (empty($projetos)): ?>
                <p>Nenhum projeto neste filtro.</p>
            <?php else: ?>
                <table class="tabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Ano</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projetos as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['nome']); ?></td>
                            <td><?php echo (int) $p['ano']; ?></td>
                            <td>
                                <span class="badge-status badge-<?php echo $p['status']; ?>">
                                    <?php echo ucfirst($p['status']); ?>
                                </span>
                            </td>

                            <td>
                                <a href="admin.php?editar=<?php echo (int) $p['id']; ?>"class="btn-secundario">Editar</a>
                                <?php if ($p['status'] !== 'arquivado'): ?>
                                <form action="admin.php" method="post" class="form-acoes"
                                onsubmit="return confirm('Arquivar este projeto?');">
                                    <input type="hidden" name="acao" value="arquivar">
                                    <input type="hidden" name="id"
                                    value="<?php echo (int) $p['id']; ?>">

                                    <button type="submit" class="btn-perigo">
                                        Arquivar
                                    </button>
                                </form>
                                <?php else: ?>
                                <form action="admin.php" method="post" class="form-acoes">
                                    <input type="hidden" name="acao" value="desarquivar">
                                    <input type="hidden" name="id"
                                    value="<?php echo (int) $p['id']; ?>">
                                    <button type="submit" class="btn-primario">
                                        Desarquivar
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
            <p class="contador-projetos">
                <?php echo count($projetos); ?> projeto(s)
            </p>
            <?php endif; ?>
        </div>
    </main>
    <?php require_once __DIR__ . '/includes/rodape.php'; ?>
</body>
</html>
