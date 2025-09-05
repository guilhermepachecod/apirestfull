<?php
session_start();
require_once '../includes/functions.php';

// Verificar se o usuário está autenticado
if (!isset($_SESSION['access_token'])) {
    // Usuário não autenticado, redirecionar para a página de login
    header("Location: ../public/login.php");
    exit;
}

// Obter a lista de tokens
$tokens = getTokens();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $tokenId = isset($_POST['token_id']) ? $_POST['token_id'] : null;
    $newToken = $_POST['new_token'];

    if ($action === 'create') {
        $createdToken = createToken($newToken);
    } elseif ($action === 'delete') {
        $deletedToken = deleteToken($tokenId);
    }

    // Redirecionar para a página de gerenciamento de tokens
    header("Location: tokens.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Token Management</title>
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
    <h1>Token Management</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Token</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tokens as $token) { ?>
            <tr>
                <td><?php echo $token['id']; ?></td>
                <td><?php echo $token['value']; ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="token_id" value="<?php echo $token['id']; ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <h2>Create New Token</h2>
    <form method="post">
        <input type="hidden" name="action" value="create">
        <label for="new_token">New Token:</label>
        <input type="text" id="new_token" name="new_token" required>
        <button type="submit">Create</button>
    </form>
</body>
</html>
