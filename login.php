<?php
session_start();
require_once 'config.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: login.html');
exit;
}


$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';


if (!$email || !$senha) {
header('Location: login.html?msg=' . urlencode('Preencha e-mail e senha.'));
exit;
}


$stmt = $pdo->prepare('SELECT id, nome, senha_hash FROM usuarios WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();


if (!$user || !password_verify($senha, $user['senha_hash'])) {
header('Location: login.html?msg=' . urlencode('E-mail ou senha incorretos.'));
exit;
}


// Login bem-sucedido
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['nome'];


header('Location: painel.php');
exit;