<?php
    function opcoes_pdo(): array {
        return [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
    }

    function executar_setup_banco(string $host, string $usuario, string $senha): void {
        $arquivo_sql = __DIR__ . '/../sql/setup.sql';

        if (!is_file($arquivo_sql)) {
            throw new RuntimeException('Arquivo sql/setup.sql nao encontrado.');
        }

        $pdo = new PDO(
            "mysql:host=$host;charset=utf8mb4",
            $usuario,
            $senha,
            opcoes_pdo()
        );

        $linhas = file($arquivo_sql, FILE_IGNORE_NEW_LINES);
        $linhas_sql = array_filter($linhas, function (string $linha): bool {
            return !str_starts_with(trim($linha), '--');
        });
        $sql = implode("\n", $linhas_sql);
        $comandos = array_filter(array_map('trim', explode(';', $sql)));

        foreach ($comandos as $comando) {
            if ($comando !== '') {
                $pdo->exec($comando);
            }
        }
    }

    function conectar(): PDO {
        $host = '127.0.0.1';
        $banco = 'portfolio';
        $usuario = 'root';
        $senha = 'dwii2026';
        $dsn = "mysql:host=$host;dbname=$banco;charset=utf8mb4";

        for ($tentativa = 1; $tentativa <= 5; $tentativa++) {
            try {
                return new PDO($dsn, $usuario, $senha, opcoes_pdo());
            } catch (PDOException $e) {
                $banco_nao_existe = str_contains($e->getMessage(), 'Unknown database')
                    || str_contains($e->getMessage(), '[1049]');

                if ($banco_nao_existe) {
                    try {
                        executar_setup_banco($host, $usuario, $senha);
                        return new PDO($dsn, $usuario, $senha, opcoes_pdo());
                    } catch (Throwable $setupErro) {
                        die('Erro de conexao com o banco de dados.');
                    }
                }

                if ($tentativa < 5) {
                    usleep(300000);
                    continue;
                }
            }
        }

        die('Erro de conexao com o banco de dados.');
    }
