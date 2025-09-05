<?php
session_start(); // Inicia a sessão
// Destrói a sessão
session_unset(); // Remove todas as variáveis de sessão
session_destroy(); // Destrói a sessão

// Redireciona para a página inicial ou de login
header("Location: index.php");
exit();
?>
