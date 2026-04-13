&lt;?php
/**
 * includes/header.php
 * Header comum de todas as páginas
 * Contém a navegação e início do HTML
 */
?&gt;
&lt;!DOCTYPE html&gt;
&lt;html lang="pt-BR"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;
    &lt;title&gt;Rede Conectada - Gestão de Eventos&lt;/title&gt;
    
    &lt;!-- Bootstrap CSS para layout responsivo --&gt;
    &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"&gt;
    
    &lt;!-- Bootstrap Icons para ícones --&gt;
    &lt;link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css"&gt;
    
    &lt;!-- CSS customizado da aplicação --&gt;
    &lt;link rel="stylesheet" href="&lt;?= BASE_URL ?&gt;assets/css/style.css"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;!-- NAVEGAÇÃO PRINCIPAL --&gt;
    &lt;nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow"&gt;
        &lt;div class="container-fluid"&gt;
            &lt;!-- Logo da aplicação --&gt;
            &lt;a class="navbar-brand" href="&lt;?= BASE_URL ?&gt;"&gt;
                &lt;strong&gt;🌐 Rede Conectada&lt;/strong&gt;
            &lt;/a&gt;

            &lt;!-- Botão do menu mobile --&gt;
            &lt;button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"&gt;
                &lt;span class="navbar-toggler-icon"&gt;&lt;/span&gt;
            &lt;/button&gt;

            &lt;div class="collapse navbar-collapse" id="navbarNav"&gt;
                &lt;ul class="navbar-nav ms-auto"&gt;
                    &lt;?php if (isset($_SESSION['usuario_id'])): ?&gt;
                        &lt;!-- Menu para usuário logado --&gt;
                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link" href="&lt;?= BASE_URL ?&gt;"&gt;
                                🏠 Home
                            &lt;/a&gt;
                        &lt;/li&gt;

                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link" href="&lt;?= BASE_URL ?&gt;?acao=meus_eventos"&gt;
                                📅 Meus Eventos
                            &lt;/a&gt;
                        &lt;/li&gt;

                        &lt;?php if ($_SESSION['tipo_usuario'] === 'admin'): ?&gt;
                            &lt;!-- Menu adicional para administrador --&gt;
                            &lt;li class="nav-item"&gt;
                                &lt;a class="nav-link" href="&lt;?= BASE_URL ?&gt;?acao=dashboard_admin"&gt;
                                    👨‍💼 Dashboard Admin
                                &lt;/a&gt;
                            &lt;/li&gt;
                        &lt;?php endif; ?&gt;

                        &lt;!-- Menu do usuário (dropdown) --&gt;
                        &lt;li class="nav-item dropdown"&gt;
                            &lt;a class="nav-link dropdown-toggle" href="#" id="navbarUserDropdown" role="button" data-bs-toggle="dropdown"&gt;
                                👤 &lt;?= htmlspecialchars($_SESSION['usuario_nome']) ?&gt;
                            &lt;/a&gt;
                            &lt;ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarUserDropdown"&gt;
                                &lt;li&gt;
                                    &lt;a class="dropdown-item" href="&lt;?= BASE_URL ?&gt;?acao=logout"&gt;
                                        🚪 Sair
                                    &lt;/a&gt;
                                &lt;/li&gt;
                            &lt;/ul&gt;
                        &lt;/li&gt;
                    &lt;?php else: ?&gt;
                        &lt;!-- Menu para usuário não logado --&gt;
                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link" href="&lt;?= BASE_URL ?&gt;"&gt;
                                🏠 Home
                            &lt;/a&gt;
                        &lt;/li&gt;

                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link" href="&lt;?= BASE_URL ?&gt;?acao=login"&gt;
                                🔐 Login
                            &lt;/a&gt;
                        &lt;/li&gt;

                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link" href="&lt;?= BASE_URL ?&gt;?acao=registro"&gt;
                                📝 Cadastro
                            &lt;/a&gt;
                        &lt;/li&gt;
                    &lt;?php endif; ?&gt;
                &lt;/ul&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/nav&gt;
