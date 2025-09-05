<?php
// Iniciar a sessão
session_start();

// Debug: Verifique o conteúdo da sessão
// Remova ou comente esta linha em produção
var_dump($_SESSION);

// Verificar se o usuário está autenticado
if (isset($_SESSION['access_token'])) {
    // Usuário autenticado, redirecionar para a página de produtos
    header("Location: public/products.php");
    exit;
} else {
    // Usuário não autenticado, redirecionar para a página de login
    header("Location: admin/login.php");
    exit;
}
