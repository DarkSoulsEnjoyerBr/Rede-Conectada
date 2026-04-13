# 🚀 GUIA RÁPIDO DE INSTALAÇÃO

## 1️⃣ PREPARAR BANCO DE DADOS

### Via phpMyAdmin:
1. Abra phpMyAdmin (http://localhost/phpmyadmin)
2. Clique em "Novo" → "Banco de dados"
3. Nome: `rede_conectada`
4. Clique em "Criar"
5. Na aba "SQL", cole TODO o conteúdo do arquivo `database.sql`
6. Clique em "Executar"

### Via Terminal MySQL:
```bash
mysql -u root -p < database.sql
```

## 2️⃣ CONFIGURAR ARQUIVO config.php

Abra `config.php` e ajuste:

```php
define('DB_HOST', 'localhost');      // Seu host MySQL
define('DB_USER', 'root');           // Seu usuário MySQL
define('DB_PASS', '');               // Sua senha MySQL
define('DB_NAME', 'rede_conectada'); // Deixe assim
```

## 3️⃣ FAZER UPLOAD DOS ARQUIVOS

**Coloque toda a pasta `Atividade` em:**
- XAMPP: `C:\xampp\htdocs\`
- WAMP: `C:\wamp64\www\`
- MAMP: `/Applications/MAMP/htdocs/`
- Ou hospedagem remota (via FTP)

## 4️⃣ ACESSAR A APLICAÇÃO

**Abra o navegador:**
```
http://localhost/Atividade/
```

## 🔓 FAZER LOGIN

### Administrador
```
Email: admin@rede.com
Senha: 12345
```

### Participante
```
Email: joao@rede.com
Senha: 12345
```

---

## ✅ CHECKLISTA

- [x] Banco de dados criado (`rede_conectada`)
- [x] Script SQL executado com sucesso
- [x] Credenciais em `config.php` ajustadas
- [x] Arquivos na pasta correta
- [x] Servidor web rodando
- [x] MySQL rodando
- [x] Acessível via localhost/Atividade

---

## 📂 ESTRUTURA ESPERADA

```
htdocs/ ou www/
└── Atividade/
    ├── index.php
    ├── config.php
    ├── database.sql
    ├── models/
    ├── api/
    ├── includes/
    ├── assets/
    └── README.md
```

---

## 🆘 ERRO COMUM: "Access Denied"

Se vir erro de conexão:

1. Abra `config.php`
2. Verifique `DB_USER` e `DB_PASS`
3. Se sua senha é vazia, `DB_PASS` fica `''` (vazio)
4. Se seu MySQL tem usuário diferente de "root", ajuste
5. Salve e tente novamente

---

## 🎯 PRÓXIMOS PASSOS

1. Execute o SQL
2. Ajuste config.php
3. Acesse http://localhost/Atividade/
4. Faça login com admin@rede.com / 12345
5. Crie novos eventos no Dashboard
6. Teste inscrição como participante

---

**Dúvidas?** Consulte o `README.md` para documentação completa!
