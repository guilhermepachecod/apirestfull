<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Chame a função para criar o usuário na API
    $response = create_user($username, $password);
    if (isset($response['id'])) {
        // Redirecionar para a página de login ou listagem de produtos
        header("Location: login.php");
        exit;
    } else {
        $error = "Error creating user";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
    <style>
        form {
            width: 300px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        input {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 14px 20px;
            margin: 8px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Create User</h1>
    <?php if (isset($error)) { ?>
    <div class="error"><?php echo $error; ?></div>
    <?php } ?>
    <form method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Create User</button>
    </form>
</body>
</html>
