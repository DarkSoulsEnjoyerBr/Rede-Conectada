&lt;?php
/**
 * index.php
 * Arquivo principal - Router da aplicação
 * Define as rotas e carrega as páginas apropriadas
 */

// Inclui configurações e conexão
require_once 'config.php';

// Inclui os models
require_once 'models/Usuario.php';
require_once 'models/Evento.php';
require_once 'models/Inscricao.php';

// Instancia os models
$modelUsuario = new Usuario();
$modelEvento = new Evento();
$modelInscricao = new Inscricao();

// Obtém a ação da URL (padrão: home)
$acao = isset($_GET['acao']) ? sanitizar($_GET['acao']) : 'home';

// Obtém o ID de parâmetros (se houver)
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// ========================================
// ROTA: HOME (Página inicial com eventos)
// ========================================
if ($acao === 'home') {
    // Obtém todos os eventos ativos
    $eventos = $modelEvento->listar(true);
    
    // Verifica se usuário está logado
    $usuario_logado = isset($_SESSION['usuario_id']);

    // Se houver POST, processa a mensagem de retorno
    $mensagem = '';
    $tipo_mensagem = 'info';

    // Inclui o header
    include 'includes/header.php';
    ?>
    
    &lt;main class="container mt-4 mb-4"&gt;
        &lt;div class="row"&gt;
            &lt;div class="col-lg-12"&gt;
                &lt;h1 class="mb-4"&gt;🎉 Eventos Disponíveis&lt;/h1&gt;
                
                &lt;?php if (!empty($eventos)): ?&gt;
                    &lt;div class="row"&gt;
                        &lt;?php foreach ($eventos as $evento): ?&gt;
                            &lt;div class="col-md-6 col-lg-4 mb-4"&gt;
                                &lt;div class="card evento-card h-100 shadow-sm"&gt;
                                    &lt;div class="card-body"&gt;
                                        &lt;!-- Categoria do evento --&gt;
                                        &lt;span class="badge bg-primary mb-2"&gt;&lt;?= htmlspecialchars($evento['categoria_nome'] ?? 'Sem categoria') ?&gt;&lt;/span&gt;
                                        
                                        &lt;!-- Título do evento --&gt;
                                        &lt;h5 class="card-title"&gt;&lt;?= htmlspecialchars($evento['titulo']) ?&gt;&lt;/h5&gt;
                                        
                                        &lt;!-- Descrição (truncada) --&gt;
                                        &lt;p class="card-text text-muted"&gt;
                                            &lt;?= htmlspecialchars(substr($evento['descricao'], 0, 100)) ?&gt;...
                                        &lt;/p&gt;
                                        
                                        &lt;!-- Informações do evento --&gt;
                                        &lt;ul class="list-unstyled small"&gt;
                                            &lt;li&gt;&lt;i class="bi bi-calendar"&gt;&lt;/i&gt; &lt;?= date('d/m/Y', strtotime($evento['data_evento'])) ?&gt;&lt;/li&gt;
                                            &lt;li&gt;&lt;i class="bi bi-clock"&gt;&lt;/i&gt; &lt;?= substr($evento['hora_inicio'], 0, 5) ?&gt; - &lt;?= substr($evento['hora_fim'], 0, 5) ?&gt;&lt;/li&gt;
                                            &lt;li&gt;&lt;i class="bi bi-geo-alt"&gt;&lt;/i&gt; &lt;?= htmlspecialchars($evento['local']) ?&gt;&lt;/li&gt;
                                            &lt;li&gt;&lt;i class="bi bi-people"&gt;&lt;/i&gt; &lt;?= $evento['total_inscritos'] ?&gt;/&lt;?= $evento['capacidade_maxima'] ?&gt; inscritos&lt;/li&gt;
                                        &lt;/ul&gt;
                                        
                                        &lt;!-- Preço do ingresso (se houver) --&gt;
                                        &lt;?php if ($evento['preco_ingresso'] > 0): ?&gt;
                                            &lt;p class="mb-0"&gt;&lt;strong&gt;Preço: R$ &lt;?= number_format($evento['preco_ingresso'], 2, ',', '.') ?&gt;&lt;/strong&gt;&lt;/p&gt;
                                        &lt;?php else: ?&gt;
                                            &lt;p class="mb-0 text-success"&gt;&lt;strong&gt;Gratuito&lt;/strong&gt;&lt;/p&gt;
                                        &lt;?php endif; ?&gt;
                                    &lt;/div&gt;
                                    
                                    &lt;div class="card-footer bg-white border-top"&gt;
                                        &lt;!-- Verifica se há vagas disponíveis --&gt;
                                        &lt;?php if ($evento['vagas_disponiveis'] > 0): ?&gt;
                                            &lt;a href="index.php?acao=evento&id=&lt;?= $evento['id'] ?&gt;" class="btn btn-primary btn-sm w-100"&gt;
                                                Ver Detalhes
                                            &lt;/a&gt;
                                        &lt;?php else: ?&gt;
                                            &lt;button class="btn btn-secondary btn-sm w-100" disabled&gt;
                                                ❌ Evento Lotado
                                            &lt;/button&gt;
                                        &lt;?php endif; ?&gt;
                                    &lt;/div&gt;
                                &lt;/div&gt;
                            &lt;/div&gt;
                        &lt;?php endforeach; ?&gt;
                    &lt;/div&gt;
                &lt;?php else: ?&gt;
                    &lt;!-- Mensagem quando não há eventos --&gt;
                    &lt;div class="alert alert-info"&gt;
                        Nenhum evento disponível no momento. Verifique novamente em breve!
                    &lt;/div&gt;
                &lt;?php endif; ?&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/main&gt;

    &lt;?php
    // Inclui o footer
    include 'includes/footer.php';
}

