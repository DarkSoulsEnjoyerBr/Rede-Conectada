# 🧪 GUIA DE TESTES - REDE CONECTADA

## ✅ TESTES FUNCIONAIS

### 1. TESTE DE AUTENTICAÇÃO

#### 1.1 Login com Admin
- [x] Acesse `http://localhost/Atividade/?acao=login`
- [x] Email: `admin@rede.com`
- [x] Senha: `12345`
- [x] Clique em "Entrar"
- [x] **Esperado**: Redirecionado para Dashboard Admin

#### 1.2 Login com Participante
- [x] Acesse `http://localhost/Atividade/?acao=login`
- [x] Email: `joao@rede.com`
- [x] Senha: `12345`
- [x] Clique em "Entrar"
- [x] **Esperado**: Redirecionado para Home com menu "Meus Eventos"

#### 1.3 Logout
- [x] Click em "👤 Nome do Usuário" → "Sair"
- [x] **Esperado**: Redirecionado para login

### 2. TESTE DE REGISTRO

#### 2.1 Registro de Novo Usuário
- [x] Acesse `http://localhost/Atividade/?acao=registro`
- [x] Preencha:
  - Nome: "João Silva Novo"
  - Email: "joao.novo@example.com"
  - Senha: "senha123"
  - Confirmar Senha: "senha123"
- [x] Clique em "Cadastrar"
- [x] **Esperado**: Mensagem de sucesso e login automático

#### 2.2 Validação de Email via AJAX
- [x] No formulário de registro, digite um email
- [x] Saia do campo (blur)
- [x] **Esperado**: 
  - Se novo: "✅ Email disponível"
  - Se existente: "❌ Este email já está cadastrado"

#### 2.3 Email Inválido
- [x] Digite: "emailinvalido"
- [x] Saia do campo
- [x] **Esperado**: "❌ Email inválido"

#### 2.4 Senhas não Coincidem
- [x] Senha: "123456"
- [x] Confirmar: "654321"
- [x] Clique em "Cadastrar"
- [x] **Esperado**: Erro "As senhas não coincidem"

### 3. TESTE DE EVENTOS (HOME)

#### 3.1 Listar Eventos
- [x] Acesse `http://localhost/Atividade/` (sem login)
- [x] **Esperado**: Ver todos os 5 eventos de teste
  - Workshop de PHP Avançado
  - Conferência de Inovação 2026
  - Networking de Profissionais
  - Seminário de Educação Digital
  - Maratona de Programação

#### 3.2 Verificar Informações do Event
- [x] Cada card mostra:
  - ✅ Categoria (badge)
  - ✅ Descrição truncada
  - ✅ Data (formato dd/mm/yyyy)
  - ✅ Horário
  - ✅ Local
  - ✅ Inscritos / Capacidade
  - ✅ Preço (ou "Gratuito")
  - ✅ Botão "Ver Detalhes" ou status "Lotado"

#### 3.3 Evento Lotado
- [x] No banco, atualize um evento para ter mesma quantidade de inscritos que capacidade
  ```sql
  UPDATE eventos SET capacidade_maxima = 2 WHERE id = 1;
  ```
- [x] Volte à home
- [x] **Esperado**: Card mostra "❌ Evento Lotado" em vez de botão

### 4. TESTE DE DETALHE DE EVENTO

#### 4.1 Abrir Detalhes
- [x] Na home, clique em "Ver Detalhes" de um evento
- [x] **Esperado**:
  - ✅ Título grande
  - ✅ Descrição completa
  - ✅ Todas as informações
  - ✅ Barra de progresso de vagas
  - ✅ Botão "Inscrever-se"

#### 4.2 Inscrição Sem Login
- [x] Acesse URL direto: `?acao=evento&id=1` (sem login)
- [x] **Esperado**: "Faça login para se inscrever"

#### 4.3 Inscrição com AJAX
- [x] Faça login como participante
- [x] Acesse um evento
- [x] Clique em "✅ Inscrever-se"
- [x] **Esperado**: 
  - ✅ Botão desaparece
  - ✅ Mensagem: "✅ Inscrição realizada com sucesso"
  - ✅ Contador de inscritos aumenta

