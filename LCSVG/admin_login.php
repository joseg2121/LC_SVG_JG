<?php
session_start();

// Senha fixa do admin (você pode mudar esta)
// Para gerar o hash: password_hash('sua_senha_aqui', PASSWORD_DEFAULT)
$ADMIN_PASSWORD_HASH = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36CHqV36'; // Padrão: "admin123"

// Se já está logado, redireciona para o painel
if(isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: admin.php');
    exit;
}

$erro = '';

// Processar login
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';
    
    // Verificar senha
    if(password_verify($senha, $ADMIN_PASSWORD_HASH)) {
        // Login bem-sucedido
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_login_time'] = time();
        header('Location: admin.php');
        exit;
    } else {
        $erro = 'Senha incorreta! Tente novamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Portal de Viagens</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .admin-login-container {
            max-width: 400px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            animation: fadeInUp 0.8s ease;
        }

        .admin-login-container h2 {
            color: #667eea;
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
        }

        .admin-login-container .form-group {
            margin-bottom: 20px;
        }

        .admin-login-container label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .admin-login-container input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .admin-login-container input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.2);
        }

        .admin-login-container button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .admin-login-container button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #f5576c;
            margin-bottom: 20px;
            text-align: center;
        }

        .info-box {
            background: #e7f3ff;
            color: #004085;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.6;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<?php include('includes/header.php'); ?>

<main>
    <div class="admin-login-container">
        <h2>Login Admin</h2>

        <?php if(!empty($erro)): ?>
            <div class="error-box"><?php echo $erro; ?></div>
        <?php endif; ?>

        <div class="info-box">
            <strong>Dica:</strong> Esta é uma área administrativa restrita. 
            Use a senha fornecida para acessar o painel de controle.
        </div>

        <form method="POST" action="admin_login.php">
            <div class="form-group">
                <label for="senha">Senha do Admin:</label>
                <input type="password" name="senha" id="senha" placeholder="Digite a senha" required autofocus>
            </div>

            <button type="submit">Acessar Painel Admin</button>
        </form>

        <div class="back-link">
            <a href="index.php">← Voltar ao site</a>
        </div>
    </div>
</main>

<footer>
    <p>&copy; 2025 Portal Premium de Viagens - Área Administrativa</p>
</footer>

</body>
</html>