// ========================================
// ROTA: LOGIN
// ========================================
elseif ($acao === 'login') {
    // Se usuário já está logado, redireciona
    if (isset($_SESSION['usuario_id'])) {
        header('Location: index.php');
        exit;
    }

    // Processa POST do formulário de login
    $erro = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = isset($_POST['email']) ? sanitizar($_POST['email']) : '';
        $senha = isset($_POST['senha']) ? $_POST['senha'] : '';

        // Valida campos obrigatórios
        if (empty($email) || empty($senha)) {
            $erro = 'Email e senha são obrigatórios';
        } else {
            // Tenta autenticar o usuário
            $usuario = $modelUsuario->autenticar($email, $senha);

            if ($usuario) {
                // Login bem-sucedido - cria a sessão
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

                // Redireciona baseado no tipo de usuário
                if ($usuario['tipo_usuario'] === 'admin') {
                    header('Location: index.php?acao=dashboard_admin');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                $erro = 'Email ou senha inválidos';
            }
        }
    }

    // Inclui header e página de login
    include 'includes/header.php';
    ?>
    
    &lt;main class="container mt-5 mb-5"&gt;
        &lt;div class="row justify-content-center"&gt;
            &lt;div class="col-md-5"&gt;
                &lt;div class="card shadow-lg"&gt;
                    &lt;div class="card-body p-4"&gt;
                        &lt;h1 class="text-center mb-4"&gt;🔐 Login&lt;/h1&gt;

                        &lt;?php if (!empty($erro)): ?&gt;
                            &lt;div class="alert alert-danger"&gt;&lt;?= htmlspecialchars($erro) ?&gt;&lt;/div&gt;
                        &lt;?php endif; ?&gt;

                        &lt;form method="POST"&gt;
                            &lt;div class="mb-3"&gt;
                                &lt;label for="email" class="form-label"&gt;Email&lt;/label&gt;
                                &lt;input type="email" class="form-control" id="email" name="email" required&gt;
                            &lt;/div&gt;

                            &lt;div class="mb-3"&gt;
                                &lt;label for="senha" class="form-label"&gt;Senha&lt;/label&gt;
                                &lt;input type="password" class="form-control" id="senha" name="senha" required&gt;
                            &lt;/div&gt;

                            &lt;button type="submit" class="btn btn-primary w-100"&gt;Entrar&lt;/button&gt;
                        &lt;/form&gt;

                        &lt;hr&gt;

                        &lt;p class="text-center"&gt;
                            Não tem conta? &lt;a href="index.php?acao=registro"&gt;Cadastre-se aqui&lt;/a&gt;
                        &lt;/p&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/main&gt;

    &lt;?php
    include 'includes/footer.php';
}

