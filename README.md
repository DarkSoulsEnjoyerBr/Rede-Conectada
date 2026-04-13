# 🌐 Rede Conectada - Sistema de Gestão de Eventos e Inscrições

## 📋 Visão Geral

**Rede Conectada** é uma aplicação web completa para gerenciamento de eventos institucionais. Permite que administradores criem e gerenciem eventos, enquanto usuários comuns podem visualizar eventos disponíveis e se inscrever neles.

### ✨ Principais Características

- ✅ **Autenticação Segura**: Sistema de login com hash de senhas (bcrypt)
- ✅ **Dois Níveis de Acesso**: Administrador e Participante
- ✅ **CRUD Completo de Eventos**: Criar, ler, atualizar e deletar eventos
- ✅ **Gestão de Inscrições**: Participantes se inscrevem em eventos
- ✅ **Validação em Tempo Real**: Verificação de email e vagas via AJAX
- ✅ **Interface Responsiva**: Layout adaptável para celular, tablet e desktop
- ✅ **Relatórios**: Dashboard para administradores visualizarem inscritos
- ✅ **Banco de Dados Relacional**: MySQL com Foreign Keys e integridade referencial

---

## 🗂️ Estrutura de Pastas

```
Atividade/
├── index.php                 # Router principal da aplicação
├── config.php               # Configurações e conexão com BD
├── database.sql             # Script SQL para criar banco e tabelas
├── 
├── models/                  # Camada de Modelos (MVC)
│   ├── Usuario.php          # Modelo de usuários
│   ├── Evento.php           # Modelo de eventos
│   └── Inscricao.php        # Modelo de inscrições
│
├── api/                     # API para requisições AJAX
│   ├── check_email.php      # Verifica disponibilidade de email
│   ├── check_seats.php      # Verifica vagas de evento
│   ├── register_event.php   # Registra inscrição em evento
│   └── get_events.php       # Obtém lista de eventos em JSON
│
├── includes/                # Includes comuns (header e footer)
│   ├── header.php           # Navegação e início HTML
│   └── footer.php           # Rodapé e encerramento HTML
│
├── assets/                  # Recursos estáticos
│   ├── css/
│   │   └── style.css        # Estilos customizados
│   └── js/
│       └── main.js          # Scripts de funcionalidades
│
└── README.md               # Este arquivo
```

---

## 🚀 Instalação e Configuração

### ✋ Pré-requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Um servidor web (Apache, nginx, etc.)
- Acesso a hospedagem local ou remota

### 📝 Passo 1: Preparar o Banco de Dados

1. **Abra seu cliente MySQL** (phpMyAdmin, MySQL Workbench, ou terminal)

2. **Copie o conteúdo do arquivo `database.sql`** que está na pasta raiz do projeto

3. **Cole e execute** o script SQL completo:
   - Este script criará o banco `rede_conectada`
   - Criará todas as 4 tabelas (usuarios, eventos, inscricoes, categorias)
   - Inserirá dados de teste

```sql
-- Copiar todo o conteúdo de database.sql e executar aqui
```

### 📝 Passo 2: Configurar as Credenciais do Banco

1. **Abra o arquivo `config.php`** na raiz do projeto

2. **Ajuste as constantes de conexão** conforme seu ambiente:

```php
define('DB_HOST', 'localhost');     // Host do MySQL
define('DB_USER', 'root');          // Usuário MySQL
define('DB_PASS', '');              // Senha MySQL
define('DB_NAME', 'rede_conectada'); // Nome do banco
define('DB_PORT', 3306);            // Porta MySQL
```

### 📝 Passo 3: Fazer Upload dos Arquivos

1. **Upload via FTP ou painel de controle** da hospedagem:
   - Faça upload de todos os arquivos para a pasta do projeto
   - Mantenha a estrutura de pastas (models/, api/, assets/, etc.)

2. **Ou use em um servidor local** (XAMPP, WAMP, MAMP):
   - Copie toda a pasta `Atividade` para:
     - XAMPP: `C:\xampp\htdocs\Atividade`
     - WAMP: `C:\wamp64\www\Atividade`
     - MAMP: `/Applications/MAMP/htdocs/Atividade`

### 📝 Passo 4: Acessar a Aplicação

- **Acesse via navegador**: `http://localhost/Atividade/`
- Ou ajuste a URL conforme sua configuração

---

## 🔐 Credenciais de Teste

Após rodar o `database.sql`, você terá acesso com estas credenciais:

### 👨‍💼 Administrador
- **Email**: `admin@rede.com`
- **Senha**: `12345`

### 👤 Usuários Participantes
- **Email**: `joao@rede.com` / **Senha**: `12345`
- **Email**: `maria@rede.com` / **Senha**: `12345`
- **Email**: `pedro@rede.com` / **Senha**: `12345`
- **Email**: `ana@rede.com` / **Senha**: `12345`

> ⚠️ **IMPORTANTE**: Mude as senhas após o primeiro acesso em ambiente de produção!

---

