<?php

// Configurações do Banco de Dados
define('DB_HOST',     $_ENV['DB_HOST']);
define('DB_DATABASE', $_ENV['DB_DATABASE']);
define('DB_USERNAME', $_ENV['DB_USERNAME']);
define('DB_PASSWORD', $_ENV['DB_PASSWORD']);

/**
 * Retorna a conexão com o banco de dados usando PDO.
 *
 * @return PDO
 */

function getDbConnection(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_DATABASE . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
        } catch (PDOException $e) {
            die("Erro na conexão com o banco de dados: " . $e->getMessage());
        }
    }

    return $pdo;
}

/**
 * Executa uma consulta SQL com parâmetros preparados e retorna o PDOStatement.
 *
 * @param string $sql
 * @param array $params
 * @return PDOStatement
 */

function dbQuery(string $sql, array $params = []): PDOStatement {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Cria o banco de dados (se não existir) e executa o esquema para criar as tabelas.
 *
 * @return void
 */
function initDatabase(): void {
    try {
        // Conexão sem definir o banco para permitir a criação do mesmo
        $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        // Criar banco de dados se não existir
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_DATABASE . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

        // Selecionar o banco criado/existente
        $pdo->exec("USE `" . DB_DATABASE . "`;");

        // Executar a criação de cada tabela configurada
        $schemas = getTablesSchema();
        foreach ($schemas as $tableName => $sql) {
            $pdo->exec($sql);
        }

    } catch (PDOException $e) {
        die("Erro ao inicializar o banco de dados: " . $e->getMessage());
    }
}