// ========================================
// ROTA: REGISTRO (Cadastro de novo usuário)
// ========================================
elseif ($acao === 'registro') {
    // Se usuário já está logado, redireciona
    if (isset($_SESSION['usuario_id'])) {
        header('Location: index.php');
        exit;
    }

    $erro = '';
    $sucesso = false;

    // Processa POST do formulário de registro
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = isset($_POST['nome']) ? sanitizar($_POST['nome']) : '';
        $email = isset($_POST['email']) ? sanitizar($_POST['email']) : '';
        $senha = isset($_POST['senha']) ? $_POST['senha'] : '';
        $confirmar_senha = isset($_POST['confirmar_senha']) ? $_POST['confirmar_senha'] : '';

        // Valida campos obrigatórios
        if (empty($nome) || empty($email) || empty($senha) || empty($confirmar_senha)) {
            $erro = 'Todos os campos são obrigatórios';
        } else if (strlen($nome) < 3) {
            $erro = 'Nome deve ter pelo menos 3 caracteres';
        } else if (!validarEmail($email)) {
            $erro = 'Email inválido';
        } else if (strlen($senha) < 6) {
            $erro = 'Senha deve ter pelo menos 6 caracteres';
        } else if ($senha !== $confirmar_senha) {
            $erro = 'As senhas não coincidem';
        } else if ($modelUsuario->emailExiste($email)) {
            $erro = 'Este email já está cadastrado';
        } else {
            // Tenta criar o novo usuário
            if ($modelUsuario->criar($nome, $email, $senha, 'participante')) {
                $sucesso = true;
            } else {
                $erro = 'Erro ao cadastrar. Tente novamente.';
            }
        }
    }

    // Inclui header
    include 'includes/header.php';
    ?>
    
    &lt;main class="container mt-5 mb-5"&gt;
        &lt;div class="row justify-content-center"&gt;
            &lt;div class="col-md-6"&gt;
                &lt;div class="card shadow-lg"&gt;
                    &lt;div class="card-body p-4"&gt;
                        &lt;h1 class="text-center mb-4"&gt;📝 Criar Conta&lt;/h1&gt;

                        &lt;?php if ($sucesso): ?&gt;
                            &lt;div class="alert alert-success"&gt;
                                ✅ Conta criada com sucesso! &lt;a href="index.php?acao=login"&gt;Faça login aqui&lt;/a&gt;
                            &lt;/div&gt;
                        &lt;?php else: ?&gt;
                            &lt;?php if (!empty($erro)): ?&gt;
                                &lt;div class="alert alert-danger"&gt;&lt;?= htmlspecialchars($erro) ?&gt;&lt;/div&gt;
                            &lt;?php endif; ?&gt;

                            &lt;form method="POST" id="formRegistro"&gt;
                                &lt;div class="mb-3"&gt;
                                    &lt;label for="nome" class="form-label"&gt;Nome Completo&lt;/label&gt;
                                    &lt;input type="text" class="form-control" id="nome" name="nome" required&gt;
                                &lt;/div&gt;

                                &lt;div class="mb-3"&gt;
                                    &lt;label for="email" class="form-label"&gt;Email&lt;/label&gt;
                                    &lt;input type="email" class="form-control" id="email" name="email" required&gt;
                                    &lt;!-- Mensagem de feedback do email (será preenchida via AJAX) --&gt;
                                    &lt;small id="emailFeedback" class="d-block mt-1"&gt;&lt;/small&gt;
                                &lt;/div&gt;

                                &lt;div class="mb-3"&gt;
                                    &lt;label for="senha" class="form-label"&gt;Senha&lt;/label&gt;
                                    &lt;input type="password" class="form-control" id="senha" name="senha" required&gt;
                                    &lt;small class="text-muted"&gt;Mínimo 6 caracteres&lt;/small&gt;
                                &lt;/div&gt;

                                &lt;div class="mb-3"&gt;
                                    &lt;label for="confirmar_senha" class="form-label"&gt;Confirmar Senha&lt;/label&gt;
                                    &lt;input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" required&gt;
                                &lt;/div&gt;

                                &lt;button type="submit" class="btn btn-primary w-100"&gt;Cadastrar&lt;/button&gt;
                            &lt;/form&gt;
                        &lt;?php endif; ?&gt;

                        &lt;hr&gt;

                        &lt;p class="text-center"&gt;
                            Já tem conta? &lt;a href="index.php?acao=login"&gt;Faça login aqui&lt;/a&gt;
                        &lt;/p&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/main&gt;

    &lt;script&gt;
    // Valida email em tempo real via AJAX quando usuário sai do campo
    document.getElementById('email').addEventListener('blur', function() {
        const email = this.value;
        const feedback = document.getElementById('emailFeedback');

        // Valida formato básico
        if (!email) {
            feedback.textContent = '';
            return;
        }

        // Faz requisição AJAX para verificar email
        fetch('api/check_email.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'email=' + encodeURIComponent(email)
        })
        .then(response => response.json())
        .then(data => {
            if (data.disponivel) {
                feedback.textContent = '✅ Email disponível';
                feedback.className = 'text-success d-block mt-1';
            } else {
                feedback.textContent = '❌ ' + data.mensagem;
                feedback.className = 'text-danger d-block mt-1';
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            feedback.textContent = 'Erro ao verificar email';
            feedback.className = 'text-danger d-block mt-1';
        });
    });
    &lt;/script&gt;

    &lt;?php
    include 'includes/footer.php';
}

