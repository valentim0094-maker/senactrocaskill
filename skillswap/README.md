# SkillSwap — Sprint 1

Plataforma de troca de habilidades entre usuários, sem uso de dinheiro.

## 📋 Histórias entregues nesta Sprint

| # | História | Story Points |
|---|----------|-------------|
| HU-11 | Login na Plataforma | 3 |
| HU-1 | Cadastro na Plataforma | 5 |
| HU-2 | Definir Habilidades para Ensinar | 5 |
| HU-3 | Definir Habilidades para Aprender | 5 |
| HU-4 | Buscar Professores | 5 |
| HU-12 | Edição de Perfil | 5 |

**Total: 28 Story Points**

---

## 🗂️ Estrutura de arquivos

```
skillswap/
├── index.php                  # Landing page
├── cadastro.php               # HU-1 e HU-11 — Cadastro
├── login.php                  # HU-11 — Login
├── logout.php                 # Encerramento de sessão
├── busca.php                  # HU-4 — Buscar professores
├── skillswap.sql              # Banco de dados (execute antes de rodar)
├── includes/
│   ├── config.exemplo.php     # ⚠️ Copie para config.php e configure
│   └── auth.php               # Funções de autenticação
├── pages/
│   ├── dashboard.php          # Painel do usuário
│   └── perfil.php             # HU-2, HU-3, HU-12 — Perfil e habilidades
└── assets/
    ├── css/style.css
    └── js/main.js
```

---

## 🚀 Como rodar localmente

### Pré-requisitos
- PHP 8.0+
- MySQL 5.7+ ou MariaDB
- XAMPP, WAMP ou similar

### Passo a passo

**1. Clone o repositório**
```bash
git clone https://github.com/seu-usuario/skillswap.git
cd skillswap
```

**2. Configure o banco de dados**

Abra o phpMyAdmin (ou MySQL CLI) e execute o arquivo `skillswap.sql`:
```bash
mysql -u root -p < skillswap.sql
```

**3. Configure a conexão**

Copie o arquivo de exemplo e preencha com suas credenciais:
```bash
cp includes/config.exemplo.php includes/config.php
```

Edite `includes/config.php`:
```php
define('DB_USER', 'root');    // seu usuário
define('DB_PASS', '');        // sua senha
define('SITE_URL', 'http://localhost/skillswap');
```

**4. Acesse no navegador**
```
http://localhost/skillswap
```

**Usuário de demonstração:**
- E-mail: `ana@exemplo.com`
- Senha: `senha123`

---

## 👥 Equipe

- Uanderson Tácio
- Vagner Moreira
- Kauã Iago
- Victor Hugo Tavares
- Leonardo de Oliveira
