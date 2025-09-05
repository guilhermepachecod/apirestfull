<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/config.php';

// Verificar se o usuário está autenticado
if (!isset($_SESSION['access_token'])) {
    // Usuário não autenticado, redirecionar para a página de login
    header("Location: ../public/login.php");
    exit;
}

// Obter a lista de produtos
$products = getProducts();

// Lógica de criação, edição e exclusão de produtos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $productId = isset($_POST['product_id']) ? $_POST['product_id'] : null;
    $productName = $_POST['name'];
    $productPrice = $_POST['price'];

    if ($action === 'create') {
        $createdProduct = createProduct($productName, $productPrice);
    } elseif ($action === 'update') {
        $updatedProduct = updateProduct($productId, $productName, $productPrice);
    } elseif ($action === 'delete') {
        $deletedProduct = deleteProduct($productId);
    }

    // Redirecionar para a página de gerenciamento de produtos
    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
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
        form {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <nav>
            <a href="home.php">Home</a>
        </nav>
    <h1>Product Management</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product) { ?>
            <tr>
                <td><?php echo $product['id']; ?></td>
                <td><?php echo $product['name']; ?></td>
                <td><?php echo $product['price']; ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="action" value="update">
                        <input type="text" name="name" value="<?php echo $product['name']; ?>">
                        <input type="number" name="price" value="<?php echo $product['price']; ?>">
                        <button type="submit">Update</button>
                    </form>
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <h2>Create New Product</h2>
    <form method="post">
        <input type="hidden" name="action" value="create">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
        <label for="price">Price:</label>
        <input type="number" id="price" name="price" required>
        <button type="submit">Create</button>
    </form>
</body>
</html>
