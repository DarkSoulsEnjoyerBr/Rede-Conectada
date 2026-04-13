/**
 * script.js
 * Lógica principal da aplicação Rede Conectada
 * SPA (Single Page Application) com JavaScript vanilla
 * Utiliza localStorage para persistência de dados
 */

// ========================================
// CLASSE: Banco de Dados (localStorage)
// ========================================

class Database {
    // Define a chave raiz do localStorage
    static CHAVE_RAIZ = 'rede_conectada';

    /**
     * Salva dados no localStorage
     * @param {string} categoria Categoria dos dados
     * @param {array} dados Array de objetos
     */
    static salvar(categoria, dados) {
        const chave = `${this.CHAVE_RAIZ}_${categoria}`;
        localStorage.setItem(chave, JSON.stringify(dados));
    }

    /**
     * Obtém dados do localStorage
     * @param {string} categoria Categoria dos dados
     * @returns {array} Array de objetos ou array vazio
     */
    static obter(categoria) {
        const chave = `${this.CHAVE_RAIZ}_${categoria}`;
        const dados = localStorage.getItem(chave);
        return dados ? JSON.parse(dados) : [];
    }

    /**
     * Limpa todos os dados do localStorage
     */
    static limpar() {
        const chaves = Object.keys(localStorage);
        chaves.forEach(chave => {
            if (chave.startsWith(this.CHAVE_RAIZ)) {
                localStorage.removeItem(chave);
            }
        });
    }

    /**
     * Gera um ID único
     * Útil para criar novos registros
     */
    static gerarId() {
        return Date.now().toString(36) + Math.random().toString(36).substr(2);
    }

    /**
     * Inicializa banco com dados de teste
     */
    static inicializar() {
        // Verifica se já foi inicializado
        if (localStorage.getItem(`${this.CHAVE_RAIZ}_inicializado`)) {
            return;
        }

        // Dados de teste
        const categorias = [
            { id: 1, nome: 'Tecnologia' },
            { id: 2, nome: 'Educação' },
            { id: 3, nome: 'Networking' },
            { id: 4, nome: 'Cultura' },
            { id: 5, nome: 'Esportes' }
        ];

        const usuarios = [
            {
                id: 1,
                nome: 'Administrador Sistema',
                email: 'admin@rede.com',
                senha: this.hashSenha('12345'),
                tipo: 'admin',
                criado_em: new Date().toISOString()
            },
            {
                id: 2,
                nome: 'João Silva',
                email: 'joao@rede.com',
                senha: this.hashSenha('12345'),
                tipo: 'participante',
                criado_em: new Date().toISOString()
            },
            {
                id: 3,
                nome: 'Maria Santos',
                email: 'maria@rede.com',
                senha: this.hashSenha('12345'),
                tipo: 'participante',
                criado_em: new Date().toISOString()
            },
            {
                id: 4,
                nome: 'Pedro Oliveira',
                email: 'pedro@rede.com',
                senha: this.hashSenha('12345'),
                tipo: 'participante',
                criado_em: new Date().toISOString()
            }
        ];

        const eventos = [
            {
                id: 1,
                titulo: 'Workshop de PHP Avançado',
                descricao: 'Aprenda técnicas avançadas de programação em PHP com boas práticas.',
                data: '2026-05-15',
                hora_inicio: '09:00',
                hora_fim: '12:00',
                local: 'Sala 101 - Centro Tech',
                capacidade: 30,
                preco: 50.00,
                categoria_id: 1,
                criado_por: 1,
                criado_em: new Date().toISOString()
            },
            {
                id: 2,
                titulo: 'Conferência de Inovação 2026',
                descricao: 'Tendências de tecnologia e inovação digital para os próximos anos.',
                data: '2026-06-20',
                hora_inicio: '14:00',
                hora_fim: '18:00',
                local: 'Auditório Principal',
                capacidade: 100,
                preco: 100.00,
                categoria_id: 1,
                criado_por: 1,
                criado_em: new Date().toISOString()
            },
            {
                id: 3,
                titulo: 'Networking de Profissionais',
                descricao: 'Conecte-se com outros profissionais da área em ambiente descontraído.',
                data: '2026-05-25',
                hora_inicio: '19:00',
                hora_fim: '21:00',
                local: 'Hotel Plaza Centro',
                capacidade: 50,
                preco: 25.00,
                categoria_id: 3,
                criado_por: 1,
                criado_em: new Date().toISOString()
            },
            {
                id: 4,
                titulo: 'Seminário de Educação Digital',
                descricao: 'Transformação digital na educação: desafios, oportunidades e soluções.',
                data: '2026-06-10',
                hora_inicio: '10:00',
                hora_fim: '12:00',
                local: 'Auditório Educação',
                capacidade: 40,
                preco: 30.00,
                categoria_id: 2,
                criado_por: 1,
                criado_em: new Date().toISOString()
            },
            {
                id: 5,
                titulo: 'Maratona de Programação',
                descricao: 'Competição de programação com prêmios em dinheiro para os vencedores.',
                data: '2026-07-05',
                hora_inicio: '08:00',
                hora_fim: '17:00',
                local: 'Laboratório de Informática',
                capacidade: 25,
                preco: 0.00,
                categoria_id: 1,
                criado_por: 1,
                criado_em: new Date().toISOString()
            }
        ];

        const inscricoes = [
            { id: 1, usuario_id: 2, evento_id: 1, data_inscricao: new Date().toISOString(), status: 'ativa' },
            { id: 2, usuario_id: 2, evento_id: 2, data_inscricao: new Date().toISOString(), status: 'ativa' },
            { id: 3, usuario_id: 3, evento_id: 1, data_inscricao: new Date().toISOString(), status: 'ativa' },
            { id: 4, usuario_id: 3, evento_id: 3, data_inscricao: new Date().toISOString(), status: 'ativa' },
            { id: 5, usuario_id: 4, evento_id: 2, data_inscricao: new Date().toISOString(), status: 'ativa' },
        ];

        // Salva todos os dados
        this.salvar('categorias', categorias);
        this.salvar('usuarios', usuarios);
        this.salvar('eventos', eventos);
        this.salvar('inscricoes', inscricoes);

        // Marca como inicializado
        localStorage.setItem(`${this.CHAVE_RAIZ}_inicializado`, 'true');
    }

