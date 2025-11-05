<?php
session_start();
if (empty($_SESSION['user_id'])) {
header('Location: login.html?msg=' . urlencode('Faça login para acessar.'));
exit;
}
?>


<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Painel — Saúde e Forma</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
<h1>Olá, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
<p>Bem-vindo ao seu painel.</p>
<p><a href="logout.php">Sair</a></p>
</main>
</body>
</html>