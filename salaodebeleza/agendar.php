<?php
session_start();

// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "agenda_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Receber dados do formulário
$servico = $_POST['servico']; // Ex: Barbeiro, Cabeleireiro, etc.
$data_agendamento = $_POST['data_agendamento'];
$hora_agendamento = $_POST['hora_agendamento'];

// Combina a data e a hora selecionadas em um formato de timestamp
$data_hora_selecionada = strtotime($data_agendamento . ' ' . $hora_agendamento);
$data_hora_atual = time(); // Timestamp atual

// Verificar se a data e hora selecionadas já passaram
if ($data_hora_selecionada < $data_hora_atual) {
    die("Erro: Você não pode selecionar uma data e hora que já passaram.");
}

// Verificar se o horário já foi marcado para o mesmo serviço
$sql = "SELECT * FROM agendamentos WHERE data_agendamento = ? AND hora_agendamento = ? AND servico = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sss', $data_agendamento, $hora_agendamento, $servico);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Se já existir um agendamento com o mesmo serviço, mostrar erro
    echo "Erro: Já existe um agendamento para o serviço '$servico' neste horário.";
} else {
    // Caso não tenha nenhum conflito, pode salvar o agendamento
    $sql_insert = "INSERT INTO agendamentos (servico, data_agendamento, hora_agendamento) VALUES (?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param('sss', $servico, $data_agendamento, $hora_agendamento);
    
    if ($stmt_insert->execute()) {
        echo "Agendamento realizado com sucesso!";
    } else {
        echo "Erro ao realizar o agendamento: " . $conn->error;
    }
}

$stmt->close();
$conn->close();
?>