// ========================================
// ROTA: EVENTO (Página de detalhes do evento)
// ========================================
elseif ($acao === 'evento' && $id !== null) {
    // Obtém os dados do evento
    $evento = $modelEvento->obterPorId($id);

    // Se evento não existe, redireciona
    if (!$evento) {
        header('Location: index.php');
        exit;
    }

    // Verifica se usuário está logado
    $usuario_logado = isset($_SESSION['usuario_id']);
    $ja_inscrito = false;

    if ($usuario_logado) {
        // Verifica se o usuário já está inscrito
        $ja_inscrito = $modelInscricao->jaInscrito($_SESSION['usuario_id'], $id);
    }

    // Inclui header
    include 'includes/header.php';
    ?>
    
    &lt;main class="container mt-4 mb-4"&gt;
        &lt;div class="row"&gt;
            &lt;div class="col-lg-8"&gt;
                &lt;h1 class="mb-3"&gt;&lt;?= htmlspecialchars($evento['titulo']) ?&gt;&lt;/h1&gt;

                &lt;div class="mb-4"&gt;
                    &lt;span class="badge bg-primary me-2"&gt;&lt;?= htmlspecialchars($evento['categoria_nome'] ?? 'Sem categoria') ?&gt;&lt;/span&gt;
                    &lt;span class="badge bg-info"&gt;&lt;?= $evento['total_inscritos'] ?&gt;/&lt;?= $evento['capacidade_maxima'] ?&gt; inscritos&lt;/span&gt;
                &lt;/div&gt;

                &lt;div class="card mb-4"&gt;
                    &lt;div class="card-header&gt;
                        &lt;h5&gt;📋 Informações do Evento&lt;/h5&gt;
                    &lt;/div&gt;
                    &lt;div class="card-body"&gt;
                        &lt;p&gt;&lt;strong&gt;Data:&lt;/strong&gt; &lt;?= date('d/m/Y', strtotime($evento['data_evento'])) ?&gt;&lt;/p&gt;
                        &lt;p&gt;&lt;strong&gt;Horário:&lt;/strong&gt; &lt;?= substr($evento['hora_inicio'], 0, 5) ?&gt; - &lt;?= substr($evento['hora_fim'], 0, 5) ?&gt;&lt;/p&gt;
                        &lt;p&gt;&lt;strong&gt;Local:&lt;/strong&gt; &lt;?= htmlspecialchars($evento['local']) ?&gt;&lt;/p&gt;
                        &lt;p&gt;&lt;strong&gt;Capacidade:&lt;/strong&gt; &lt;?= $evento['capacidade_maxima'] ?&gt; participantes&lt;/p&gt;
                        &lt;?php if ($evento['preco_ingresso'] > 0): ?&gt;
                            &lt;p&gt;&lt;strong&gt;Preço:&lt;/strong&gt; R$ &lt;?= number_format($evento['preco_ingresso'], 2, ',', '.') ?&gt;&lt;/p&gt;
                        &lt;?php else: ?&gt;
                            &lt;p&gt;&lt;strong&gt;Preço:&lt;/strong&gt; &lt;span class="text-success"&gt;Gratuito&lt;/span&gt;&lt;/p&gt;
                        &lt;?php endif; ?&gt;
                    &lt;/div&gt;
                &lt;/div&gt;

                &lt;div class="card"&gt;
                    &lt;div class="card-header"&gt;
                        &lt;h5&gt;📝 Descrição&lt;/h5&gt;
                    &lt;/div&gt;
                    &lt;div class="card-body"&gt;
                        &lt;p&gt;&lt;?= nl2br(htmlspecialchars($evento['descricao'])) ?&gt;&lt;/p&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;

            &lt;div class="col-lg-4"&gt;
                &lt;div class="card sticky-top shadow"&gt;
                    &lt;div class="card-body"&gt;
                        &lt;h4 class="card-title mb-3"&gt;Vagas Disponíveis&lt;/h4&gt;

                        &lt;!-- Barra de mostrar vagas --&gt;
                        &lt;div class="mb-3"&gt;
                            &lt;div class="progress"&gt;
                                &lt;div class="progress-bar 
                                    &lt;?= $evento['vagas_disponiveis'] > 0 ? 'bg-success' : 'bg-danger' ?&gt;" 
                                    style="width: &lt;?= ($evento['total_inscritos'] / $evento['capacidade_maxima']) * 100 ?&gt;%"&gt;
                                &lt;/div&gt;
                            &lt;/div&gt;
                            &lt;small class="text-muted"&gt;
                                &lt;?= $evento['vagas_disponiveis'] ?&gt; de &lt;?= $evento['capacidade_maxima'] ?&gt; vagas
                            &lt;/small&gt;
                        &lt;/div&gt;

                        &lt;?php if ($evento['vagas_disponiveis'] > 0): ?&gt;
                            &lt;?php if ($usuario_logado && !$ja_inscrito): ?&gt;
                                &lt;!-- Botão de inscrição via AJAX --&gt;
                                &lt;button class="btn btn-success w-100" id="btnInscrever" onclick="inscreverEvento(&lt;?= $evento['id'] ?&gt;)"&gt;
                                    ✅ Inscrever-se
                                &lt;/button&gt;
                            &lt;?php else if ($ja_inscrito): ?&gt;
                                &lt;div class="alert alert-info"&gt;
                                    ✅ Você já está inscrito neste evento!
                                &lt;/div&gt;
                            &lt;?php else: ?&gt;
                                &lt;p class="text-center text-muted"&gt;
                                    &lt;a href="index.php?acao=login"&gt;Faça login&lt;/a&gt; para se inscrever
                                &lt;/p&gt;
                            &lt;?php endif; ?&gt;
                        &lt;?php else: ?&gt;
                            &lt;!-- Evento lotado --&gt;
                            &lt;div class="alert alert-warning"&gt;
                                ❌ Este evento atingiu sua capacidade máxima
                            &lt;/div&gt;
                        &lt;?php endif; ?&gt;

                        &lt;!-- Mensagem de resultado da inscrição --&gt;
                        &lt;div id="mensagemInscricao"&gt;&lt;/div&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/main&gt;

    &lt;script&gt;
    /**
     * Função para inscrever usuário em evento via AJAX
     * @param {number} eventoId ID do evento
     */
    function inscreverEvento(eventoId) {
        const btn = document.getElementById('btnInscrever');
        const msgDiv = document.getElementById('mensagemInscricao');

        // Desabilita o botão enquanto processa
        btn.disabled = true;
        btn.textContent = 'Processando...';

        // Faz requisição AJAX
        fetch('api/register_event.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'evento_id=' + eventoId
        })
        .then(response => response.json())
        .then(data => {
            if (data.sucesso) {
                msgDiv.innerHTML = '&lt;div class="alert alert-success"&gt;✅ ' + data.mensagem + '&lt;/div&gt;';
                btn.style.display = 'none';
                // Recarrega a página após 2 segundos
                setTimeout(() => location.reload(), 2000);
            } else {
                msgDiv.innerHTML = '&lt;div class="alert alert-danger"&gt;❌ ' + data.mensagem + '&lt;/div&gt;';
                btn.disabled = false;
                btn.textContent = '✅ Inscrever-se';
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            msgDiv.innerHTML = '&lt;div class="alert alert-danger"&gt;❌ Erro ao processar inscrição&lt;/div&gt;';
            btn.disabled = false;
            btn.textContent = '✅ Inscrever-se';
        });
    }
    &lt;/script&gt;

    &lt;?php
    include 'includes/footer.php';
}