## 📚 Descrição das Funcionalidades

### 🏠 Página Inicial (Home)
- Lista todos os eventos ativos
- Cards informativos com data, horário, local e vagas
- Clique para ver detalhes completos
- Sem necessidade de login para visualizar

### 📝 Registro (Cadastro)
- Formulário de cadastro de novo usuário
- **Validação via AJAX**: Verifica disponibilidade de email em tempo real
- Confirmação de senha
- Mínimo 6 caracteres na senha
- Criptografia bcrypt das senhas

### 🔐 Login
- Login com email e senha
- Autenticação segura via hash
- Redirecionamento automático baseado no tipo de usuário

### 📅 Detalhes do Evento
- Informações completas (data, hora, local, descrição)
- Barra de progresso mostrando vagas ocupadas
- Botão de inscrição (com AJAX para resposta rápida)
- Avisos de evento lotado
- Mostra se já está inscrito

### 👤 Meus Eventos
- Lista de eventos que o usuário está inscrito
- Tabela com data, horário, local
- Link para ver detalhes novamente
- Apenas participantes

### 👨‍💼 Dashboard do Administrador

#### 📋 Listar Eventos
- Tabela com todos os eventos
- Mostra inscritos/capacidade
- Status ativo/inativo
- Links para editar, deletar, ou ver inscritos

#### ➕ Criar Evento
- Formulário completo para criar novo evento
- Campos: Título, descrição, data, horário, local, categoria, capacidade, preço
- Validação de campos obrigatórios no servidor
- Validação de data (não pode ser no passado)

#### ✏️ Editar Evento
- Edita dados do evento existente
- Pode ativar/desativar eventos
- Não afeta inscrições existentes

#### 👥 Ver Inscritos
- Lista completa de inscritos em um evento
- Mostra: Nome, Email, Data de Inscrição, Presença
- Tabela formatada para fácil leitura
- Pode ser usada como base para relatório

---

## 🗄️ Estrutura do Banco de Dados

### 📊 Tabela: `categorias`
- `id`: Identificador único
- `nome`: Nome da categoria (ex: Tecnologia, Educação)
- `descricao`: Descrição da categoria
- `criado_em`: Data de criação

### 📊 Tabela: `usuarios`
- `id`: Identificador único
- `nome`: Nome completo
- `email`: Email único
- `senha`: Hash da senha (bcrypt)
- `tipo_usuario`: 'admin' ou 'participante'
- `ativo`: Ativo/inativo
- `criado_em`, `atualizado_em`: Timestamps
- **Índices**: Email, tipo_usuario

### 📊 Tabela: `eventos`
- `id`: Identificador único
- `titulo`: Título do evento
- `descricao`: Descrição completa
- `data_evento`: Data (YYYY-MM-DD)
- `hora_inicio`: Hora inicial (HH:MM:SS)
- `hora_fim`: Hora final (HH:MM:SS)
- `local`: Local do evento
- `capacidade_maxima`: Máximo de participantes
- `preco_ingresso`: Valor do ingresso (R$)
- `categoria_id`: FK para categorias
- `criado_por`: FK para usuarios (admin que criou)
- `ativo`: Ativo/inativo
- `criado_em`, `atualizado_em`: Timestamps
- **Foreign Keys**: categoria_id, criado_por
- **Índices**: categoria_id, data_evento, ativo

### 📊 Tabela: `inscricoes`
- `id`: Identificador único
- `usuario_id`: FK para usuarios
- `evento_id`: FK para eventos
- `data_inscricao`: Quando se inscreveu
- `status`: 'ativa' ou 'cancelada'
- `presente`: Booleano (presença no evento)
- **Foreign Keys**: usuario_id, evento_id
- **Constraint UNIQUE**: (usuario_id, evento_id) - Não pode inscrever 2x
- **Índices**: usuario_id, evento_id, status

---

## 🔒 Segurança Implementada

### 🔐 Autenticação e Senhas
- ✅ **password_hash()** com algoritmo BCRYPT
- ✅ **password_verify()** para comparação segura
- ✅ Senhas nunca são salvas em texto puro
- ✅ Sessions seguras para manter login

### 🛡️ Validação
- ✅ **Sanitização** de entrada com `sanitizar()`
- ✅ **Prepared Statements** para prevenir SQL Injection
- ✅ **Validação de email** com filter_var()
- ✅ **Validação de campos obrigatórios** no servidor

### 🚪 Controle de Acesso
- ✅ **Verificação de sessão** em páginas protegidas
- ✅ **Diferenciação de roles**: admin vs participante
- ✅ **Redirecionamento automático** baseado no tipo de usuário

### 🔄 Integridade de Dados
- ✅ **Foreign Keys** com ON DELETE CASCADE/RESTRICT
- ✅ **Constraint UNIQUE** na inscrição (não duplica)
- ✅ **Transações** para operações críticas

---

## 📱 Responsividade

A aplicação foi desenvolvida com **Bootstrap 5.3** e CSS customizado para ser totalmente responsiva:

