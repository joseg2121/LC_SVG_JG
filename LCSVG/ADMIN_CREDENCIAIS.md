# 🔐 Documentação de Acesso Admin

## Credenciais de Administrador

### URL de Acesso
```
http://localhost/LCSVG/admin_login.php
```

### Senha Padrão
```
admin123
```

## Como Acessar o Painel Admin

1. **Acesse a página de login do admin:**
   ```
   http://localhost/LCSVG/admin_login.php
   ```

2. **Insira a senha:**
   ```
   admin123
   ```

3. **Clique em "🔓 Acessar Painel Admin"**

4. **Você será redirecionado para o painel administrativo:**
   ```
   http://localhost/LCSVG/admin.php
   ```

## Funcionalidades do Painel Admin

### 📊 Visualizar Empresas
- Listagem completa de todas as empresas cadastradas
- Ranking por número de clientes
- Preço atual de cada empresa
- Localização (cidade)

### ✏️ Editar Preços
- Clique no botão "✏️ Editar Preço" em qualquer empresa
- Um modal aparecerá com os dados da empresa
- Altere o preço para o novo valor
- Clique em "Confirmar Atualização"
- O preço será atualizado instantaneamente no banco de dados

### 📈 Atualização em Tempo Real
- Todos os preços editados são sincronizados automaticamente
- As mudanças aparecem imediatamente em:
  - `index.php` (página inicial)
  - `pesquisar.php` (busca avançada)
  - `comparador.php` (comparador de preços)

## Mudando a Senha de Admin

### 1. Gerar um novo hash de senha

Abra o navegador e acesse qualquer página PHP do seu site. Crie um arquivo temporário `gerar_hash.php`:

```php
<?php
$senha_nova = 'sua_nova_senha_aqui';
$hash = password_hash($senha_nova, PASSWORD_DEFAULT);
echo "Novo hash: " . $hash;
?>
```

### 2. Copiar o hash gerado

Copie o hash gerado (ex: `$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36CHqV36`)

### 3. Editar `admin_login.php`

Procure pela linha:
```php
$ADMIN_PASSWORD_HASH = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36CHqV36'; // Padrão: "admin123"
```

Substitua pelo novo hash:
```php
$ADMIN_PASSWORD_HASH = 'NOVO_HASH_AQUI';
```

### 4. Remover arquivo temporário

Delete o arquivo `gerar_hash.php` que criou.

## Segurança

### ✅ Práticas Implementadas
- Senha com hash bcrypt (PASSWORD_DEFAULT)
- Session PHP para manter login
- Verificação em cada acesso ao painel
- Logout limpa a sessão completamente

### ⚠️ Recomendações para Produção
- Não use a senha padrão (`admin123`)
- Altere a senha frequentemente
- Use HTTPS sempre (não apenas HTTP)
- Considere adicionar 2FA (autenticação de dois fatores)
- Faça backup regular do banco de dados
- Use logs para rastrear ações do admin

## Estrutura de Sessão Admin

Quando o admin faz login com sucesso, a seguinte variável de sessão é criada:

```php
$_SESSION['admin_logged'] = true;
$_SESSION['admin_login_time'] = time(); // timestamp do login
```

Quando o admin faz logout, essas variáveis são removidas e o usuário é redirecionado para a página inicial.

## Arquivos Relacionados

| Arquivo | Função |
|---------|--------|
| `admin_login.php` | Página de login do admin com verificação de senha |
| `admin.php` | Painel administrativo (protegido) |
| `admin_logout.php` | Limpa sessão e redireciona |
| `includes/header.php` | Menu de navegação (inclui link do admin) |

## Fluxo de Autenticação

```
1. Usuário acessa admin_login.php
   ↓
2. Insere a senha
   ↓
3. Password verify() compara com o hash armazenado
   ↓
4. Se correto: cria $_SESSION['admin_logged'] = true
   ↓
5. Redireciona para admin.php
   ↓
6. admin.php verifica $_SESSION['admin_logged']
   ↓
7. Se verdadeiro: mostra o painel
   ↓
8. Se falso: redireciona para admin_login.php
```

## Troubleshooting

### "Senha incorreta! Tente novamente."
- Confirme que está digitando a senha correta (case-sensitive)
- Padrão é: `admin123`
- Se mudou a senha, use a nova

### "Página não encontrada"
- Confirme que `admin_login.php` está em `C:\xampp\htdocs\LCSVG\`
- Verifique se o servidor Apache está rodando

### "Não consigo acessar o painel após fazer login"
- Limpe os cookies do navegador
- Feche e reabra o navegador
- Tente novamente em uma aba anônima/privada

### "Preciso fazer logout"
- Clique em "🔓 Sair do Admin" dentro do painel
- Ou acesse diretamente: `http://localhost/LCSVG/admin_logout.php`

---

**Versão:** 1.0  
**Data:** Novembro 2025  
**Segurança:** Bcrypt + Session PHP