    /**
     * Hash simples da senha (em produção usar bcrypt real)
     * @param {string} senha Senha em texto plano
     * @returns {string} Hash da senha
     */
    static hashSenha(senha) {
        // Simples hash para exemplo - em produção usar bcrypt
        return btoa(senha); // Base64 encode (não é seguro, apenas exemplo)
    }

    /**
     * Verifica se a senha está correta
     * @param {string} senhaPlana Senha em texto plano
     * @param {string} senhaHash Hash armazenado
     * @returns {boolean}
     */
    static verificarSenha(senhaPlana, senhaHash) {
        return this.hashSenha(senhaPlana) === senhaHash;
    }
}

// ========================================
// CLASSE: Autenticação
// ========================================

class Auth {
    /**
     * Faz login do usuário
     * @param {Event} event Evento do formulário
     */
    fazerLogin(event) {
        event.preventDefault();

        // Obtém dados do formulário
        const email = document.getElementById('loginEmail').value.trim();
        const senha = document.getElementById('loginSenha').value;
        const erroDiv = document.getElementById('loginErro');

        // Limpa mensagem de erro
        erroDiv.classList.add('d-none');
        erroDiv.textContent = '';

        // Busca usuário no banco
        const usuarios = Database.obter('usuarios');
        const usuario = usuarios.find(u => u.email === email);

        // Valida credenciais
        if (!usuario || !Database.verificarSenha(senha, usuario.senha)) {
            erroDiv.textContent = '❌ Email ou senha inválidos';
            erroDiv.classList.remove('d-none');
            return;
        }

        // Armazena sessão do usuário
        this.criarSessao(usuario);

        // Redireciona conforme tipo de usuário
        if (usuario.tipo === 'admin') {
            app.irPara('dashboard');
        } else {
            app.irPara('home');
        }

        // Mostra mensagem de sucesso
        this.exibirNotificacao(`✅ Bem-vindo, ${usuario.nome}!`, 'success');
    }

    /**
     * Faz registro de novo usuário
     * @param {Event} event Evento do formulário
     */
    fazerRegistro(event) {
        event.preventDefault();

        // Obtém dados do formulário
        const nome = document.getElementById('registroNome').value.trim();
        const email = document.getElementById('registroEmail').value.trim();
        const senha = document.getElementById('registroSenha').value;
        const confirmar = document.getElementById('registroConfirmar').value;

        const erroDiv = document.getElementById('registroErro');
        const sucessoDiv = document.getElementById('registroSucesso');

        // Limpa mensagens
        erroDiv.classList.add('d-none');
        sucessoDiv.classList.add('d-none');

        // Validações
        if (!nome || nome.length < 3) {
            this.exibirErro('Nome deve ter pelo menos 3 caracteres', erroDiv);
            return;
        }

        if (!this.validarEmail(email)) {
            this.exibirErro('Email inválido', erroDiv);
            return;
        }

        if (senha.length < 6) {
            this.exibirErro('Senha deve ter pelo menos 6 caracteres', erroDiv);
            return;
        }

        if (senha !== confirmar) {
            this.exibirErro('As senhas não coincidem', erroDiv);
            return;
        }

        // Verifica se email já existe
        const usuarios = Database.obter('usuarios');
        if (usuarios.some(u => u.email === email)) {
            this.exibirErro('Este email já está cadastrado', erroDiv);
            return;
        }

        // Cria novo usuário
        const novoUsuario = {
            id: Database.gerarId(),
            nome: nome,
            email: email,
            senha: Database.hashSenha(senha),
            tipo: 'participante',
            criado_em: new Date().toISOString()
        };

        // Salva no banco
        usuarios.push(novoUsuario);
        Database.salvar('usuarios', usuarios);

        // Mostra sucesso
        sucessoDiv.textContent = '✅ Conta criada com sucesso! Redirecionando...';
        sucessoDiv.classList.remove('d-none');

        // Limpa formulário
        document.getElementById('formRegistro').reset();

        // Redireciona após 2 segundos
        setTimeout(() => {
            app.irPara('login');
        }, 2000);
    }

