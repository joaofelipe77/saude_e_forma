<?php
require_once 'config.php'; // conexão com banco

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if (!$nome || !$email || !$senha) {
    header('Location: register.html?msg=' . urlencode('Por favor, preencha todos os campos.'));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: register.html?msg=' . urlencode('E-mail inválido.'));
    exit;
}

if (strlen($senha) < 6) {
    header('Location: register.html?msg=' . urlencode('A senha deve ter pelo menos 6 caracteres.'));
    exit;
}

// Verifica se e-mail já existe
$stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header('Location: register.html?msg=' . urlencode('E-mail já cadastrado.'));
    exit;
}

// Criptografa e salva
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)');
$stmt->execute([$nome, $email, $senha_hash]);

header('Location: login.html?msg=' . urlencode('Cadastro realizado com sucesso! Faça login.'));
exit;
?>