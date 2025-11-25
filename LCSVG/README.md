# Portal Premium de Viagens 🌍✈️

Um site moderno de comparação de preços de viagens, desenvolvido com **PHP puro, CSS3, JavaScript vanilla e MySQL**.

## 🚀 Quick Start

### Requisitos
- XAMPP (Apache + PHP + MySQL)
- Windows PowerShell ou terminal
- Navegador web moderno

### Instalação (Passo a Passo)

1. **Coloque os arquivos em:**
   ```
   C:\xampp\htdocs\LCSVG\
   ```

2. **Inicie o XAMPP:**
   - Abra "XAMPP Control Panel"
   - Clique em "Start" para Apache e MySQL

3. **Crie o banco de dados:**
   ```powershell
   cd C:\xampp\htdocs\LCSVG
   mysql -u root -p viagens_db < atualizar_banco.sql
   ```
   (Deixe a senha em branco se for padrão do XAMPP)

4. **Acesse o site:**
   ```
   http://localhost/LCSVG/index.php
   ```

---

## 📖 Guia de Páginas

| Página | URL | Função |
|--------|-----|--------|
| **Início** | `/index.php` | Dashboard com estatísticas e top empresas |
| **Pesquisar** | `/pesquisar.php` | Busca avançada com filtros |
| **Comparador** | `/comparador.php` | Comparação de preços por destino |
| **Dicas** | `/dicas.php` | Dicas de viagem |
| **Cadastro** | `/cadastro.php` | Registrar novo usuário |
| **Login** | `/login.php` | Entrar com email/senha |
| **Admin** | `/admin.php` | Painel administrativo (gerenciar empresas) |

---

## 💻 Stack Técnico

```
├── Backend: PHP Puro (sem frameworks)
├── Frontend: CSS3 + JavaScript ES5 (sem bibliotecas)
├── Banco: MySQL + MySQLi (sem ORM)
└── Servidor: Apache (XAMPP)
```

**Nenhuma dependência externa — tudo nativo!** ✨

---

## 🔐 Segurança

✅ Prepared statements (previne SQL injection)  
✅ htmlspecialchars() (previne XSS)  
✅ Password hashing (bcrypt)  
✅ Session management  
✅ CSRF protection básico  

---

## 📱 Responsividade

O site funciona em:
- 💻 Desktops (1920px+)
- 📱 Tablets (768px-1024px)
- 📲 Celulares (320px-767px)

Testado no Chrome, Firefox, Safari e Edge.

---

## 🎨 Design

- **Cores:** Gradiente roxo (#667eea → #764ba2)
- **Animações:** Fundos animados, transições CSS
- **Ícones:** Emojis (acessíveis e leves)
- **Fonte:** Segoe UI, Verdana, sans-serif

---

## 🗄️ Banco de Dados

### Tabelas

**usuarios**
```sql
id (INT, PK)
nome (VARCHAR 100)
email (VARCHAR 100, UNIQUE)
senha (VARCHAR 255)
data_criacao (TIMESTAMP)
```

**empresas**
```sql
id (INT, PK)
nome (VARCHAR 100)
cidade (VARCHAR 50)
clientes (INT)
preco_base (DECIMAL)
site_oficial (VARCHAR 255)
descricao (TEXT)
certificado (BOOLEAN)
data_criacao (TIMESTAMP)
data_atualizacao (TIMESTAMP)
```

**transacoes**
```sql
id (INT, PK)
usuario_id (INT, FK)
empresa_id (INT, FK)
valor (DECIMAL)
data_transacao (TIMESTAMP)
```

---

## 📊 Funcionalidades

### Visitante (sem login)
- ✅ Ver página inicial
- ✅ Pesquisar empresas e viagens
- ✅ Comparar preços
- ✅ Ler dicas de viagem
- ✅ Cadastrar-se
- ✅ Fazer login

### Usuário Logado
- ✅ Todas as funcionalidades do visitante
- ✅ Ver histórico de compras (futuro)
- ✅ Favoritar viagens (futuro)

### Admin
- ✅ Gerenciar empresas (CRUD)
- ✅ Editar preços
- ✅ Ver estatísticas
- ✅ Deletar registros

---

## 🔧 Modificações Comuns

### Mudar Cores
Edite `css/style.css`:
```css
--primary: #667eea;     /* roxo principal */
--secondary: #764ba2;   /* roxo secundário */
```

### Adicionar Empresa
1. Vá para `/admin.php`
2. Clique "Adicionar Nova Empresa"
3. Preencha os dados
4. Salve

Ou via SQL:
```sql
INSERT INTO empresas (nome, cidade, preco_base, site_oficial, clientes)
VALUES ('Minha Empresa', 'Rio de Janeiro', 850.00, 'https://meusite.com', 0);
```

### Mudar Logotipo
Substitua `logotipo.png` pela sua imagem (mesma pasta)

### Customizar Header
Edite `includes/header.php` para alterar menu, logo, etc.

---

## 🐛 Troubleshooting

### "Erro de conexão: Could not connect to MySQL"
- Verifique se MySQL está rodando (XAMPP Control Panel)
- Confirme credenciais em `includes/conexao.php`
- Crie o banco: `mysql -u root -p` → `CREATE DATABASE viagens_db;`

### "Arquivo não encontrado"
- Verifique se os arquivos estão em `C:\xampp\htdocs\LCSVG\`
- Reinicie o Apache

### "Logo não aparece"
- Confirme que `logotipo.png` existe na pasta raiz
- Verifique permissões do arquivo

### "Pesquisa não funciona"
- Confirme que dados foram importados: `mysql -u root viagens_db` → `SELECT * FROM empresas;`
- Verifique se há empresas cadastradas

---

## 📈 Performance

- **Tempo de carregamento:** < 500ms (com dados)
- **Tamanho CSS:** ~25 KB
- **Sem JavaScript externo** — máxima performance
- **Banco otimizado** com índices em PK/FK

---

## 🚢 Deploy (Produção)

### Checklist
- [ ] Alterar `conexao.php` com credenciais reais
- [ ] Habilitar HTTPS
- [ ] Configurar CORS se necessário
- [ ] Backup automático do banco
- [ ] Logs de erro configurados
- [ ] Cache de browser habilitado

### Hosting Recomendado
- Bluehost
- HostGator
- GoDaddy
- Qualquer host com PHP + MySQL

---

## 📝 Licença

Desenvolvido em 2025. Uso livre para educação e comercial.

---

## 🤝 Contribuindo

Quer adicionar funcionalidades? Algumas ideias:
- 🌟 Sistema de avaliações
- 📦 Carrinho de compras
- 🗺️ Mapa interativo
- 📧 Notificações por email
- 📊 Dashboard de analytics
- 🔔 Chat de suporte

---

## 📧 Contato

Para dúvidas ou sugestões, entre em contato!

---

**Versão:** 1.0  
**Data:** Novembro 2025  
**Stack:** PHP + CSS + JavaScript + MySQL  

🚀 **Pronto para usar!**