#### 4.4 Inscrição Duplicada
- [x] Tente inscrever-se novamente no mesmo evento
- [x] **Esperado**: "❌ Você já está inscrito neste evento"

#### 4.5 Evento Lotado
- [x] Tente inscrever em evento lotado
- [x] **Esperado**: "❌ Este evento atingiu sua capacidade máxima de vagas"

### 5. TESTE DE MEUS EVENTOS

#### 5.1 Listar Inscrições
- [x] Faça login como participante
- [x] Clique em "📅 Meus Eventos"
- [x] **Esperado**: Tabela com eventos que se inscreveu
  - ✅ Nome do evento
  - ✅ Data formatada
  - ✅ Horário
  - ✅ Local
  - ✅ Categoria
  - ✅ Link "Ver Detalhes"

#### 5.2 Sem Inscrições
- [x] Como novo usuário que nunca se inscreveu
- [x] Acesse "Meus Eventos"
- [x] **Esperado**: "Você ainda não está inscrito"

### 6. TESTE DE DASHBOARD ADMIN

#### 6.1 Acesso Restrito
- [x] Como participante, tente acessar `?acao=dashboard_admin`
- [x] **Esperado**: Redirecionado para home

#### 6.2 Listar Eventos
- [x] Faça login como admin
- [x] Clique em "👨‍💼 Dashboard Admin"
- [x] **Esperado**: Tabela com todos os eventos
  - ✅ Título
  - ✅ Data
  - ✅ Inscritos / Capacidade
  - ✅ Status (Ativo/Inativo)
  - ✅ Botões: Inscritos, Editar, Deletar

### 7. TESTE DE CRUD DE EVENTOS (ADMIN)

#### 7.1 Criar Evento
- [x] Dashboard Admin → "➕ Criar Evento"
- [x] Preencha:
  - Título: "Workshop de React"
  - Categoria: "Tecnologia"
  - Descrição: "Learn React from scratch"
  - Data: Qualquer data futura
  - Hora início: 09:00
  - Hora fim: 12:00
  - Local: "Sala 5"
  - Capacidade: 20
  - Preço: 75.00
- [x] Clique "✅ Criar Evento"
- [x] **Esperado**: 
  - ✅ Mensagem "✅ Evento criado com sucesso!"
  - ✅ Novo evento aparece na tabela

#### 7.2 Editar Evento
- [x] Na tabela, clique "✏️ Editar" de um evento
- [x] Mude o caminho:
  - Capacidade: 50
  - Preço: 100.00
- [x] Clique "💾 Salvar Alterações"
- [x] **Esperado**: "✅ Evento atualizado com sucesso!"

#### 7.3 Deletar Evento
- [x] Na tabela, clique "🗑️ Deletar"
- [x] Confirme na janela
- [x] **Esperado**: 
  - ✅ Mensagem "✅ Evento deletado com sucesso!"
  - ✅ Evento desaparece da tabela

#### 7.4 Data no Passado
- [x] Criar evento para data ontem
- [x] **Esperado**: Erro "Erro ao criar evento"

### 8. TESTE DE RELATÓRIO DE INSCRITOS

#### 8.1 Ver Inscritos
- [x] Dashboard Admin → Tabela de eventos
- [x] Clique "👥 Inscritos" de um evento com inscrições
- [x] **Esperado**: Tabela com:
  - ✅ Nome do participante
  - ✅ Email
  - ✅ Data de inscrição
  - ✅ Status de presença

#### 8.2 Evento Sem Inscritos
- [x] Ver inscritos de evento recém criado
- [x] **Esperado**: "Nenhuma inscrição para este evento ainda"

### 9. TESTE DE VALIDAÇÃO

#### 9.1 Campos Obrigatórios
- [x] Tente criar evento deixando campos em branco
- [x] **Esperado**: Erro indicando campo obrigatório

#### 9.2 Capacidade Inválida
- [x] Capacidade máxima: 0 ou negativo
- [x] **Esperado**: Erro ou campo rejeitado

#### 9.3 Horário Inválido
- [x] Hora fim antes de hora início
- [x] **Esperado**: Aviso ou erro

### 10. TESTE DE RESPONSIVIDADE

#### 10.1 Mobile (320px)
- [x] F12 → Modo responsivo → 320px
- [x] **Esperado**:
  - ✅ Menu hambúrguer funciona
  - ✅ Cards em coluna única
  - ✅ Botões legíveis
  - ✅ Tabelas scrolláveis

