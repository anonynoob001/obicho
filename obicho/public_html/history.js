let paginaAtual = 0; // Página atual
let tipoTransacaoAtual = 'deposito'; // Tipo de transação atual
function formatarValorParaMoeda(valor) {
    // Convertendo para formato numérico (float)
    const valorNumerico = parseFloat(valor);

    // Verificando se é um número válido antes de formatar
    if (!isNaN(valorNumerico)) {
        return valorNumerico.toLocaleString('pt-BR', {
            style: 'currency',
            currency: 'BRL'
        });
    } else {
        return 'Valor inválido'; // Trate o caso de valor inválido
    }
}

function carregarDados(pagina, tipoTransacao) {
    fetch(`api/historico/${tipoTransacao}/${pagina}`)
        .then(response => response.json())
        .then(data => {
            const tabela = document.querySelector('#tabela-transacoes tbody');
            tabela.innerHTML = ''; // Limpa a tabela antes de inserir os novos dados

            if (data.length === 0) {
                const linha = tabela.insertRow();
                const cell = linha.insertCell();
                cell.colSpan = 4;
                cell.textContent = 'Nenhum registro encontrado';
            } else {
                data.forEach(transacao => {
                    const dataTransacao = (tipoTransacao === "saque") ? transacao.horario : transacao.data;
                    const data = new Date(dataTransacao * 1000);
                    const horas = String(data.getHours()).padStart(2, '0');
                    const minutos = String(data.getMinutes()).padStart(2, '0');
                    const dia = String(data.getDate()).padStart(2, '0');
                    const mes = String(data.getMonth() + 1).padStart(2, '0');
                    const dataFormatada = `${horas}:${minutos} ${dia}/${mes}`;
                    
                    let valorFormatado = formatarValorParaMoeda(transacao.valor);

                    var color = "aguardando";
                    if (transacao.status === "Concluido" || transacao.status === "Concluida"){
                         color = "concluido";
                    }
                    const linha = tabela.insertRow();
                    linha.innerHTML = `
                        <td class="p-2 border-b border-green-500 text-center">${tipoTransacao}</td>
                        <td class="p-2 border-b border-green-500 text-center ${color}">${transacao.status}</td>
                        <td class="p-2 border-b border-green-500 text-center">${valorFormatado}</td>
                        <td class="p-2 border-b border-green-500 text-center">${dataFormatada}</td>
                    `;
                });
            }
        })
        .catch(error => console.error('Erro:', error));
}


function mudarPagina(acao) {
    if (acao === 'anterior' && paginaAtual > 1) {
        paginaAtual--;
        $("#pagina").html("Página " + paginaAtual);
        carregarDados(paginaAtual, tipoTransacaoAtual);
    } else if (acao === 'proximo') {
        // Aqui você precisa verificar se há mais registros disponíveis para exibir a próxima página
        // Por exemplo, se houver mais registros no banco de dados
        // Se sim, avance para a próxima página
        paginaAtual++;
        $("#pagina").html("Página " + paginaAtual);
        carregarDados(paginaAtual, tipoTransacaoAtual);
    } else {
        console.error('Erro: Não há página anterior disponível');
        // Aqui você pode lidar com o erro, como mostrar uma mensagem para o usuário
    }
}

function mudarTipoTransacao(tipo) {
    tipoTransacaoAtual = tipo;
    paginaAtual = 1; // Ao mudar o tipo de transação, volta para a página 1
    $("#pagina").html("Página 1");
    carregarDados(paginaAtual, tipoTransacaoAtual);
}

// Exemplo de uso:
mudarPagina("proximo"); // Carrega a primeira página ao carregar a página inicial