- 📱 **Celulares**: Layout em coluna única, botões grandes
- 📱 **Tablets**: 2-3 colunas, navegação clara
- 🖥️ **Desktop**: Layout completo, sticky sidebar no admin

---

## 🛠️ Tecnologias Utilizadas

### Backend
- **PHP 7.4+**: Linguagem de programação
- **MySQL 5.7+**: Banco de dados relacional
- **Padrão MVC**: Arquitetura de desenvolvimento

### Frontend
- **HTML5**: Marcação semântica
- **CSS3**: Estilos customizados
- **JavaScript Vanilla**: Funcionalidades interativas
- **Bootstrap 5.3**: Framework CSS responsivo
- **Fetch API**: Requisições AJAX

### Segurança
- **password_hash/verify**: Hash seguro de senhas
- **Prepared Statements**: Prevenção de SQL injection
- **Sessions PHP**: Gerenciamento de login
- **Sanitização**: Validação de entrada

---

## ⚙️ APIs AJAX Disponíveis

### `api/check_email.php`
```javascript
// Verifica se email está disponível
fetch('api/check_email.php', {
    method: 'POST',
    body: new FormData({ email: 'usuario@example.com' })
})
.then(r => r.json())
.then(data => console.log(data.disponivel));
```

### `api/check_seats.php`
```javascript
// Verifica vagas disponíveis em evento
fetch('api/check_seats.php', {
    method: 'POST',
    body: new FormData({ evento_id: 1 })
})
.then(r => r.json())
.then(data => console.log(data.vagas_disponiveis));
```

### `api/register_event.php`
```javascript
// Inscreve usuário em evento
fetch('api/register_event.php', {
    method: 'POST',
    body: new FormData({ evento_id: 1 })
})
.then(r => r.json())
.then(data => console.log(data.mensagem));
```

### `api/get_events.php`
```javascript
// Obtém lista de eventos em JSON
fetch('api/get_events.php?categoria_id=1')
.then(r => r.json())
.then(data => console.log(data.eventos));
```

---

## 📊 Views (Consultas Úteis)

O banco de dados inclui duas views para facilitar relatórios:

### `vw_inscricoes_por_evento`
Mostra total de inscritos por evento:
```sql
SELECT * FROM vw_inscricoes_por_evento;
```

### `vw_relatorio_participantes`
Relatório completo de participantes:
```sql
SELECT * FROM vw_relatorio_participantes ORDER BY evento;
```

---

## 🐛 Resolução de Problemas

### ❌ "Erro de conexão: Access denied"
- Verifique `config.php`: usuário, senha e host do MySQL
- Confirm que o servidor MySQL está rodando
- Verifique permissões do usuário MySQL

### ❌ "Database 'rede_conectada' doesn't exist"
- Rode o script `database.sql` completo no phpMyAdmin ou terminal MySQL
- Aguarde completar sem erros

### ❌ "Fatal error: Undefined class 'Database'"
- Verifique que `config.php` está incluído corretamente
- Teste se há erros de sintaxe no arquivo

### ❌ "Email/Senha inválidos no login"
- Verifique as credenciais de teste no `database.sql`
- Senha padrão é `12345` (sem aspas)
- Email deve estar exato

### ❌ "AJAX não funciona às inscrições"
- Verifique se os arquivos `api/` estão na pasta correta
- Teste dados do formulário com F12 > Console do navegador
- Verifique URLs relativas em `BASE_URL`

---

## 📝 Comentários no Código

Todas as linhas principais foram comentadas explicando:
- ✅ O que cada linha faz
- ✅ Por que está ali
- ✅ Quando é executada

Exemplos:
```php
// Faz hash da senha usando bcrypt (algoritmo seguro)
$senha_hash = password_hash($senha, PASSWORD_BCRYPT);

// Verifica se a senha está correta usando password_verify
// Este é o método seguro para comparar senhas hashadas
if (password_verify($senha, $usuario['senha'])) {
```

---

## 🚀 Deploy em Produção

### Recomendações de Segurança

1. **Ative HTTPS** (SSL/TLS)
2. **Mude as credenciais** de teste
3. **Use variáveis de ambiente** para credenciais
4. **Desabilite error_reporting** visível
5. **Implemente rate limiting** para login
6. **Faça backups regulares** do banco

---

## 📞 Suporte e Melhorias Futuras

### Possíveis Melhorias
- 📧 Envio de email para confirmação de inscrição
- 📱 App mobile (React Native)
- 📊 Gráficos e estatísticas avançadas
- 🔔 Sistema de notificações
- 💳 Integração com pagamento
- 📝 Exportação de relatórios (PDF/Excel)

---

## 📄 Licença

Este projeto é fornecido como-está para fins educacionais.

---

## 🙏 Agradecimentos

Desenvolvido como sistema completo de gestão de eventos com todas as melhores práticas de desenvolvimento web moderno.

---

**Última atualização**: Abril 2026

Para dúvidas ou sugestões, consulte a documentação técnica nos comentários do código!
