# 📐 Arquitetura do Portal de Viagens - Confirmação de Stack

## ✅ Stack Confirmado: PHP + CSS + JavaScript + MySQL

O site **Portal Premium de Viagens** está desenvolvido **100% com tecnologias nativas**, sem dependências externas, frameworks ou CDNs.

---

## 🏗️ Estrutura Técnica

### **Backend: PHP Puro**
- ✅ **Sem frameworks** (Laravel, Symfony, CodeIgniter, etc.)
- ✅ **Sem template engines** (Blade, Twig, etc.)
- ✅ **Sem composer** (dependency manager)
- Código procedural puro com organização em includes

**Arquivos PHP:**
```
index.php              → Página inicial com estatísticas e top empresas
pesquisar.php         → Busca avançada com filtros
comparador.php        → Comparação de preços entre empresas
dicas.php             → Dicas de viagem
login.php             → Autenticação de usuários
cadastro.php          → Registro de novos usuários
logout.php            → Encerramento de sessão
admin.php             → Painel administrativo
redirect_company.php  → Redirecionamento seguro a sites oficiais
includes/
  ├── conexao.php       → Conexão MySQLi
  ├── empresa_utils.php → Funções utilitárias para empresas
  └── header.php        → Header reutilizável
```

### **Frontend: CSS Puro + JavaScript Vanilla**
- ✅ **Sem Bootstrap, Tailwind, Bulma** ou qualquer framework CSS
- ✅ **Sem jQuery, Vue, React, Angular** ou bibliotecas JS
- ✅ **CSS Grid e Flexbox** para layout responsivo
- ✅ **Animações CSS puras** (gradientes, transições, keyframes)

**Recursos implementados:**
- Gradientes animados de fundo
- Cards com hover effects
- Formulários responsivos
- Tabelas estilizadas
- Menu sticky com navegação
- Layout mobile-first

### **Banco de Dados: MySQL Puro**
- ✅ **Sem ORMs** (Eloquent, Doctrine, TypeORM, etc.)
- ✅ **Conexão nativa MySQLi** (procedural)
- ✅ **Prepared statements** para segurança contra SQL injection
- ✅ **Sem migrations automáticas** (scripts SQL manuais)

**Tabelas:**
```sql
usuarios       → Usuários do sistema (nome, email, senha)
empresas       → Empresas de viagem (nome, cidade, preço, site_oficial, clientes)
transacoes     → Histórico de transações (usuario_id, empresa_id, valor)
```

---

## 🔐 Segurança Implementada

✅ **SQL Injection Prevention**
- Prepared statements com bind_param

✅ **XSS Prevention**
- htmlspecialchars() em todas as saídas

✅ **Session Management**
- session_start() com validação

✅ **Password Security**
- PASSWORD_DEFAULT (bcrypt) para hash de senhas

✅ **URL Validation**
- Validação de URLs em redirect_company.php

---

## 📊 Tecnologias Utilizadas

| Componente | Tecnologia | Versão Mínima |
|-----------|-----------|---------------|
| **Servidor** | Apache (XAMPP) | 2.4+ |
| **PHP** | Nativo | 7.0+ |
| **Banco de Dados** | MySQL | 5.7+ |
| **Frontend** | HTML5 + CSS3 + ES5 | - |
| **Protocolo** | HTTP/HTTPS | - |

---

## 🚀 Como Rodar o Site

### Pré-requisitos
- XAMPP instalado (Apache + MySQL + PHP)
- MySQL rodando
- Pasta do projeto em `C:\xampp\htdocs\LCSVG`

### Passos

1. **Importar banco de dados:**
```powershell
cd C:\xampp\htdocs\LCSVG
mysql -u root -p viagens_db < atualizar_banco.sql
```

2. **Acessar no navegador:**
```
http://localhost/LCSVG/index.php
```

