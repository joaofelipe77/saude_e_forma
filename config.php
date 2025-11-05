<?php
// config.php — coloque fora da pasta pública se possível
$host = 'localhost';
$db = 'saude_e_forma';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES => false,
];


try {
$pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
// Em produção, não exiba detalhes do erro para o usuário
exit('Erro ao conectar ao banco de dados.');
}