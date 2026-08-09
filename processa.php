<?php
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitização e recebimento dos campos
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    // Validação básica dos dados recebidos
    if (empty($nome) || empty($telefone) || !$email || empty($senha)) {
        header('Location: index.php?erro=' . urlencode('Preencha todos os campos corretamente.'));
        exit();
    }

    // Criptografia da senha usando algoritmo seguro nativo do PHP
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        // Consulta preparada (Prepared Statement) para impedir SQL Injection
        $sql = "INSERT INTO usuarios (nome, telefone, email, senha) VALUES (:nome, :telefone, :email, :senha)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nome' => $nome,
            ':telefone' => $telefone,
            ':email' => $email,
            ':senha' => $senhaHash
        ]);

        header('Location: index.php?status=sucesso');
        exit();

    } catch (PDOException $e) {
        // Trata erro de e-mail duplicado (código SQL 23000 / SQLite constraint 19)
        if ($e->getCode() == '23000' || strpos($e->getMessage(), 'UNIQUE constraint failed') !== false) {
            $mensagemErro = 'Este e-mail já está cadastrado.';
        } else {
            $mensagemErro = 'Erro ao salvar no banco: ' . $e->getMessage();
        }

        header('Location: index.php?erro=' . urlencode($mensagemErro));
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
