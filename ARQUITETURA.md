# 🏗️ ARQUITETURA DO SISTEMA - REDE CONECTADA

## Visão Geral da Arquitetura

```
┌─────────────────────────────────────────────────────────────────┐
│                     NAVEGADOR DO USUÁRIO                         │
│                     (Cliente - Frontend)                          │
└───────────────────────┬─────────────────────────────────────────┘
                        │
                        │ HTTP Requests / Responses
                        │
┌───────────────────────┴─────────────────────────────────────────┐
│                    SERVIDOR WEB (Apache/nginx)                   │
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │                    PHP Application                         │ │
│  │                                                            │ │
│  │  ┌─────────────────────────────────────────────────────┐ │ │
│  │  │  index.php (Router Principal)                       │ │ │
│  │  │  - Roteamento de URLs                               │ │ │
│  │  │  - Controle de fluxo                                │ │ │
│  │  │  - Autenticação                                      │ │ │
│  │  └─────────────────────────────────────────────────────┘ │ │
│  │                         ▲                                 │ │
│  │            ┌────────────┴────────────┐                   │ │
│  │            │                         │                   │ │
│  │  ┌─────────┴──────────┐  ┌──────────┴──────────┐        │ │
│  │  │  MODELS (MVC)      │  │  API ENDPOINTS      │        │ │
│  │  │                    │  │                     │        │ │
│  │  │ ├─ Usuario.php     │  │ ├─ check_email.php  │        │ │
│  │  │ ├─ Evento.php      │  │ ├─ check_seats.php  │        │ │
│  │  │ └─ Inscricao.php   │  │ ├─ register_event   │        │ │
│  │  │                    │  │ └─ get_events.php   │        │ │
│  │  └────────┬───────────┘  └──────────┬──────────┘        │ │
│  │           │                         │                   │ │
│  └───────────┼─────────────────────────┼───────────────────┘ │
│              │                         │                     │
│              └────────────┬────────────┘                     │
│                           │                                 │
│                   ┌───────┴────────┐                        │
│                   │ config.php     │                        │
│                   │ - Credenciais  │                        │
│                   │ - Funciones    │                        │
│                   │ - Validators   │                        │
│                   └───────┬────────┘                        │
│                           │                                 │
└───────────────────────────┼─────────────────────────────────┘
                            │
                            │ PDO/MySQLi
                            │
┌───────────────────────────┴─────────────────────────────────────┐
│                        MySQL Database                            │
│                    (rede_conectada)                              │
│                                                                   │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐           │
│  │  categorias  │  │   usuarios   │  │   eventos    │           │
│  ├──────────────┤  ├──────────────┤  ├──────────────┤           │
│  │ id (PK)      │  │ id (PK)      │  │ id (PK)      │           │
│  │ nome         │  │ nome         │  │ titulo       │           │
│  │ descricao    │  │ email        │  │ descricao    │           │
│  │ criado_em    │  │ senha (hash) │  │ data_evento  │           │
│  └──────────────┘  │ tipo_usuario │  │ hora_inicio  │           │
│                    │ ativo        │  │ hora_fim     │           │
│                    │ criado_em    │  │ local        │           │
│                    │ atualizado   │  │ capacidade   │           │
│                    └──────────────┘  │ preco        │           │
│                                       │ categoria_id │──┐        │
│                                       │ criado_por   │◄─┤ FK     │
│                                       │ ativo        │  │        │
│                                       │ criado_em    │  │        │
│                                       └──────────────┘  │        │
│                                                         │        │
│                    ┌──────────────────────────────────┐ │        │
│                    │     inscricoes                   │ │        │
│                    ├──────────────────────────────────┤ │        │
│                    │ id (PK)                          │ │        │
│                    │ usuario_id (FK) ────────────┐   │ │        │
│                    │ evento_id  (FK) ───────┐    │   │ │        │
│                    │ data_inscricao         │    │   │ │        │
│                    │ status                 │    │   │ │        │
│                    │ presente               │    │   │ │        │
│                    │ Constraint: UNIQUE      │    │   │ │        │
│                    │   (usuario_id,evento_id)    │   │ │        │
│                    └──────────────┬─────────────┤   │ └────────┘
│                                   │             └─────────────┐
│                                   │                  (FK)
│                                   │ (FK)
│  ┌────────────────────────────────┴────────────────────────┐
│  │ VIEWS (Relatórios)                                      │
│  │                                                         │
│  │ vw_inscricoes_por_evento                               │
│  │ vw_relatorio_participantes                             │
│  └─────────────────────────────────────────────────────────┘
│                                                                   │
└───────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Fluxo de Requisição (Request/Response)

### 1. Requisição HTTP (GET/POST)
```
┌─────────────────────────────────────────┐
│  Navegador envia requisição HTTP        │
│  GET /Atividade/?acao=login             │
│  POST /Atividade/api/check_email.php    │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│  Servidor PHP (index.php)               │
│  1. Carrega config.php                  │
│  2. Inicia sessão                       │
│  3. Valida rota                         │
│  4. Executa lógica apropriada           │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│  Se necessário, acessa Banco de Dados   │
│  1. Prepara statements                  │
│  2. Valida/sanitiza dados               │
│  3. Executa query                       │
│  4. Retorna resultados                  │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│  Renderiza View (HTML/JSON)             │
│  1. Carrega includes/header.php         │
│  2. Renderiza conteúdo                  │
│  3. Carrega includes/footer.php         │
│  4. Envia HTML/JSON pro navegador       │
└────────────┬────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────┐
│  Navegador recebe resposta              │
│  1. Renderiza HTML                      │
│  2. Carrega CSS                         │
│  3. Executa JavaScript                  │
│  4. Mostra página ao usuário            │
└─────────────────────────────────────────┘
```

---

## 📱 Componentes Frontend

```
┌──────────────────────────────────────────────────────┐
│            INTERFACE DO USUÁRIO                      │
├──────────────────────────────────────────────────────┤
│                                                      │
│  HEADER (include/header.php)                         │
│  ├─ Navbar Bootstrap                                │
│  ├─ Links de navegação                              │
│  └─ Menu do usuário (dropdown)                       │
│                                                      │
│  ────────────────────────────────────────────────    │
│                                                      │
│  MAIN CONTENT (Dinâmico conforme rota)              │
│  ├─ Home: Cards de eventos                          │
│  ├─ Login: Formulário                               │
│  ├─ Registro: Formulário com AJAX                   │
│  ├─ Evento: Detalhes + Inscrição AJAX               │
│  ├─ Meus Eventos: Tabela                            │
│  └─ Dashboard: Menu + CRUD                          │
│                                                      │
│  ────────────────────────────────────────────────    │
│                                                      │
│  FOOTER (includes/footer.php)                        │
│  ├─ Copyright                                        │
│  ├─ Links úteis                                      │
│  └─ Scripts (Bootstrap JS, main.js)                 │
│                                                      │
└──────────────────────────────────────────────────────┘
```

---

## 🔐 Fluxo de Autenticação

```
Usuário não autenticado
        │
        ▼
    index.php
        │ acao = login/registro
        ├──────────────────────────────┐
        │                              │
        ▼                              ▼
    LOGIN                          REGISTRO
        │                              │
        │ POST                         │ POST
        ├─►config.php                  ├─►config.php
        │  Usuario::autenticar()       │  Usuario::criar()
        │                              │
        │ Valida password              │ Valida campos
        │ com password_verify()        │ Criptografa senha
        │                              │
        ├─ Sucesso                     ├─ Sucesso
        │   $_SESSION['usuario_id']    │   $_SESSION['usuario_id']
        │   $_SESSION['tipo_usuario']  │   $_SESSION['tipo_usuario']
        │                              │
        ▼                              ▼
    Usuário Logado
        │
        ├─ tipo_usuario = 'admin'
        │   └─► index.php?acao=dashboard_admin
        │
        ├─ tipo_usuario = 'participante'
        │   └─► index.php (Home)
        │
        └─ logout
            └─► session_destroy()
