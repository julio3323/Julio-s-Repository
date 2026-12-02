<?php
// conexao.php — conexão com o MySQL (funciona no WAMP local e no Railway)
// No Railway, configure as variáveis: MYSQLHOST, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD, MYSQLPORT

$host     = getenv('MYSQLHOST') ?: 'localhost';
$banco    = getenv('MYSQLDATABASE') ?: 'app_aqua';
$usuario  = getenv('MYSQLUSER') ?: 'root';
$senhaBd  = getenv('MYSQLPASSWORD') ?: '';
$porta    = getenv('MYSQLPORT') ?: '3306';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$porta};dbname={$banco};charset=utf8mb4",
        $usuario,
        $senhaBd,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'erro', 'mensagem' => 'Falha ao conectar ao banco: ' . $e->getMessage()]);
    exit;
}