// ========================================
// ROTA: MEUS EVENTOS (Eventos do usuário logado)
// ========================================
elseif ($acao === 'meus_eventos') {
    // Verifica se usuário está logado
    verificarLogin();

    $usuario_id = $_SESSION['usuario_id'];

    // Obtém as inscrições do usuário
    $inscricoes = $modelInscricao->listarDoUsuario($usuario_id);

    // Inclui header
    include 'includes/header.php';
    ?>
    
    &lt;main class="container mt-4 mb-4"&gt;
        &lt;h1 class="mb-4"&gt;📅 Meus Eventos&lt;/h1&gt;

        &lt;?php if (!empty($inscricoes)): ?&gt;
            &lt;div class="table-responsive"&gt;
                &lt;table class="table table-striped"&gt;
                    &lt;thead class="table-dark"&gt;
                        &lt;tr&gt;
                            &lt;th&gt;Evento&lt;/th&gt;
                            &lt;th&gt;Data&lt;/th&gt;
                            &lt;th&gt;Horário&lt;/th&gt;
                            &lt;th&gt;Local&lt;/th&gt;
                            &lt;th&gt;Categoria&lt;/th&gt;
                            &lt;th&gt;Ações&lt;/th&gt;
                        &lt;/tr&gt;
                    &lt;/thead&gt;
                    &lt;tbody&gt;
                        &lt;?php foreach ($inscricoes as $inscricao): ?&gt;
                            &lt;tr&gt;
                                &lt;td&gt;&lt;?= htmlspecialchars($inscricao['titulo']) ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?= date('d/m/Y', strtotime($inscricao['data_evento'])) ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?= substr($inscricao['hora_inicio'], 0, 5) ?&gt; - &lt;?= substr($inscricao['hora_fim'], 0, 5) ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?= htmlspecialchars($inscricao['local']) ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?= htmlspecialchars($inscricao['categoria_nome'] ?? 'N/A') ?&gt;&lt;/td&gt;
                                &lt;td&gt;
                                    &lt;a href="index.php?acao=evento&id=&lt;?= $inscricao['evento_id'] ?&gt;" class="btn btn-sm btn-info"&gt;
                                        Ver Detalhes
                                    &lt;/a&gt;
                                &lt;/td&gt;
                            &lt;/tr&gt;
                        &lt;?php endforeach; ?&gt;
                    &lt;/tbody&gt;
                &lt;/table&gt;
            &lt;/div&gt;
        &lt;?php else: ?&gt;
            &lt;div class="alert alert-info"&gt;
                Você ainda não está inscrito em nenhum evento. &lt;a href="index.php"&gt;Veja os eventos disponíveis&lt;/a&gt;
            &lt;/div&gt;
        &lt;?php endif; ?&gt;
    &lt;/main&gt;

    &lt;?php
    include 'includes/footer.php';
}

