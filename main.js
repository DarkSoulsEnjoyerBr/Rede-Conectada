/**
 * assets/js/main.js
 * Scripts auxiliares para a aplicação Rede Conectada
 */

// ========================================
// FUNÇÃO: Validar Email em Tempo Real
// ========================================

/**
 * Função para validar se um email é válido usando regex
 * @param {string} email Email a validar
 * @return {boolean} True se válido, false caso contrário
 */
function validarEmailJS(email) {
    // Regex para validar formato básico de email
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// ========================================
// FUNÇÃO: Verificar Vagas de Evento
// ========================================

/**
 * Função para verificar vagas disponíveis via AJAX
 * @param {number} eventoId ID do evento
 */
function verificarVagas(eventoId) {
    // Faz requisição AJAX para API de verificação de vagas
    fetch('api/check_seats.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'evento_id=' + eventoId
    })
    .then(response => response.json()) // Converte resposta para JSON
    .then(data => {
        // Exibe as informações de vagas
        console.log('Vagas disponíveis:', data.vagas_disponiveis);
    })
    .catch(error => {
        console.error('Erro ao verificar vagas:', error);
    });
}

// ========================================
// FUNÇÃO: Exibir Notificação
// ========================================

/**
 * Função para exibir uma notificação ao usuário
 * @param {string} mensagem Mensagem a exibir
 * @param {string} tipo Tipo de notificação (success, error, info, warning)
 * @param {number} duracao Duração em ms (padrão: 5000)
 */
