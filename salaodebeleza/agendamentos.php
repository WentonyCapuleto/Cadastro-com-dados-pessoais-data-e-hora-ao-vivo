<?php
// Conectar ao banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "agenda_db";

// Conexão com o banco
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Salvar agendamento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servico = $_POST['servico'];
    $data = $_POST['data'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO agendamentos (servico, data_agendamento, hora_agendamento) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $servico, $data, $hora);

    if ($stmt->execute()) {
        $status = "Agendamento salvo com sucesso!";
    } else {
        $status = "Erro ao salvar agendamento: " . $conn->error;
    }

    $stmt->close();
}

// Buscar agendamentos salvos
$sql = "SELECT * FROM agendamentos ORDER BY data_agendamento, hora_agendamento";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamento - Salão de Beleza</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Escolha a Data e Horário para Agendar seu Serviço</h2>
    
    <!-- Formulário de Agendamento -->
    <form method="POST" action="agendamento.php">
        <label for="servico">Serviço:</label>
        <select id="servico" name="servico" required>
            <option value="barbeiro">Barbeiro</option>
            <option value="salão de beleza">Salão de Beleza</option>
            <option value="depilação">Depilação</option>
        </select>

        <label for="data">Data:</label>
        <input type="date" id="data" name="data" required>

        <label for="hora">Hora:</label>
        <input type="time" id="hora" name="hora" required>

        <button type="submit">Agendar</button>
    </form>

    <div id="status"><?php echo isset($status) ? $status : ''; ?></div>

    <!-- Exibir agendamentos salvos -->
    <h2>Agendamentos Feitos</h2>
    <table>
        <thead>
            <tr>
                <th>Serviço</th>
                <th>Data</th>
                <th>Hora</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['servico']); ?></td>
                    <td><?php echo htmlspecialchars($row['data_agendamento']); ?></td>
                    <td><?php echo htmlspecialchars($row['hora_agendamento']); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>