```

---

## 📊 Fluxo de Inscrição em Evento

```
Usuário vê evento
        │
        ▼
Clica "Ver Detalhes"
        │
        ├─ Se não logado
        │   └─► "Faça login para se inscrever"
        │
        ├─ Se logado
        │   └─► Clica "✅ Inscrever-se"
        │       │
        │       ▼
        │   AJAX (Fetch API)
        │   POST /api/register_event.php
        │       │
        │       ▼
        │   Inscricao::inscrever()
        │       │
        │       ├─ Verifica: usuário existe? ✓
        │       ├─ Verifica: evento existe? ✓
        │       ├─ Verifica: já inscrito? ✗
        │       ├─ Verifica: vagas? ✓
        │       │
        │       ├─ SIM para todas
        │       │ └─► INSERT inscricoes
        │       │     │
        │       │     ▼
        │       │   JSON Response
        │       │   { sucesso: true, mensagem: "..." }
        │       │     │
        │       │     ▼
        │       │   JavaScript recebe
        │       │   - Oculta botão
        │       │   - Exibe mensagem
        │       │   - Atualiza contador
        │       │
        │       └─ NÃO para alguma
        │         └─► JSON Response
        │             { sucesso: false, mensagem: "..." }
        │               │
        │               ▼
        │             JavaScript recebe
        │             - Exibe erro
        │             - Mantém botão
        │
        └─ Inscrição confirmada
