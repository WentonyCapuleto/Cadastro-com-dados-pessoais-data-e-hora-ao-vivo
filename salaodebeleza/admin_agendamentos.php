<?php
// Iniciar sessão
session_start();

// Simples verificação de login de administrador
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: login.php'); // Redireciona para a página de login caso não esteja logado
    exit;
}

// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "agenda_db";

// Conectar ao banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Buscar todos os registros de agendamentos
$sql = "SELECT * FROM agendamentos ORDER BY data_agendamento, hora_agendamento";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Todos os Agendamentos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <h2>Agendamentos - Painel do Administrador</h2>

    <!-- Tabela de Agendamentos -->
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Serviço</th>
                <th>Data</th>
                <th>Hora</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0) { ?>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['servico']); ?></td>
                        <td><?php echo htmlspecialchars($row['data_agendamento']); ?></td>
                        <td><?php echo htmlspecialchars($row['hora_agendamento']); ?></td>
                        <td>
                            <!-- Botão para excluir agendamento -->
                            <form method="POST" action="excluir_agendamento.php" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este agendamento?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5">Nenhum agendamento encontrado</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <br>
    <a href="logout.php">Sair</a>

</body>
</html>