// ========================================
// ROTA: DASHBOARD ADMIN
// ========================================
elseif ($acao === 'dashboard_admin') {
    // Verifica se usuário é administrador
    verificarAdmin();

    $acao_admin = isset($_GET['acao_admin']) ? sanitizar($_GET['acao_admin']) : 'listar_eventos';
    $mensagem = '';
    $tipo_mensagem = 'info';

    // ---- AÇÃO: Listar Eventos ----
    if ($acao_admin === 'listar_eventos') {
        $eventos = $modelEvento->listar(false, 'data_evento DESC');
    }

    // ---- AÇÃO: Criar Evento ----
    elseif ($acao_admin === 'criar_evento') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'titulo' => $_POST['titulo'] ?? '',
                'descricao' => $_POST['descricao'] ?? '',
                'data_evento' => $_POST['data_evento'] ?? '',
                'hora_inicio' => $_POST['hora_inicio'] ?? '',
                'hora_fim' => $_POST['hora_fim'] ?? '',
                'local' => $_POST['local'] ?? '',
                'capacidade_maxima' => $_POST['capacidade_maxima'] ?? 0,
                'preco_ingresso' => $_POST['preco_ingresso'] ?? 0,
                'categoria_id' => $_POST['categoria_id'] ?? 0,
                'criado_por' => $_SESSION['usuario_id']
            ];

            if ($modelEvento->criar($dados)) {
                $mensagem = '✅ Evento criado com sucesso!';
                $tipo_mensagem = 'success';
            } else {
                $mensagem = '❌ Erro ao criar evento. Verifique os dados.';
                $tipo_mensagem = 'danger';
            }
        }
    }

    // ---- AÇÃO: Editar Evento ----
    elseif ($acao_admin === 'editar_evento' && $id !== null) {
        $evento = $modelEvento->obterPorId($id);

        if (!$evento) {
            header('Location: index.php?acao=dashboard_admin&acao_admin=listar_eventos');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'titulo' => $_POST['titulo'] ?? '',
                'descricao' => $_POST['descricao'] ?? '',
                'data_evento' => $_POST['data_evento'] ?? '',
                'hora_inicio' => $_POST['hora_inicio'] ?? '',
                'hora_fim' => $_POST['hora_fim'] ?? '',
                'local' => $_POST['local'] ?? '',
                'capacidade_maxima' => $_POST['capacidade_maxima'] ?? 0,
                'preco_ingresso' => $_POST['preco_ingresso'] ?? 0,
                'categoria_id' => $_POST['categoria_id'] ?? 0,
                'ativo' => isset($_POST['ativo']) ? 1 : 0
            ];

            if ($modelEvento->atualizar($id, $dados)) {
                $mensagem = '✅ Evento atualizado com sucesso!';
                $tipo_mensagem = 'success';
                $evento = $modelEvento->obterPorId($id);
            } else {
                $mensagem = '❌ Erro ao atualizar evento.';
                $tipo_mensagem = 'danger';
            }
        }
    }

    // ---- AÇÃO: Deletar Evento ----
    elseif ($acao_admin === 'deletar_evento' && $id !== null) {
        if ($modelEvento->deletar($id)) {
            $mensagem = '✅ Evento deletado com sucesso!';
            $tipo_mensagem = 'success';
            $acao_admin = 'listar_eventos';
        } else {
            $mensagem = '❌ Erro ao deletar evento.';
            $tipo_mensagem = 'danger';
        }
    }

    // ---- AÇÃO: Ver Inscritos em Evento ----
    elseif ($acao_admin === 'ver_inscritos' && $id !== null) {
        $evento = $modelEvento->obterPorId($id);

        if (!$evento) {
            header('Location: index.php?acao=dashboard_admin&acao_admin=listar_eventos');
            exit;
        }

        $inscritos = $modelInscricao->listarInscritos($id);
    }

    // Inclui header
    include 'includes/header.php';
    ?>
    
    &lt;main class="container-fluid mt-4 mb-4"&gt;
        &lt;div class="row"&gt;
            &lt;div class="col-md-2"&gt;
                &lt;div class="list-group"&gt;
                    &lt;a href="index.php?acao=dashboard_admin&acao_admin=listar_eventos" 
                       class="list-group-item &lt;?= $acao_admin === 'listar_eventos' ? 'active' : '' ?&gt;"&gt;
                        📋 Listar Eventos
                    &lt;/a&gt;
                    &lt;a href="index.php?acao=dashboard_admin&acao_admin=criar_evento" 
                       class="list-group-item &lt;?= $acao_admin === 'criar_evento' ? 'active' : '' ?&gt;"&gt;
                        ➕ Criar Evento
                    &lt;/a&gt;
                &lt;/div&gt;
            &lt;/div&gt;

            &lt;div class="col-md-10"&gt;
                &lt;?php if (!empty($mensagem)): ?&gt;
                    &lt;div class="alert alert-&lt;?= $tipo_mensagem ?&gt;"&gt;&lt;?= htmlspecialchars($mensagem) ?&gt;&lt;/div&gt;
                &lt;?php endif; ?&gt;

                &lt;?php if ($acao_admin === 'listar_eventos'): ?&gt;
                    &lt;h2&gt;📋 Todos os Eventos&lt;/h2&gt;

                    &lt;div class="table-responsive"&gt;
                        &lt;table class="table table-striped table-hover"&gt;
                            &lt;thead class="table-dark"&gt;
                                &lt;tr&gt;
                                    &lt;th&gt;Título&lt;/th&gt;
                                    &lt;th&gt;Data&lt;/th&gt;
                                    &lt;th&gt;Inscritos&lt;/th&gt;
                                    &lt;th&gt;Status&lt;/th&gt;
                                    &lt;th&gt;Ações&lt;/th&gt;
                                &lt;/tr&gt;
                            &lt;/thead&gt;
                            &lt;tbody&gt;
                                &lt;?php foreach ($eventos as $evt): ?&gt;
                                    &lt;tr&gt;
                                        &lt;td&gt;&lt;?= htmlspecialchars($evt['titulo']) ?&gt;&lt;/td&gt;
                                        &lt;td&gt;&lt;?= date('d/m/Y', strtotime($evt['data_evento'])) ?&gt;&lt;/td&gt;
                                        &lt;td&gt;&lt;?= $evt['total_inscritos'] ?&gt;/&lt;?= $evt['capacidade_maxima'] ?&gt;&lt;/td&gt;
                                        &lt;td&gt;
                                            &lt;?= $evt['ativo'] ? '&lt;span class="badge bg-success"&gt;Ativo&lt;/span&gt;' : '&lt;span class="badge bg-danger"&gt;Inativo&lt;/span&gt;' ?&gt;
                                        &lt;/td&gt;
                                        &lt;td&gt;
                                            &lt;a href="index.php?acao=dashboard_admin&acao_admin=ver_inscritos&id=&lt;?= $evt['id'] ?&gt;" class="btn btn-sm btn-info"&gt;
                                                👥 Inscritos
                                            &lt;/a&gt;
                                            &lt;a href="index.php?acao=dashboard_admin&acao_admin=editar_evento&id=&lt;?= $evt['id'] ?&gt;" class="btn btn-sm btn-warning"&gt;
                                                ✏️ Editar
                                            &lt;/a&gt;
                                            &lt;a href="index.php?acao=dashboard_admin&acao_admin=deletar_evento&id=&lt;?= $evt['id'] ?&gt;" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')"&gt;
                                                🗑️ Deletar
                                            &lt;/a&gt;
                                        &lt;/td&gt;
                                    &lt;/tr&gt;
                                &lt;?php endforeach; ?&gt;
                            &lt;/tbody&gt;
                        &lt;/table&gt;
                    &lt;/div&gt;

                &lt;?php elseif ($acao_admin === 'criar_evento'): ?&gt;
                    &lt;h2&gt;➕ Criar Novo Evento&lt;/h2&gt;

                    &lt;form method="POST" class="mt-4"&gt;
                        &lt;div class="row"&gt;
                            &lt;div class="col-md-6 mb-3"&gt;
                                &lt;label for="titulo" class="form-label"&gt;Título do Evento *&lt;/label&gt;
                                &lt;input type="text" class="form-control" id="titulo" name="titulo" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-6 mb-3"&gt;
                                &lt;label for="categoria_id" class="form-label"&gt;Categoria *&lt;/label&gt;
                                &lt;select class="form-control" id="categoria_id" name="categoria_id" required&gt;
                                    &lt;option value=""&gt;--- Selecione uma categoria ---&lt;/option&gt;
                                    &lt;?php 
                                    $conexao = Database::getInstance();
                                    $resultado = $conexao->query("SELECT id, nome FROM categorias ORDER BY nome");
                                    while ($cat = $resultado->fetch_assoc()):
                                    ?&gt;
                                        &lt;option value="&lt;?= $cat['id'] ?&gt;"&gt;&lt;?= htmlspecialchars($cat['nome']) ?&gt;&lt;/option&gt;
                                    &lt;?php endwhile; ?&gt;
                                &lt;/select&gt;
                            &lt;/div&gt;
                        &lt;/div&gt;

                        &lt;div class="mb-3"&gt;
                            &lt;label for="descricao" class="form-label"&gt;Descrição *&lt;/label&gt;
                            &lt;textarea class="form-control" id="descricao" name="descricao" rows="4" required&gt;&lt;/textarea&gt;
                        &lt;/div&gt;

                        &lt;div class="row"&gt;
                            &lt;div class="col-md-4 mb-3"&gt;
                                &lt;label for="data_evento" class="form-label"&gt;Data *&lt;/label&gt;
                                &lt;input type="date" class="form-control" id="data_evento" name="data_evento" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-4 mb-3"&gt;
                                &lt;label for="hora_inicio" class="form-label"&gt;Hora de Início *&lt;/label&gt;
                                &lt;input type="time" class="form-control" id="hora_inicio" name="hora_inicio" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-4 mb-3"&gt;
                                &lt;label for="hora_fim" class="form-label"&gt;Hora de Término *&lt;/label&gt;
                                &lt;input type="time" class="form-control" id="hora_fim" name="hora_fim" required&gt;
                            &lt;/div&gt;
                        &lt;/div&gt;

                        &lt;div class="row"&gt;
                            &lt;div class="col-md-6 mb-3"&gt;
                                &lt;label for="local" class="form-label"&gt;Local *&lt;/label&gt;
                                &lt;input type="text" class="form-control" id="local" name="local" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-3 mb-3"&gt;
                                &lt;label for="capacidade_maxima" class="form-label"&gt;Capacidade Máxima *&lt;/label&gt;
                                &lt;input type="number" class="form-control" id="capacidade_maxima" name="capacidade_maxima" min="1" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-3 mb-3"&gt;
                                &lt;label for="preco_ingresso" class="form-label"&gt;Preço (R$)&lt;/label&gt;
                                &lt;input type="number" class="form-control" id="preco_ingresso" name="preco_ingresso" step="0.01" min="0"&gt;
                            &lt;/div&gt;
                        &lt;/div&gt;

                        &lt;div class="d-grid gap-2 d-md-flex justify-content-md-end"&gt;
                            &lt;a href="index.php?acao=dashboard_admin&acao_admin=listar_eventos" class="btn btn-secondary"&gt;Cancelar&lt;/a&gt;
                            &lt;button type="submit" class="btn btn-success"&gt;✅ Criar Evento&lt;/button&gt;
                        &lt;/div&gt;
                    &lt;/form&gt;

                &lt;?php elseif ($acao_admin === 'editar_evento'): ?&gt;
                    &lt;h2&gt;✏️ Editar Evento&lt;/h2&gt;

                    &lt;form method="POST" class="mt-4"&gt;
                        &lt;div class="row"&gt;
                            &lt;div class="col-md-6 mb-3"&gt;
                                &lt;label for="titulo" class="form-label"&gt;Título do Evento *&lt;/label&gt;
                                &lt;input type="text" class="form-control" id="titulo" name="titulo" value="&lt;?= htmlspecialchars($evento['titulo']) ?&gt;" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-6 mb-3"&gt;
                                &lt;label for="categoria_id" class="form-label"&gt;Categoria *&lt;/label&gt;
                                &lt;select class="form-control" id="categoria_id" name="categoria_id" required&gt;
                                    &lt;?php 
                                    $conexao = Database::getInstance();
                                    $resultado = $conexao->query("SELECT id, nome FROM categorias ORDER BY nome");
                                    while ($cat = $resultado->fetch_assoc()):
                                    ?&gt;
                                        &lt;option value="&lt;?= $cat['id'] ?&gt;" &lt;?= $cat['id'] == $evento['categoria_id'] ? 'selected' : '' ?&gt;&gt;&lt;?= htmlspecialchars($cat['nome']) ?&gt;&lt;/option&gt;
                                    &lt;?php endwhile; ?&gt;
                                &lt;/select&gt;
                            &lt;/div&gt;
                        &lt;/div&gt;

                        &lt;div class="mb-3"&gt;
                            &lt;label for="descricao" class="form-label"&gt;Descrição *&lt;/label&gt;
                            &lt;textarea class="form-control" id="descricao" name="descricao" rows="4" required&gt;&lt;?= htmlspecialchars($evento['descricao']) ?&gt;&lt;/textarea&gt;
                        &lt;/div&gt;

                        &lt;div class="row"&gt;
                            &lt;div class="col-md-4 mb-3"&gt;
                                &lt;label for="data_evento" class="form-label"&gt;Data *&lt;/label&gt;
                                &lt;input type="date" class="form-control" id="data_evento" name="data_evento" value="&lt;?= $evento['data_evento'] ?&gt;" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-4 mb-3"&gt;
                                &lt;label for="hora_inicio" class="form-label"&gt;Hora de Início *&lt;/label&gt;
                                &lt;input type="time" class="form-control" id="hora_inicio" name="hora_inicio" value="&lt;?= substr($evento['hora_inicio'], 0, 5) ?&gt;" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-4 mb-3"&gt;
                                &lt;label for="hora_fim" class="form-label"&gt;Hora de Término *&lt;/label&gt;
                                &lt;input type="time" class="form-control" id="hora_fim" name="hora_fim" value="&lt;?= substr($evento['hora_fim'], 0, 5) ?&gt;" required&gt;
                            &lt;/div&gt;
                        &lt;/div&gt;

                        &lt;div class="row"&gt;
                            &lt;div class="col-md-6 mb-3"&gt;
                                &lt;label for="local" class="form-label"&gt;Local *&lt;/label&gt;
                                &lt;input type="text" class="form-control" id="local" name="local" value="&lt;?= htmlspecialchars($evento['local']) ?&gt;" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-3 mb-3"&gt;
                                &lt;label for="capacidade_maxima" class="form-label"&gt;Capacidade Máxima *&lt;/label&gt;
                                &lt;input type="number" class="form-control" id="capacidade_maxima" name="capacidade_maxima" value="&lt;?= $evento['capacidade_maxima'] ?&gt;" min="1" required&gt;
                            &lt;/div&gt;

                            &lt;div class="col-md-3 mb-3"&gt;
                                &lt;label for="preco_ingresso" class="form-label"&gt;Preço (R$)&lt;/label&gt;
                                &lt;input type="number" class="form-control" id="preco_ingresso" name="preco_ingresso" value="&lt;?= $evento['preco_ingresso'] ?&gt;" step="0.01" min="0"&gt;
                            &lt;/div&gt;
                        &lt;/div&gt;

                        &lt;div class="mb-3"&gt;
                            &lt;label for="ativo" class="form-check-label"&gt;
                                &lt;input type="checkbox" class="form-check-input" id="ativo" name="ativo" &lt;?= $evento['ativo'] ? 'checked' : '' ?&gt;&gt;
                                Evento Ativo
                            &lt;/label&gt;
                        &lt;/div&gt;

                        &lt;div class="d-grid gap-2 d-md-flex justify-content-md-end"&gt;
                            &lt;a href="index.php?acao=dashboard_admin&acao_admin=listar_eventos" class="btn btn-secondary"&gt;Cancelar&lt;/a&gt;
                            &lt;button type="submit" class="btn btn-primary"&gt;💾 Salvar Alterações&lt;/button&gt;
                        &lt;/div&gt;
                    &lt;/form&gt;

                &lt;?php elseif ($acao_admin === 'ver_inscritos'): ?&gt;
                    &lt;h2&gt;👥 Inscritos em: &lt;?= htmlspecialchars($evento['titulo']) ?&gt;&lt;/h2&gt;

                    &lt;p class="text-muted"&gt;Total de inscritos: &lt;strong&gt;&lt;?= count($inscritos) ?&gt;&lt;/strong&gt;&lt;/p&gt;

                    &lt;?php if (!empty($inscritos)): ?&gt;
                        &lt;div class="table-responsive"&gt;
                            &lt;table class="table table-striped"&gt;
                                &lt;thead class="table-dark"&gt;
                                    &lt;tr&gt;
                                        &lt;th&gt;Nome&lt;/th&gt;
                                        &lt;th&gt;Email&lt;/th&gt;
                                        &lt;th&gt;Data de Inscrição&lt;/th&gt;
                                        &lt;th&gt;Presente&lt;/th&gt;
                                    &lt;/tr&gt;
                                &lt;/thead&gt;
                                &lt;tbody&gt;
                                    &lt;?php foreach ($inscritos as $inscrito): ?&gt;
                                        &lt;tr&gt;
                                            &lt;td&gt;&lt;?= htmlspecialchars($inscrito['nome']) ?&gt;&lt;/td&gt;
                                            &lt;td&gt;&lt;?= htmlspecialchars($inscrito['email']) ?&gt;&lt;/td&gt;
                                            &lt;td&gt;&lt;?= date('d/m/Y H:i', strtotime($inscrito['data_inscricao'])) ?&gt;&lt;/td&gt;
                                            &lt;td&gt;
                                                &lt;?= $inscrito['presente'] ? '✅ Presente' : '❌ Ausente' ?&gt;
                                            &lt;/td&gt;
                                        &lt;/tr&gt;
                                    &lt;?php endforeach; ?&gt;
                                &lt;/tbody&gt;
                            &lt;/table&gt;
                        &lt;/div&gt;
                    &lt;?php else: ?&gt;
                        &lt;div class="alert alert-info"&gt;
                            Nenhuma inscrição para este evento ainda.
                        &lt;/div&gt;
                    &lt;?php endif; ?&gt;

                    &lt;a href="index.php?acao=dashboard_admin&acao_admin=listar_eventos" class="btn btn-secondary"&gt;Voltar&lt;/a&gt;

                &lt;?php endif; ?&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/main&gt;

    &lt;?php
    include 'includes/footer.php';
}

// ========================================
// ROTA: LOGOUT
// ========================================
elseif ($acao === 'logout') {
    fazerLogout();
}

// ========================================
// ROTA NÃO ENCONTRADA: Redireciona para home
// ========================================
else {
    header('Location: index.php');
    exit;
}

?&gt;