function exibirNotificacao(mensagem, tipo = 'info', duracao = 5000) {
    // Cria um elemento de notificação
    const notificacao = document.createElement('div');
    notificacao.className = `alert alert-${tipo} alert-dismissible fade show`;
    notificacao.style.position = 'fixed';
    notificacao.style.top = '20px';
    notificacao.style.right = '20px';
    notificacao.style.zIndex = '9999';
    notificacao.style.maxWidth = '400px';
    
    // Define a mensagem
    notificacao.innerHTML = `
        ${mensagem}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Adiciona à página
    document.body.appendChild(notificacao);
    
    // Remove automaticamente após o tempo especificado
    if (duracao > 0) {
        setTimeout(() => {
            notificacao.remove();
        }, duracao);
    }
}

// ========================================
// FUNÇÃO: Formatar Data
// ========================================

/**
 * Função para formatar uma data para o padrão brasileiro (dd/mm/yyyy)
 * @param {string} data Data em formato YYYY-MM-DD
 * @return {string} Data formatada
 */
function formatarData(data) {
    const date = new Date(data);
    const dia = String(date.getDate()).padStart(2, '0');
    const mes = String(date.getMonth() + 1).padStart(2, '0');
    const ano = date.getFullYear();
    return `${dia}/${mes}/${ano}`;
}

// ========================================
// FUNÇÃO: Formatar Hora
// ========================================

/**
 * Função para formatar hora em formato HH:MM
 * @param {string} hora Hora em formato HH:MM:SS
 * @return {string} Hora formatada HH:MM
 */
function formatarHora(hora) {
    return hora.substring(0, 5); // Pega apenas HH:MM
}

// ========================================
// FUNÇÃO: Confirmar Ação
// ========================================

/**
 * Função para confirmar uma ação perigosa (como delete)
 * @param {string} mensagem Mensagem de confirmação
 * @return {boolean} True se confirmado, false caso contrário
 */
function confirmarAcao(mensagem = 'Tem certeza que deseja realizar esta ação?') {
    return confirm(mensagem);
}

// ========================================
// EVENT LISTENERS - Executados ao carregar página
// ========================================

// Aguarda o DOM estar completamente carregado
document.addEventListener('DOMContentLoaded', function() {
    // Inicializa tooltips do Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Valida e formata campos de entrada em tempo real
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"]');
    inputs.forEach(input => {
        // Remove espaços em branco no início e final ao sair do campo
        input.addEventListener('blur', function() {
            this.value = this.value.trim();
        });
    });

    // Confirma a exclusão antes de realizar
    const btnDeletar = document.querySelectorAll('a[onclick*="confirm"]');
    btnDeletar.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // A confirmação já é feita via onclick no HTML, não precisa fazer aqui
        });
    });
});

// ========================================
// FUNÇÃO: Fazer Logout Seguro
// ========================================

/**
 * Função para fazer logout com confirmação
 */
function fazerLogout() {
    if (confirmarAcao('Tem certeza que deseja sair?')) {
        window.location.href = 'index.php?acao=logout';
    }
}

// ========================================
// FUNÇÃO: Buscar Eventos por Categoria
// ========================================

/**
 * Função para buscar eventos de uma categoria específica via AJAX
 * @param {number} categoriaId ID da categoria
 */
function buscarEventosPorCategoria(categoriaId) {
    // Faz requisição para buscar eventos da categoria
    fetch(`api/get_events.php?categoria_id=${categoriaId}`)
        .then(response => response.json())
        .then(data => {
            if (data.sucesso) {
                // Atualiza a página com os novos eventos
                console.log('Eventos encontrados:', data.total);
                // Aqui você poderia atualizar dinamicamente a página
            } else {
                exibirNotificacao('Erro ao buscar eventos', 'danger');
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            exibirNotificacao('Erro na requisição', 'danger');
        });
}

// ========================================
// FUNÇÃO: Carregar Eventos Dinamicamente
// ========================================

/**
 * Função para carregar lista de eventos em JSON
 * Útil para atualizar eventos sem recarregar a página
 */
function carregarEventos() {
    fetch('api/get_events.php')
        .then(response => response.json())
        .then(data => {
            if (data.sucesso) {
                // Armazena os eventos em variável global para uso
                window.eventos = data.eventos;
                console.log('Eventos carregados:', data.total);
            }
        })
        .catch(error => {
            console.error('Erro ao carregar eventos:', error);
        });
}

// ========================================
// FUNÇÃO: Validar Formulário
// ========================================

/**
 * Função para validar um formulário antes de submit
 * @param {HTMLFormElement} form Formulário a validar
 * @return {boolean} True se válido, false caso contrário
 */
function validarFormulario(form) {
    // Obtém todos os campos obrigatórios com atributo 'required'
    const camposObrigatorios = form.querySelectorAll('[required]');
    
    for (let campo of camposObrigatorios) {
        // Verifica se o campo está vazio
        if (!campo.value.trim()) {
            exibirNotificacao(`O campo "${campo.name}" é obrigatório`, 'warning');
            campo.focus(); // Foca no campo vazio
            return false;
        }

        // Se for email, valida o formato
        if (campo.type === 'email' && !validarEmailJS(campo.value)) {
            exibirNotificacao('Email inválido', 'warning');
            campo.focus();
            return false;
        }
    }
    
    return true; // Formulário válido
}

// ========================================
// FUNÇÃO: Countdown Timer
// ========================================

/**
 * Função para criar um contador regressivo
 * Útil para eventos que estão começando em breve
 * @param {string} dataAlvo Data alvo no formato YYYY-MM-DD HH:MM:SS
 * @param {string} elementoId ID do elemento onde mostrar o countdown
 */
function iniciarCountdown(dataAlvo, elementoId) {
    const elemento = document.getElementById(elementoId);
    if (!elemento) return;

    // Função que será executada a cada segundo
    function atualizarCountdown() {
        const agora = new Date().getTime();
        const alvo = new Date(dataAlvo).getTime();
        const diferenca = alvo - agora;

        // Se a data passou
        if (diferenca < 0) {
            elemento.innerHTML = '<span class="text-danger">Evento começou!</span>';
            return;
        }

        // Calcula dias, horas, minutos e segundos
        const dias = Math.floor(diferenca / (1000 * 60 * 60 * 24));
        const horas = Math.floor((diferenca % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutos = Math.floor((diferenca % (1000 * 60 * 60)) / (1000 * 60));
        const segundos = Math.floor((diferenca % (1000 * 60)) / 1000);

        // Mostra o countdown formatado
        elemento.innerHTML = `${dias}d ${horas}h ${minutos}m ${segundos}s`;
    }

    // Atualiza a cada segundo
    atualizarCountdown();
    setInterval(atualizarCountdown, 1000);
}

// ========================================
// FUNÇÃO: Exportar Tabela para CSV
// ========================================

/**
 * Função para exportar uma tabela para arquivo CSV
 * @param {string} tableId ID da tabela a exportar
 * @param {string} nomeArquivo Nome do arquivo (sem extensão)
 */
function exportarTabelaCSV(tableId, nomeArquivo = 'relatorio') {
    const tabela = document.getElementById(tableId);
    if (!tabela) return;

    // Obtém todas as linhas da tabela
    let csv = '';
    const linhas = tabela.querySelectorAll('tr');

    linhas.forEach(linha => {
        const colunas = linha.querySelectorAll('td, th');
        const valores = [];

        colunas.forEach(coluna => {
            valores.push('"' + coluna.textContent.trim() + '"');
        });

        csv += valores.join(',') + '\n';
    });

    // Cria um blob com o conteúdo CSV
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);

    // Configura o link de download
    link.setAttribute('href', url);
    link.setAttribute('download', nomeArquivo + '.csv');
    link.style.visibility = 'hidden';

    // Clica no link para iniciar o download
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// ========================================
// FUNÇÃO: Imprimir Página
// ========================================

/**
 * Função para imprimir uma seção da página
 * @param {string} elementoId ID do elemento a imprimir
 */
function imprimirElemento(elementoId) {
    const elemento = document.getElementById(elementoId);
    if (!elemento) return;

    // Abre a janela de impressão
    const janela = window.open('', '', 'height=600,width=800');
    janela.document.write('<html><head><title>Impressão</title>');
    janela.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
    janela.document.write('</head><body>');
    janela.document.write(elemento.innerHTML);
    janela.document.write('</body></html>');
    janela.document.close();
    janela.print();
}
