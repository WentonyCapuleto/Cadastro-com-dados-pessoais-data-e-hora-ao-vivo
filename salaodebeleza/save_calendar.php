<?php
// Conectar ao banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "agenda_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Receber os dados
$servico = $_POST['servico'];
$data = $_POST['data'];
$hora = $_POST['hora'];

// Inserir dados no banco
$sql = "INSERT INTO agendamentos (servico, data_agendamento, hora_agendamento) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sss', $servico, $data, $hora);

if ($stmt->execute()) {
    echo "Agendamento salvo com sucesso!";
} else {
    echo "Erro ao salvar agendamento: " . $conn->error;
}

$stmt->close();
$conn->close();
?>