    /**
     * Valida se um email é válido
     * @param {string} email Email a validar
     * @returns {boolean}
     */
    validarEmail(email) {
        // Regex básica para validar email
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    /**
     * Cria sessão do usuário logado
     * @param {object} usuario Objeto do usuário
     */
    criarSessao(usuario) {
        // Armazena sessão no localStorage
        const sessao = {
            usuario_id: usuario.id,
            usuario_nome: usuario.nome,
            usuario_email: usuario.email,
            tipo_usuario: usuario.tipo,
            logado_em: new Date().toISOString()
        };

        localStorage.setItem(`${Database.CHAVE_RAIZ}_sessao`, JSON.stringify(sessao));
    }

    /**
     * Obtém sessão atual
     * @returns {object|null} Sessão ou null se não estiver logado
     */
    obterSessao() {
        const sessao = localStorage.getItem(`${Database.CHAVE_RAIZ}_sessao`);
        return sessao ? JSON.parse(sessao) : null;
    }

    /**
     * Verifica se usuário está logado
     * @returns {boolean}
     */
    estaLogado() {
        return this.obterSessao() !== null;
    }

    /**
     * Faz logout do usuário
     */
    fazerLogout() {
        localStorage.removeItem(`${Database.CHAVE_RAIZ}_sessao`);
        app.irPara('home');
        this.exibirNotificacao('✅ Logout realizado com sucesso', 'info');
    }

    /**
     * Exibe notificação ao usuário
     * @param {string} mensagem Mensagem a exibir
     * @param {string} tipo Tipo (success, danger, warning, info)
     */
    exibirNotificacao(mensagem, tipo = 'info') {
        const alerta = document.createElement('div');
        alerta.className = `alert alert-${tipo} alert-dismissible fade show`;
        alerta.style.position = 'fixed';
        alerta.style.top = '20px';
        alerta.style.right = '20px';
        alerta.style.zIndex = '9999';
        alerta.style.maxWidth = '400px';

        alerta.innerHTML = `
            ${mensagem}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(alerta);

        // Remove após 5 segundos
        setTimeout(() => {
            alerta.remove();
        }, 5000);
    }

    /**
     * Exibe erro no formulário
     * @param {string} mensagem Mensagem de erro
     * @param {HTMLElement} erroDiv Div para exibir erro
     */
    exibirErro(mensagem, erroDiv) {
        erroDiv.textContent = '❌ ' + mensagem;
        erroDiv.classList.remove('d-none');
    }
}

// ========================================
// CLASSE: Modelo de Evento
// ========================================

class Evento {
    /**
     * Obter todos os eventos
     * @returns {array} Array de eventos
     */
    static obterTodos() {
        return Database.obter('eventos');
    }

    /**
     * Obter evento por ID
     * @param {number} id ID do evento
     * @returns {object|null} Evento ou null
     */
    static obterPorId(id) {
        const eventos = this.obterTodos();
        return eventos.find(e => e.id == id) || null;
    }

    /**
     * Criar novo evento
     * @param {object} dados Dados do evento
     * @returns {object} Evento criado
     */
    static criar(dados) {
        const eventos = this.obterTodos();

        const novoEvento = {
            id: Database.gerarId(),
            titulo: dados.titulo,
            descricao: dados.descricao,
            data: dados.data,
            hora_inicio: dados.hora_inicio,
            hora_fim: dados.hora_fim,
            local: dados.local,
            capacidade: parseInt(dados.capacidade),
            preco: parseFloat(dados.preco || 0),
            categoria_id: parseInt(dados.categoria_id),
            criado_por: auth.obterSessao().usuario_id,
            criado_em: new Date().toISOString()
        };

        eventos.push(novoEvento);
        Database.salvar('eventos', eventos);

        return novoEvento;
    }

    /**
     * Atualizar evento
     * @param {number} id ID do evento
     * @param {object} dados Novos dados
     * @returns {boolean} Sucesso ou fracasso
     */
    static atualizar(id, dados) {
        const eventos = this.obterTodos();
        const indice = eventos.findIndex(e => e.id == id);

        if (indice === -1) {
            return false;
        }

        // Atualiza apenas os campos fornecidos
        if (dados.titulo) eventos[indice].titulo = dados.titulo;
        if (dados.descricao) eventos[indice].descricao = dados.descricao;
        if (dados.data) eventos[indice].data = dados.data;
        if (dados.hora_inicio) eventos[indice].hora_inicio = dados.hora_inicio;
        if (dados.hora_fim) eventos[indice].hora_fim = dados.hora_fim;
        if (dados.local) eventos[indice].local = dados.local;
        if (dados.capacidade) eventos[indice].capacidade = parseInt(dados.capacidade);
        if (dados.preco !== undefined) eventos[indice].preco = parseFloat(dados.preco);
        if (dados.categoria_id) eventos[indice].categoria_id = parseInt(dados.categoria_id);

        Database.salvar('eventos', eventos);
        return true;
    }

    /**
     * Deletar evento
     * @param {number} id ID do evento
     * @returns {boolean}
     */
    static deletar(id) {
        const eventos = this.obterTodos();
        const indice = eventos.findIndex(e => e.id == id);

        if (indice === -1) {
            return false;
        }

        eventos.splice(indice, 1);
        Database.salvar('eventos', eventos);

        // Também deleta as inscrições deste evento
        const inscricoes = Database.obter('inscricoes');
        const inscricopesFiltered = inscricoes.filter(i => i.evento_id != id);
        Database.salvar('inscricoes', inscricopesFiltered);

        return true;
    }

    /**
     * Contar inscritos em um evento
     * @param {number} evento_id ID do evento
     * @returns {number}
     */
    static contarInscritos(evento_id) {
        const inscricoes = Database.obter('inscricoes');
        return inscricoes.filter(i => i.evento_id == evento_id && i.status === 'ativa').length;
    }

    /**
     * Obter vagas disponíveis
     * @param {number} evento_id ID do evento
     * @returns {number}
     */
    static obterVagas(evento_id) {
        const evento = this.obterPorId(evento_id);
        if (!evento) return 0;
        return evento.capacidade - this.contarInscritos(evento_id);
    }
}

// ========================================
// CLASSE: Modelo de Inscrição
// ========================================

class Inscricao {
    /**
     * Inscrever usuário em evento
     * @param {number} usuario_id ID do usuário
     * @param {number} evento_id ID do evento
     * @returns {object} { sucesso: boolean, mensagem: string }
     */
    static inscrever(usuario_id, evento_id) {
        // Verifica se usuário já está inscrito
        const inscricoes = Database.obter('inscricoes');
        if (inscricoes.some(i => i.usuario_id == usuario_id && i.evento_id == evento_id && i.status === 'ativa')) {
            return { sucesso: false, mensagem: 'Você já está inscrito neste evento' };
        }

        // Verifica se há vagas
        const vagas = Evento.obterVagas(evento_id);
        if (vagas <= 0) {
            return { sucesso: false, mensagem: 'Este evento atingiu sua capacidade máxima de vagas' };
        }

        // Cria nova inscrição
        const novaInscricao = {
            id: Database.gerarId(),
            usuario_id: usuario_id,
            evento_id: evento_id,
            data_inscricao: new Date().toISOString(),
            status: 'ativa'
        };

        inscricoes.push(novaInscricao);
        Database.salvar('inscricoes', inscricoes);

        return { sucesso: true, mensagem: 'Inscrição realizada com sucesso!' };
    }

    /**
     * Cancelar inscrição
     * @param {number} usuario_id ID do usuário
     * @param {number} evento_id ID do evento
     * @returns {boolean}
     */
    static cancelar(usuario_id, evento_id) {
        const inscricoes = Database.obter('inscricoes');
        const inscricao = inscricoes.find(i => i.usuario_id == usuario_id && i.evento_id == evento_id);

        if (!inscricao) {
            return false;
        }

        inscricao.status = 'cancelada';
        Database.salvar('inscricoes', inscricoes);
        return true;
    }

    /**
     * Obter inscrições de um usuário
     * @param {number} usuario_id ID do usuário
     * @returns {array}
     */
    static obterDoUsuario(usuario_id) {
        const inscricoes = Database.obter('inscricoes');
        return inscricoes.filter(i => i.usuario_id == usuario_id && i.status === 'ativa');
    }

    /**
     * Obter inscritos em um evento
     * @param {number} evento_id ID do evento
     * @returns {array}
     */
    static obterDoEvento(evento_id) {
        const inscricoes = Database.obter('inscricoes');
        return inscricoes.filter(i => i.evento_id == evento_id && i.status === 'ativa');
    }

    /**
     * Verifica se usuário está inscrito
     * @param {number} usuario_id ID do usuário
     * @param {number} evento_id ID do evento
     * @returns {boolean}
     */
    static jaInscrito(usuario_id, evento_id) {
        const inscricoes = Database.obter('inscricoes');
        return inscricoes.some(i => i.usuario_id == usuario_id && i.evento_id == evento_id && i.status === 'ativa');
    }
}

// ========================================
// CLASSE: Controladora de Aplicação
// ========================================

class App {
    /**
     * Construtor
     */
    constructor() {
        this.paginaAtual = 'home';
        this.subPaginaAtual = null;
        this.historicoNavegacao = []; // Pilha para voltar
        this.eventoAtual = null;
        this.inicializar();
    }

    /**
     * Inicializa a aplicação
     */
    inicializar() {
        // Inicializa banco de dados
        Database.inicializar();

        // Renderiza navegação
        this.renderizarNavegacao();

        // Se não tiver sessão e tentar acessar página protegida, vai pra home
        if (!auth.estaLogado()) {
            this.irPara('home');
        } else {
            this.irPara('home');
        }
    }

    /**
     * Renderiza a navegação conforme estado de login
     */
    renderizarNavegacao() {
        const navMenu = document.getElementById('navMenu');
        navMenu.innerHTML = '';

        if (auth.estaLogado()) {
            const sessao = auth.obterSessao();

            // Menu para usuário logado
            navMenu.innerHTML = `
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="app.irPara('home')">🏠 Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="app.irPara('meus_eventos')">📅 Meus Eventos</a>
                </li>
                ${sessao.tipo_usuario === 'admin' ? `
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="app.irPara('dashboard')">👨‍💼 Dashboard</a>
                </li>
                ` : ''}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarUserDropdown" role="button" data-bs-toggle="dropdown">
                        👤 ${sessao.usuario_nome}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarUserDropdown">
                        <li>
                            <a class="dropdown-item" href="#" onclick="auth.fazerLogout()">🚪 Sair</a>
                        </li>
                    </ul>
                </li>
            `;
        } else {
            // Menu para usuário não logado
            navMenu.innerHTML = `
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="app.irPara('home')">🏠 Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="app.irPara('login')">🔐 Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="app.irPara('registro')">📝 Cadastro</a>
                </li>
            `;
        }
    }

    /**
     * Navega para uma página/rota
     * @param {string} pagina Nome da página (home, login, etc)
     * @param {string} subPagina Sub-página para alguns casos (opcioanl)
     */
    irPara(pagina, subPagina = null) {
        // Adiciona página atual ao histórico (para poder voltar)
        this.historicoNavegacao.push({
            pagina: this.paginaAtual,
            subPagina: this.subPaginaAtual
        });

        this.paginaAtual = pagina;
        this.subPaginaAtual = subPagina;

        // Renderiza conteúdo baseado na página
        switch (pagina) {
            case 'login':
                this.renderizarLogin();
                break;
            case 'registro':
                this.renderizarRegistro();
                break;
            case 'home':
                this.renderizarHome();
                break;
            case 'evento':
                this.renderizarDetalhesEvento();
                break;
            case 'meus_eventos':
                if (!auth.estaLogado()) {
                    this.irPara('login');
                } else {
                    this.renderizarMeusEventos();
                }
                break;
            case 'dashboard':
                if (!auth.estaLogado() || auth.obterSessao().tipo_usuario !== 'admin') {
                    this.irPara('home');
                } else {
                    this.renderizarDashboard(subPagina);
                }
                break;
            case 'verInscritos':
                if (!auth.estaLogado() || auth.obterSessao().tipo_usuario !== 'admin') {
                    this.irPara('home');
                } else {
                    this.renderizarVerInscritos(subPagina);
                }
                break;
            case 'editarEvento':
                if (!auth.estaLogado() || auth.obterSessao().tipo_usuario !== 'admin') {
                    this.irPara('home');
                } else {
                    this.renderizarEditarEvento(subPagina);
                }
                break;
            default:
                this.irPara('home');
        }

        // Renderiza navegação
        this.renderizarNavegacao();
    }

    /**
     * Volta para página anterior
     */
    voltar() {
        if (this.historicoNavegacao.length > 0) {
            // Remove a página atual do histórico
            const anterior = this.historicoNavegacao.pop();
            
            // Atualiza sem adicionar ao histórico novamente
            this.paginaAtual = anterior.pagina;
            this.subPaginaAtual = anterior.subPagina;
            
            // Limpa histórico temporáriamente para não duplicar
            const historico = this.historicoNavegacao.slice();
            this.historicoNavegacao = [];
            
            // Re-renderiza a página anterior
            switch (anterior.pagina) {
                case 'home':
                    this.renderizarHome();
                    break;
                case 'dashboard':
                    this.renderizarDashboard(anterior.subPagina);
                    break;
                case 'evento':
                    this.renderizarDetalhesEvento();
                    break;
                case 'meus_eventos':
                    this.renderizarMeusEventos();
                    break;
                default:
                    this.renderizarHome();
            }
            
            // Restaura histórico
            this.historicoNavegacao = historico;
        } else {
            // Se não há histórico, volta para home
            this.paginaAtual = 'home';
            this.subPaginaAtual = null;
            this.renderizarHome();
        }

        this.renderizarNavegacao();
    }

    /**
     * Renderiza página de login
     */
    renderizarLogin() {
        const template = document.getElementById('template-login');
        const conteudo = template.content.cloneNode(true);
        this.renderizarConteudo(conteudo);
    }

    /**
     * Renderiza página de registro
     */
    renderizarRegistro() {
        const template = document.getElementById('template-registro');
        const conteudo = template.content.cloneNode(true);
        this.renderizarConteudo(conteudo);
    }

    /**
     * Renderiza página home com lista de eventos
     */
    renderizarHome() {
        const template = document.getElementById('template-home');
        const conteudo = template.content.cloneNode(true);

        // Obtém todos os eventos
        const eventos = Evento.obterTodos();
        const eventosList = conteudo.getElementById('eventosList');

        // Renderiza cada evento como card
        eventos.forEach(evento => {
            const cardTemplate = document.getElementById('template-card-evento');
            const card = cardTemplate.content.cloneNode(true);

            // Preenche informações do evento
            card.querySelector('.badge').textContent = this.obterNomeCategoria(evento.categoria_id);
            card.querySelector('.card-title').textContent = evento.titulo;
            card.querySelector('.card-text').textContent = evento.descricao.substring(0, 100) + '...';
            card.querySelector('.data-evento').textContent = this.formatarData(evento.data);
            card.querySelector('.hora-evento').textContent = `${evento.hora_inicio} - ${evento.hora_fim}`;
            card.querySelector('.local-evento').textContent = evento.local;

            // Informações de inscritos
            const inscritos = Evento.contarInscritos(evento.id);
            card.querySelector('.inscritos-evento').textContent = `${inscritos}/${evento.capacidade} inscritos`;

            // Preço
            const precoSpan = card.querySelector('.preco-evento');
            if (evento.preco > 0) {
                precoSpan.textContent = `R$ ${evento.preco.toFixed(2)}`;
            } else {
                precoSpan.textContent = 'Gratuito';
                precoSpan.className = 'text-success';
            }

            // Botão de detalhes
            const vagas = Evento.obterVagas(evento.id);
            const cardFooter = card.querySelector('.card-footer');
            if (vagas > 0) {
                cardFooter.innerHTML = `
                    <a href="#" onclick="app.abrirEvento(${evento.id})" class="btn btn-primary btn-sm w-100">
                        Ver Detalhes
                    </a>
                `;
            } else {
                cardFooter.innerHTML = `
                    <button class="btn btn-secondary btn-sm w-100" disabled>❌ Evento Lotado</button>
                `;
            }

            eventosList.appendChild(card);
        });

        this.renderizarConteudo(conteudo);
    }

    /**
     * Abre detalhes de um evento
     * @param {number} eventoId ID do evento
     */
    abrirEvento(eventoId) {
        // Armazena evento atual
        this.eventoAtual = eventoId;
        this.paginaAtual = 'evento';
        this.renderizarDetalhesEvento();
    }

    /**
     * Renderiza página de detalhes do evento
     */
    renderizarDetalhesEvento() {
        const eventoId = this.eventoAtual;
        const evento = Evento.obterPorId(eventoId);

        if (!evento) {
            this.irPara('home');
            return;
        }

        const template = document.getElementById('template-evento-detalhes');
        const conteudo = template.content.cloneNode(true);

        // Preenche informações gerais
        conteudo.querySelector('h1').textContent = evento.titulo;
        conteudo.querySelector('.badge').textContent = this.obterNomeCategoria(evento.categoria_id);

        const vagas = Evento.obterVagas(evento.id);
        const inscritos = Evento.contarInscritos(evento.id);
        conteudo.querySelectorAll('.badge')[1].textContent = `${inscritos}/${evento.capacidade} inscritos`;

        // Informações do card
        const infoDiv = conteudo.querySelector('.card-body');
        infoDiv.querySelector('.data-evento').textContent = this.formatarData(evento.data);
        infoDiv.querySelector('.hora-evento').textContent = `${evento.hora_inicio} - ${evento.hora_fim}`;
        infoDiv.querySelector('.local-evento').textContent = evento.local;
        infoDiv.querySelector('.capacidade-evento').textContent = evento.capacidade;
        if (evento.preco > 0) {
            infoDiv.querySelector('.preco-evento').textContent = `R$ ${evento.preco.toFixed(2)}`;
        } else {
            infoDiv.querySelector('.preco-evento').textContent = 'Gratuito';
        }

        // Descrição
        conteudo.querySelectorAll('.card-body')[1].querySelector('p').textContent = evento.descricao;

        // Barra de progresso de vagas
        const progressBar = conteudo.querySelector('.progress-bar');
        const percentualUsado = (inscritos / evento.capacidade) * 100;
        progressBar.style.width = `${percentualUsado}%`;
        progressBar.className = vagas > 0 ? 'progress-bar bg-success' : 'progress-bar bg-danger';

        conteudo.querySelector('.vagas-info').textContent = `${vagas} de ${evento.capacidade} vagas`;

        // Botão de inscrição
        const sidebarBody = conteudo.querySelector('.sticky-top .card-body');
        const botoesDiv = document.createElement('div');
        botoesDiv.id = 'botoesInscricao';

        if (auth.estaLogado()) {
            const sessao = auth.obterSessao();
            const jaInscrito = Inscricao.jaInscrito(sessao.usuario_id, evento.id);

            if (jaInscrito) {
                botoesDiv.innerHTML = '<div class="alert alert-info mt-2">✅ Você já está inscrito neste evento!</div>';
            } else if (vagas > 0) {
                botoesDiv.innerHTML = `
                    <button class="btn btn-success w-100 mt-2" onclick="app.inscreverEvento(${evento.id})">
                        ✅ Inscrever-se
                    </button>
                    <div id="mensagemInscricao"></div>
                `;
            } else {
                botoesDiv.innerHTML = '<div class="alert alert-warning mt-2">❌ Este evento atingiu sua capacidade máxima</div>';
            }
        } else {
            botoesDiv.innerHTML = `
                <p class="text-center text-muted mt-2">
                    <a href="#" onclick="app.irPara('login')">Faça login</a> para se inscrever
                </p>
            `;
        }

        sidebarBody.appendChild(botoesDiv);

        this.renderizarConteudo(conteudo);
        this.renderizarNavegacao();
    }

    /**
     * Inscreve usuário em evento via AJAX
     * @param {number} eventoId ID do evento
     */
    inscreverEvento(eventoId) {
        const sessao = auth.obterSessao();
        const resultado = Inscricao.inscrever(sessao.usuario_id, eventoId);

        const msgDiv = document.getElementById('mensagemInscricao');
        const btn = event.target;

        if (resultado.sucesso) {
            msgDiv.innerHTML = `<div class="alert alert-success mt-2">✅ ${resultado.mensagem}</div>`;
            btn.style.display = 'none';

            // Recarrega a página do evento após 2 segundos
            setTimeout(() => {
                this.renderizarDetalhesEvento();
            }, 2000);

            auth.exibirNotificacao(resultado.mensagem, 'success');
        } else {
            msgDiv.innerHTML = `<div class="alert alert-danger mt-2">❌ ${resultado.mensagem}</div>`;
            auth.exibirNotificacao(resultado.mensagem, 'danger');
        }
    }

    /**
     * Renderiza página "Meus Eventos"
     */
    renderizarMeusEventos() {
        const sessao = auth.obterSessao();
        const inscricoes = Inscricao.obterDoUsuario(sessao.usuario_id);

        const template = document.getElementById('template-meus-eventos');
        const conteudo = template.content.cloneNode(true);

        const tbody = conteudo.getElementById('meusEventosBody');

        if (inscricoes.length === 0) {
            const row = conteudo.getElementById('meusEventosTable').parentElement.parentElement;
            row.innerHTML = '<div class="alert alert-info">Você ainda não está inscrito em nenhum evento. <a href="#" onclick="app.irPara(\'home\')">Veja os eventos disponíveis</a></div>';
            this.renderizarConteudo(conteudo);
            return;
        }

        // Renderiza cada inscrição
        inscricoes.forEach(inscricao => {
            const evento = Evento.obterPorId(inscricao.evento_id);
            if (!evento) return;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${evento.titulo}</td>
                <td>${this.formatarData(evento.data)}</td>
                <td>${evento.hora_inicio} - ${evento.hora_fim}</td>
                <td>${evento.local}</td>
                <td>
                    <a href="#" onclick="app.abrirEvento(${evento.id})" class="btn btn-sm btn-info">
                        Ver Detalhes
                    </a>
                </td>
            `;

            tbody.appendChild(row);
        });

