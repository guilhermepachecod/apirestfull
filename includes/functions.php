<?php
// Configurações da API
require_once 'api.php';

// Função para verificar a conexão com a API
function checkApiConnection($apiUrl) {
    $response = @file_get_contents($apiUrl);
    return $response !== false;
}

// Função para obter o status da API
function getApiStatus($apiUrl) {
    return checkApiConnection($apiUrl) ? "Conectado" : "Desconectado";
}

// Funções para interagir com a API
function login($username, $password) {
    global $apiUrl;
    $url = "$apiUrl/token";
    $data = [
        "username" => $username,
        "password" => $password
    ];
    $response = callApi("POST", $url, [], $data);
    return json_decode($response, true);
}

function create_user($username, $password) {
    global $apiUrl, $apiToken; // Certifique-se de que $apiUrl está definido corretamente
    $url = "$apiUrl/users"; // URL da API para criar um usuário
    $headers = [
        "Authorization: Bearer $apiToken", 
        "Content-Type: application/json",
        "Accept: application/json" // Adiciona o cabeçalho Accept
    ];
    $data = [
        "username" => $username,
        "password" => $password
    ];
    
    // Chamada à API
    $response = callApi("POST", $url, $headers, $data);
    return json_decode($response, true);
}



function getTokens($skip = 0, $limit = 10) {
    global $apiUrl, $apiToken;
    $url = "$apiUrl/tokens?skip=$skip&limit=$limit";
    $headers = ["Authorization: Bearer $apiToken"];
    $response = callApi("GET", $url, $headers);
    return json_decode($response, true);
}

function createToken($token) {
    global $apiUrl, $apiToken;
    $url = "$apiUrl/tokens";
    
    // Configura os cabeçalhos
    $headers = [
        "Authorization: Bearer $apiToken", 
        "Content-Type: application/json",
        "Accept: application/json" // Adiciona o cabeçalho Accept
    ];
    
    // Prepara os dados para envio
    $data = json_encode([
        'id'    => 0, // O ID pode ser gerado automaticamente pelo banco de dados
        'value' => $token
    ]);
    
    // Chama a função para fazer a requisição
    $response = callApi("POST", $url, $headers, $data);
    
    return json_decode($response, true);
}


function deleteToken($tokenId) {
    global $apiUrl, $apiToken;
    $url = "$apiUrl/tokens/$tokenId";
    $headers = ["Authorization: Bearer $apiToken"];
    $response = callApi("DELETE", $url, $headers);
    return $response;
}

function getProducts($skip = 0, $limit = 10) {
    global $apiUrl, $apiToken;
    $url = "$apiUrl/products?skip=$skip&limit=$limit";
    $headers = ["Authorization: Bearer $apiToken"];
    $response = callApi("GET", $url, $headers);
    return json_decode($response, true);
}

function createProduct($name, $price) {
    global $apiUrl, $apiToken;
    $url = "$apiUrl/products/";
    $headers = ["Authorization: Bearer $apiToken", "Content-Type: application/json"];
    $data = ["name" => $name, "price" => $price];
    $response = callApi("POST", $url, $headers, $data);
    return json_decode($response, true);
}

function updateProduct($productId, $name, $price) {
    global $apiUrl, $apiToken;
    $url = "$apiUrl/products/$productId";
    $headers = ["Authorization: Bearer $apiToken", "Content-Type: application/json"];
    $data = ["name" => $name, "price" => $price];
    $response = callApi("PUT", $url, $headers, $data);
    return json_decode($response, true);
}

function deleteProduct($productId) {
    global $apiUrl, $apiToken;
    $url = "$apiUrl/products/$productId";
    $headers = ["Authorization: Bearer $apiToken"];
    $response = callApi("DELETE", $url, $headers);
    return $response;
}