#### 10.2 Tablet (768px)
- [x] Modo responsivo → 768px
- [x] **Esperado**:
  - ✅ 2-3 colunas de cards
  - ✅ Menu expandido
  - ✅ Layout balanced

#### 10.3 Desktop (1200px+)
- [x] Tela normal
- [x] **Esperado**:
  - ✅ Layout completo
  - ✅ Sem scroll horizontal

### 11. TESTE DE SEGURANÇA

#### 11.1 SQL Injection
- [x] Campo email: `admin' OR '1'='1`
- [x] **Esperado**: Tratado como email inválido

#### 11.2 Hash de Senha
- [x] No banco: `SELECT senha FROM usuarios WHERE email='admin@rede.com'`
- [x] **Esperado**: Valor não é "12345" (é hash bcrypt)

#### 11.3 Session Timeout
- [x] Fecha navegador
- [x] Reabre e tenta acessar `?acao=meus_eventos`
- [x] **Esperado**: Redirecionado para login

### 12. TESTE DE NAVEGAÇÃO

#### 12.1 Menu Principal
- [x] Links funcionam:
  - ✅ Logo → Home
  - ✅ Home → Home
  - ✅ Meus Eventos → Meus Eventos (se logado)
  - ✅ Dashboard Admin → Dashboard (se admin)
  - ✅ Login → Login
  - ✅ Cadastro → Registro

#### 12.2 Links de Breadcrumb
- [x] Voltar de evento → Home
- [x] Voltar de dashboard → Home

---

## 📊 TESTES TÉCNICOS

### Banco de Dados

```sql
-- Verificar usuários
SELECT * FROM usuarios;

-- Verificar eventos
SELECT * FROM eventos;

-- Verificar inscrições
SELECT * FROM inscricoes;

-- Verificar constraint UNIQUE (não duplicar)
SELECT usuario_id, evento_id, COUNT(*) FROM inscricoes 
GROUP BY usuario_id, evento_id HAVING COUNT(*) > 1;
-- Esperado: Nenhuma linha

-- Verificar Foreign Keys
SELECT i.* FROM inscricoes i
LEFT JOIN usuarios u ON i.usuario_id = u.id
WHERE u.id IS NULL;
-- Esperado: Nenhuma linha (orphaned records)
```

### Performance

```
- [ ] Home carrega em menos de 2 segundos
- [ ] AJAX carrega em menos de 1 segundo
- [ ] Dashboard carrega em menos de 3 segundos
- [ ] Inscrição via AJAX responde em menos de 500ms
```

### Erros de Log

```php
// Verificar arquivo de erro do PHP
// Geralmente em: /var/log/php-errors.log ou set_error_log() em config.php
```

---

## 🎯 CHECKLIST FINAL

- [x] Banco de dados existe e tem dados
- [x] Autenticação funciona (login/logout)
- [x] Registro de novo usuário funciona
- [x] Eventos listam corretamente
- [x] AJAX valida email
- [x] Inscrição funciona via AJAX
- [x] Impede inscrição duplicada
- [x] Impede inscrição em evento lotado
- [x] Dashboard admin restringe acesso
- [x] CRUD de eventos funciona
- [x] Relatório de inscritos carrega
- [x] Layout responsivo em mobile/tablet/desktop
- [x] Senhas são criptografadas
- [x] Prepared statements previnem SQL injection
- [x] Sessions controlam acesso

---

## 🚨 POSSÍVEIS PROBLEMAS

| Problema | Solução |
|----------|---------|
| Blank page | Verifique error_log do PHP |
| 404 em API | Verifique pasta `api/` existe |
| AJAX não funciona | F12 → Network → verifique status |
| Login não funciona | Verifique credenciais em database.sql |
| Sem vagas | Verifique capacidade_maxima no banco |
| Email não valida | JS pode estar desabilitado |
| Sem acesso ao dashboard | Verifique tipo_usuario = 'admin' |

---

**Data dos Testes**: ___________
**Testador**: ___________________
**Resultado**: ✅ PASSOU / ❌ FALHOU

---

Todos os testes devem passar para considerar a implementação completa!