```

---

## 🛡️ Fluxo de Segurança

```
┌─────────────────────────────────────────────┐
│     Validação em Múltiplas Camadas          │
└─────────────────────────────────────────────┘

CLIENTE (JavaScript)
├─ Validação de email (regex)
├─ Validação de campos obrigatórios
└─ Feedback visual em tempo real

                    ▼

SERVIDOR (PHP - Camadas)
│
├─ Camada 1: Verifica Session
│  └─ Usuario logado?
│
├─ Camada 2: Sanitização
│  ├─ sanitizar() - remove tags, trim
│  └─ htmlspecialchars() - escapa HTML
│
├─ Camada 3: Validação
│  ├─ validarEmail() - filter_var()
│  ├─ Campos obrigatórios
│  └─ Ranges (ex: capacidade > 0)
│
├─ Camada 4: Prepared Statements
│  ├─ Bind parameters
│  └─ Previne SQL injection
│
├─ Camada 5: Hash de Senha
│  ├─ password_hash() - Armazenar
│  └─ password_verify() - Verificar
│
└─ Camada 6: Constraints do Banco
   ├─ Unique keys (ex: email, usuario+evento)
   ├─ Foreign keys (integridade referencial)
   └─ Check constraints
```

---

## 🎯 Pontos de Decisão (Controle de Fluxo)

```
       ┌──────────────────────────────────┐
       │  Usuario acessa URL              │
       └────────────┬─────────────────────┘
                    │
        ┌───────────┴───────────┐
        │   Verificar $_GET['acao']
        │
    ┌───┴────┬──────┬──────┬──────┬──────┐
    │         │      │      │      │      │
    ▼         ▼      ▼      ▼      ▼      ▼
  home    login registro evento meus_event dashboard_admin
    │         │      │      │      │      │
    │         └─►verificar sessão
    │            se não: redirect login
    │
    ├─►Evento específico?
    │  ├─ SIM: obter ID, buscar no BD
    │  └─ NÃO: redirect home
    │
    ├─►Usuario logado?
    │  ├─ SIM: mostrar botão inscrever
    │  └─ NÃO: mostrar "faça login"
    │
    └─►Tipo de usuario?
       ├─ admin: dashboard com CRUD
       └─ participante: home basicamente
```

---

## 📂 Separação de Responsabilidades (MVC)

```
┌─────────────────────────────────────────────┐
│              ROUTER (index.php)              │
│  - Recebe requisição                        │
│  - Roteia para ação apropriada              │
│  - Coordena chamadas                        │
└─────────────┬───────────────────────────────┘
              │
    ┌─────────┼─────────┐
    │         │         │
    ▼         ▼         ▼
┌────────┐ ┌──────┐ ┌──────────┐
│ MODEL  │ │ VIEW │ │ API      │
│        │ │      │ │          │
│Usuario │ │HTML/ │ │JSON API  │
│Evento  │ │CSS/  │ │Endpoints │
│Inscr.  │ │JS    │ │AJAX      │
└────────┘ └──────┘ └──────────┘
```

**MODEL** (Lógica de Negócio)
- Usuario.php: CRUD de usuários
- Evento.php: CRUD de eventos
- Inscricao.php: Lógica de inscrições
- Validação de regras de negócio
- Acesso ao banco de dados

**VIEW** (Apresentação)
- includes/header.php: HTML comum
- Conteúdo específico de cada página
- includes/footer.php: HTML comum
- assets/css/: Estilos
- assets/js/: Scripts do lado cliente

**CONTROLLER** (Fluxo)
- index.php: Router principal
- api/*.php: Endpoints para AJAX
- config.php: Configurações globais

---

## 🔌 Padrões de Integração

### POST Form → PHP
```
┌─────────────────┐
│   HTML Form     │
│   method=POST   │
└────────┬────────┘
         │
         ▼
    index.php
    $_POST['campo']
    ├─► Sanitizar
    ├─► Validar
    └─► Processar
```

### AJAX (Fetch API)
```
┌──────────────────┐
│  JavaScript      │
│  fetch()         │
└────────┬─────────┘
         │ HTTP POST
         ▼
    api/endpoint.php
    ├─ Sanitizar
    ├─ Validar
    └─ Responder JSON
         │
         ▼
    JavaScript recebe
    response.json()
    └─ Atualizar DOM
```

---

## 📈 Escalabilidade Future

```
Rede Conectada (Atual)
├─ Aplicação única
├─ Todas as features em PHP
├─ MySQL local
└─ Sem caching

                    ↓ (Possíveis melhorias)

Rede Conectada (Versão 2)
├─ API REST separada
├─ Frontend SPA (React/Vue)
├─ Redis para cache
├─ SMTP para emails
├─ Cloud storage (imagens)
└─ Autenticação OAuth
```

---

Fim da documentação da arquitetura!
