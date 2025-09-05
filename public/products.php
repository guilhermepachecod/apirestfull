<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/config.php';

// Verificar se o usuário está autenticado
if (!isset($_SESSION['access_token'])) {
    // Usuário não autenticado, redirecionar para a página de login
    header("Location: login.php");
    exit;
}

// Obter a lista de produtos
$products = getProducts();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product List</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <nav>
        <a href="../index.php">Home</a>
        <a href="login.php">Login</a>
    </nav>
    <h1>Product List</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Namcce</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product) { ?>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo $product['price']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