3. **Testar funcionalidades:**
- Cadastro em `cadastro.php`
- Login em `login.php`
- Pesquisa em `pesquisar.php`
- Comparação em `comparador.php`
- Admin em `admin.php`

---

## 📁 Estrutura de Arquivos

```
c:\xampp\htdocs\LCSVG\
│
├── index.php                    (Página inicial)
├── pesquisar.php               (Busca avançada)
├── comparador.php              (Comparação de preços)
├── dicas.php                   (Dicas de viagem)
├── login.php                   (Login)
├── cadastro.php                (Registro)
├── logout.php                  (Saída)
├── admin.php                   (Admin)
├── redirect_company.php        (Redirecionador)
│
├── css/
│   └── style.css              (Estilos CSS - puro)
│
├── includes/
│   ├── conexao.php            (Conexão MySQL)
│   ├── empresa_utils.php      (Funções PHP)
│   └── header.php             (Header reutilizável)
│
├── logotipo.png               (Logo da empresa)
│
├── atualizar_banco.sql        (Script SQL)
├── setup_database.sql         (Setup inicial)
├── viagens_db.sql             (Backup)
│
└── ARQUITETURA.md             (Este arquivo)
```

---

## ✨ Funcionalidades Implementadas

### Página Inicial (index.php)
- Estatísticas do site
- Top 6 empresas por ranking
- Comparação de preços dos 10 melhores pacotes
- Links para login e cadastro

### Pesquisa Avançada (pesquisar.php)
- Filtro por empresa
- Filtro por destino (cidade)
- Filtro por intervalo de preço
- Ordenação (clientes, preço, nome)
- Limpar filtros
- Exibição em cards responsivos

### Comparador (comparador.php)
- Busca por destino
- Tabela comparativa de preços
- Destaque para melhor preço
- Cálculo de economia

### Autenticação
- Cadastro de usuários
- Login com sessão
- Logout
- Proteção de dados sensíveis

### Admin (admin.php)
- Listar empresas
- Adicionar novas empresas
- Editar preços
- Deletar empresas
- Modal para edições rápidas

---

## 🔄 Fluxo de Dados

```
Cliente (Browser)
    ↓
HTML Form (CSS + JS Vanilla)
    ↓
PHP (index.php, pesquisar.php, etc)
    ↓
MySQLi Prepared Statements
    ↓
MySQL Database
    ↓
Resposta JSON/HTML
    ↓
Cliente (Browser)
```

---

## 📝 Notas Importantes

### ✅ Vantagens da Arquitetura Atual
- **Leve e rápido** — sem overhead de frameworks
- **Fácil de entender** — código PHP procedural simples
- **Seguro** — prepared statements e sanitização
- **Escalável** — estrutura modular com includes
- **Independente** — roda em qualquer servidor PHP padrão

### ⚠️ Limitações (Comparado a Frameworks)
- Sem ORM — queries manuais
- Sem migrations automáticas — alterações de schema manuais
- Sem validação automática — validar manualmente
- Sem routing avançado — arquivos .php diretos
- Sem middleware nativo — usar includes para lógica compartilhada

---

## 🎯 Próximos Passos Recomendados

Se quiser adicionar funcionalidades mantendo a simplicidade:

1. **Aumentar validação** — adicionar regras de negócio mais complexas
2. **Melhorar UX** — adicionar animações e feedback visual
3. **Expandir funcionalidades** — relatórios, filtros avançados
4. **Otimizar performance** — cache, índices no banco, lazy loading
5. **Melhorar responsividade** — testar em mais dispositivos

---

## 📞 Resumo Final

✅ **O site usa 100% PHP, CSS, JavaScript e MySQL**  
✅ **Sem frameworks ou dependências externas**  
✅ **Seguro com prepared statements**  
✅ **Responsivo e funcional**  
✅ **Pronto para produção (com ajustes de segurança e otimização)**

**Parabéns! Você tem um site clean, rápido e independente!** 🚀
