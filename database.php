<?php
// Define que o banco de dados será um arquivo local chamado cantina_teste.db
$dbPath = __DIR__ . '/cantina_teste.db';

try {
    // Conexão via PDO especificando o driver do SQLite
    $pdo = new PDO("sqlite:" . $dbPath);
    
    // Configura o PDO para lançar exceções em caso de erros de SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // SQL padrão para criar a tabela de testes
    $sql = "CREATE TABLE IF NOT EXISTS usuarios (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome VARCHAR(100) NOT NULL,
        telefone VARCHAR(20) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL,
        criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
    )";

    $pdo->exec($sql);

} catch (PDOException $e) {
    die("Erro de conexão com o banco de dados: " . $e->getMessage());
}
