document.getElementById('agendamentoForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const servico = document.getElementById('servico').value;
    const data = document.getElementById('data').value;
    const hora = document.getElementById('hora').value;

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'save_calendar.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById('status').innerText = xhr.responseText;
        }
    };

    xhr.send(`servico=${servico}&data=${data}&hora=${hora}`);
});

function validarDataHora() {
    const dataAgendamento = document.getElementById('data_agendamento').value;
    const horaAgendamento = document.getElementById('hora_agendamento').value;

    const dataHoraSelecionada = new Date(dataAgendamento + 'T' + horaAgendamento);
    const dataHoraAtual = new Date();

    // Verificar se a data e hora selecionadas estão no passado
    if (dataHoraSelecionada < dataHoraAtual) {
        alert("Você não pode selecionar uma data e hora no passado.");
        return false; // Impede o envio do formulário
    }
    return true; // Permite o envio do formulário
}