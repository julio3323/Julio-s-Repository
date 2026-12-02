<?php
// migrate.php — Endpoint temporário para criar tabelas no Railway
// ACESSO: https://julio-s-repository-production-dd0c03cc.up.railway.app/migrate.php
// APÓS USAR, APAGUE ESTE ARQUIVO POR SEGURANÇA!

header('Content-Type: application/json; charset=utf-8');

require 'conexao.php';

try {
    // Lê o arquivo SQL
    $sql = file_get_contents(__DIR__ . '/app_aqua.sql');
    
    if ($sql === false) {
        throw new Exception('Não foi possível ler app_aqua.sql');
    }

    // Divide em statements individuais (separados por ;)
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        fn($s) => $s !== '' && !str_starts_with($s, '--')
    );

    $executados = 0;
    $erros = [];

    foreach ($statements as $stmt) {
        try {
            $pdo->exec($stmt);
            $executados++;
        } catch (PDOException $e) {
            // Ignora erros de "já existe" (IF NOT EXISTS)
            if ($e->getCode() !== '42S01' && $e->getCode() !== '1050' && $e->getCode() !== '1061') {
                $erros[] = ['sql' => substr($stmt, 0, 100) . '...', 'erro' => $e->getMessage()];
            }
        }
    }

    // Verifica se tabelas foram criadas
    $tabelas = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

    echo json_encode([
        'status' => 'sucesso',
        'mensagem' => "Migração executada. {$executados} statements rodados.",
        'tabelas_criadas' => $tabelas,
        'erros_ignorados' => $erros
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Falha na migração: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}