        this.renderizarConteudo(conteudo);
    }

    /**
     * Renderiza dashboard admin
     * @param {string} subPagina Sub-página (listar, criar, editar, etc)
     */
    renderizarDashboard(subPagina = null) {
        const sessao = auth.obterSessao();

        if (!subPagina) {
            subPagina = 'listar';
        }

        const template = document.getElementById('template-dashboard');
        const conteudo = template.content.cloneNode(true);

        // Adapta layout para mobile
        const dashRow = conteudo.querySelector('.row');
        dashRow.className = 'row flex-column-reverse flex-md-row';

        const sidebar = conteudo.querySelector('.col-md-2');
        sidebar.className = 'col-md-2 col-10 mx-auto mx-md-0 mb-3 mb-md-0';
        
        const sidebarListGroup = sidebar.querySelector('.list-group');
        sidebarListGroup.className = 'list-group list-group-horizontal list-group-horizontal-md';

        const mainContent = conteudo.querySelector('.col-md-10');
        mainContent.className = 'col-md-10 col-12';

        const dashboardContent = conteudo.getElementById('dashboardContent');

        // Define qual conteúdo renderizar
        if (subPagina === 'listar') {
            // Atualiza o menu para marcar como ativo
            conteudo.querySelectorAll('.list-group-item').forEach((item, index) => {
                if (index === 0) {
                    item.classList.add('ativo');
                }
            });

            this.renderizarListaEventosAdmin(dashboardContent);
        } else if (subPagina === 'criar') {
            // Atualiza o menu para marcar como ativo
            conteudo.querySelectorAll('.list-group-item').forEach((item, index) => {
                if (index === 1) {
                    item.classList.add('ativo');
                }
            });

            this.renderizarCriarEvento(dashboardContent);
        }

        this.renderizarConteudo(conteudo);
    }

    /**
     * Renderiza lista de eventos no admin
     * @param {HTMLElement} container Container para renderizar
     */
    renderizarListaEventosAdmin(container) {
        const eventos = Evento.obterTodos();

        container.innerHTML = `
            <h2>📋 Todos os Eventos</h2>
            <div class="table-responsive mt-3">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Título</th>
                            <th>Data</th>
                            <th>Inscritos</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        `;

        const tbody = container.querySelector('tbody');

        eventos.forEach(evento => {
            const inscritos = Evento.contarInscritos(evento.id);
            const row = document.createElement('tr');

            row.innerHTML = `
                <td>${evento.titulo}</td>
                <td>${this.formatarData(evento.data)}</td>
                <td>${inscritos}/${evento.capacidade}</td>
                <td>
                    <a href="#" onclick="app.verInscritos(${evento.id})" class="btn btn-sm btn-info">
                        👥 Inscritos
                    </a>
                    <a href="#" onclick="app.editarEvento(${evento.id})" class="btn btn-sm btn-warning">
                        ✏️ Editar
                    </a>
                    <a href="#" onclick="app.deletarEvento(${evento.id})" class="btn btn-sm btn-danger">
                        🗑️ Deletar
                    </a>
                </td>
            `;

            tbody.appendChild(row);
        });
    }

    /**
     * Renderiza formulário de criar evento
     * @param {HTMLElement} container Container para renderizar
     */
    renderizarCriarEvento(container) {
        const categorias = Database.obter('categorias');

        container.innerHTML = `
            <h2>➕ Criar Novo Evento</h2>
            <form id="formCriarEvento" onsubmit="app.salvarEvento(event)" class="mt-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="titulo" class="form-label">Título do Evento *</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="categoria_id" class="form-label">Categoria *</label>
                        <select class="form-control" id="categoria_id" name="categoria_id" required>
                            <option value="">--- Selecione uma categoria ---</option>
                            ${categorias.map(c => `<option value="${c.id}">${c.nome}</option>`).join('')}
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="descricao" class="form-label">Descrição *</label>
                    <textarea class="form-control" id="descricao" name="descricao" rows="4" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="data" class="form-label">Data *</label>
                        <input type="date" class="form-control" id="data" name="data" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="hora_inicio" class="form-label">Hora de Início *</label>
                        <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="hora_fim" class="form-label">Hora de Término *</label>
                        <input type="time" class="form-control" id="hora_fim" name="hora_fim" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="local" class="form-label">Local *</label>
                        <input type="text" class="form-control" id="local" name="local" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="capacidade" class="form-label">Capacidade Máxima *</label>
                        <input type="number" class="form-control" id="capacidade" name="capacidade" min="1" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="preco" class="form-label">Preço (R$)</label>
                        <input type="number" class="form-control" id="preco" name="preco" step="0.01" min="0" value="0">
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="#" onclick="app.irPara('dashboard', 'listar')" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">✅ Criar Evento</button>
                </div>
            </form>
        `;
    }

    /**
     * Salva novo evento
     * @param {Event} event Evento do formulário
     */
    salvarEvento(event) {
        event.preventDefault();

        // Coleta dados do formulário
        const dados = {
            titulo: document.getElementById('titulo').value,
            descricao: document.getElementById('descricao').value,
            data: document.getElementById('data').value,
            hora_inicio: document.getElementById('hora_inicio').value,
            hora_fim: document.getElementById('hora_fim').value,
            local: document.getElementById('local').value,
            capacidade: document.getElementById('capacidade').value,
            preco: document.getElementById('preco').value,
            categoria_id: document.getElementById('categoria_id').value
        };

        // Valida campos obrigatórios
        if (!dados.titulo || !dados.descricao || !dados.data || !dados.local || !dados.capacidade || !dados.categoria_id) {
            auth.exibirNotificacao('Todos os campos marcados com * são obrigatórios', 'warning');
            return;
        }

        // Cria o evento
        Evento.criar(dados);

        auth.exibirNotificacao('✅ Evento criado com sucesso!', 'success');

        // Volta para lista
        setTimeout(() => {
            this.irPara('dashboard', 'listar');
        }, 1500);
    }

    /**
     * Ver inscritos em um evento
     * @param {number} eventoId ID do evento
     */
    verInscritos(eventoId) {
        this.eventoAtualId = eventoId;
        this.irPara('verInscritos', eventoId);
    }

    /**
     * Renderiza página de inscritos
     * @param {number} eventoId ID do evento
     */
    renderizarVerInscritos(eventoId) {
        const evento = Evento.obterPorId(eventoId);
        if (!evento) {
            this.irPara('dashboard', 'listar');
            return;
        }

        const inscritos = Inscricao.obterDoEvento(eventoId);

        const html = document.createElement('div');
        html.className = 'row';
        html.innerHTML = `
            <div class="col-lg-12">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h2 class="mb-0">👥 Inscritos em: ${evento.titulo}</h2>
                    <button class="btn btn-outline-secondary btn-sm" onclick="app.voltar()">
                        ← Voltar
                    </button>
                </div>
                
                <p class="text-muted">Total de inscritos: <strong>${inscritos.length}</strong></p>

                ${inscritos.length > 0 ? `
                    <div class="table-responsive mt-3">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Data de Inscrição</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${inscritos.map(insc => {
                                    const usuario = Database.obter('usuarios').find(u => u.id === insc.usuario_id);
                                    return `
                                        <tr>
                                            <td>${usuario ? usuario.nome : 'Desconhecido'}</td>
                                            <td>${usuario ? usuario.email : 'N/A'}</td>
                                            <td>${this.formatarData(insc.data_inscricao.split('T')[0])}</td>
                                        </tr>
                                    `;
                                }).join('')}
                            </tbody>
                        </table>
                    </div>
                ` : `
                    <div class="alert alert-info mt-3">
                        Nenhuma inscrição para este evento ainda.
                    </div>
                `}
            </div>
        `;

        this.renderizarConteudo(html);
    }

    /**
     * Editar evento
     * @param {number} eventoId ID do evento
     */
    editarEvento(eventoId) {
        this.eventoParaEditar = eventoId;
        this.irPara('editarEvento', eventoId);
    }

    /**
     * Renderiza página de edição de evento
     * @param {number} eventoId ID do evento
     */
    renderizarEditarEvento(eventoId) {
        const evento = Evento.obterPorId(eventoId);
        if (!evento) {
            this.irPara('dashboard', 'listar');
            return;
        }

        const categorias = Database.obter('categorias');

        const html = document.createElement('div');
        html.className = 'row';
        html.innerHTML = `
            <div class="col-lg-8 col-md-10 col-sm-12">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h2 class="mb-0">✏️ Editar Evento</h2>
                    <button class="btn btn-outline-secondary btn-sm" onclick="app.voltar()">
                        ← Voltar
                    </button>
                </div>
                
                <form id="formEditar" onsubmit="app.salvarEdicaoEvento(event, ${eventoId})" class="mt-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_titulo" class="form-label">Título do Evento *</label>
                            <input type="text" class="form-control" id="edit_titulo" name="titulo" value="${evento.titulo}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_categoria_id" class="form-label">Categoria *</label>
                            <select class="form-control" id="edit_categoria_id" name="categoria_id" required>
                                ${categorias.map(c => `<option value="${c.id}" ${c.id === evento.categoria_id ? 'selected' : ''}>${c.nome}</option>`).join('')}
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_descricao" class="form-label">Descrição *</label>
                        <textarea class="form-control" id="edit_descricao" name="descricao" rows="4" required>${evento.descricao}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label for="edit_data" class="form-label">Data *</label>
                            <input type="date" class="form-control" id="edit_data" name="data" value="${evento.data}" required>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label for="edit_hora_inicio" class="form-label">Hora de Início *</label>
                            <input type="time" class="form-control" id="edit_hora_inicio" name="hora_inicio" value="${evento.hora_inicio}" required>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label for="edit_hora_fim" class="form-label">Hora de Término *</label>
                            <input type="time" class="form-control" id="edit_hora_fim" name="hora_fim" value="${evento.hora_fim}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 col-sm-6 mb-3">
                            <label for="edit_local" class="form-label">Local *</label>
                            <input type="text" class="form-control" id="edit_local" name="local" value="${evento.local}" required>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label for="edit_capacidade" class="form-label">Capacidade Máxima *</label>
                            <input type="number" class="form-control" id="edit_capacidade" name="capacidade" value="${evento.capacidade}" min="1" required>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label for="edit_preco" class="form-label">Preço (R$)</label>
                            <input type="number" class="form-control" id="edit_preco" name="preco" value="${evento.preco}" step="0.01" min="0">
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <button type="button" class="btn btn-secondary" onclick="app.voltar()">Cancelar</button>
                        <button type="submit" class="btn btn-primary">💾 Salvar Alterações</button>
                    </div>
                </form>
            </div>
        `;

        this.renderizarConteudo(html);
    }

    /**
     * Salva edição de evento
     * @param {Event} event Evento do formulário
     * @param {number} eventoId ID do evento
     */
    salvarEdicaoEvento(event, eventoId) {
        event.preventDefault();

        const dados = {
            titulo: document.getElementById('edit_titulo').value,
            descricao: document.getElementById('edit_descricao').value,
            data: document.getElementById('edit_data').value,
            hora_inicio: document.getElementById('edit_hora_inicio').value,
            hora_fim: document.getElementById('edit_hora_fim').value,
            local: document.getElementById('edit_local').value,
            capacidade: document.getElementById('edit_capacidade').value,
            preco: document.getElementById('edit_preco').value,
            categoria_id: document.getElementById('edit_categoria_id').value
        };

        if (Evento.atualizar(eventoId, dados)) {
            auth.exibirNotificacao('✅ Evento atualizado com sucesso!', 'success');
            setTimeout(() => {
                this.irPara('dashboard', 'listar');
            }, 1500);
        } else {
            auth.exibirNotificacao('❌ Erro ao atualizar evento', 'danger');
        }
    }

    /**
     * Deleta um evento
     * @param {number} eventoId ID do evento
     */
    deletarEvento(eventoId) {
        if (confirm('Tem certeza que deseja deletar este evento?')) {
            if (Evento.deletar(eventoId)) {
                auth.exibirNotificacao('✅ Evento deletado com sucesso!', 'success');
                setTimeout(() => {
                    this.irPara('dashboard', 'listar');
                }, 1500);
            } else {
                auth.exibirNotificacao('❌ Erro ao deletar evento', 'danger');
            }
        }
    }

    /**
     * Renderiza conteúdo na div principal
     * @param {Node} conteudo Nó do DOM
     */
    renderizarConteudo(conteudo) {
        const appContent = document.getElementById('app-content');
        appContent.innerHTML = '';
        appContent.appendChild(conteudo);
    }

    /**
     * Obtém nome da categoria
     * @param {number} categoriaId ID da categoria
     * @returns {string} Nome da categoria
     */
    obterNomeCategoria(categoriaId) {
        const categorias = Database.obter('categorias');
        const categoria = categorias.find(c => c.id === categoriaId);
        return categoria ? categoria.nome : 'Sem categoria';
    }

    /**
     * Formata data para DD/MM/YYYY
     * @param {string} data Data em formato YYYY-MM-DD
     * @returns {string} Data formatada
     */
    formatarData(data) {
        const [year, month, day] = data.split('-');
        return `${day}/${month}/${year}`;
    }
}

// ========================================
// INSTÂNCIAS GLOBAIS
// ========================================

// Cria instâncias globais para usar em onclick
const auth = new Auth();
const app = new App();

// Inicializa ao carregar página
document.addEventListener('DOMContentLoaded', () => {
    // Tudo já foi inicializado, apenas aguardando eventos
});
