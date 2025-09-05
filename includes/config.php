<?php
// config.php

//coloque o .env dentro da pasta includes

function loadEnv($file) {
    if (file_exists($file)) {
        $lines = file($file);
        foreach ($lines as $line) {
            // Remove espaços em branco e quebras de linha
            $line = trim($line);
            // Ignora linhas vazias e comentários
            if (empty($line) || $line[0] === '#') {
                continue;
            }
            // Divide a linha em chave e valor
            list($key, $value) = explode('=', $line, 2);
            // Remove aspas do valor, se existirem
            $key = trim($key);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            // Define a variável de ambiente
            putenv("$key=$value");
        }
    }
}

// Carrega as variáveis do arquivo .env
loadEnv(__DIR__ . '/.env');

// Configurações da API
$apiUrl = getenv('API_URL'); // Carrega a URL da API do .env
$apiToken = getenv('API_TOKEN'); // Carrega o token de acesso do .env
?>
