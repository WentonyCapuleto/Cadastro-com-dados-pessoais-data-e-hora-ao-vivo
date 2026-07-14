<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simples verificação de admin
    if ($username === 'admin' && $password === '123') {
        $_SESSION['admin_logado'] = true;
        header('Location: admin_agendamentos.php');
        exit;
    } else {
        $erro = "Usuário ou senha inválidos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
</head>
<body>

<h2>Login Admin</h2>

<form method="POST" action="login.php">
    <label for="username">Usuário:</label>
    <input type="text" id="username" name="username" required>

    <label for="password">Senha:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Entrar</button>
</form>

<?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>

</body>
</html>
