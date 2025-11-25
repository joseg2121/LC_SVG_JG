<?php
session_start();
include('includes/conexao.php');

$error = '';
$success = '';

// Ensure CSRF token exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Solicitação inválida. Tente novamente.';
    } else {
        $nome = trim($_POST['nome']);
        $email = trim($_POST['email']);
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sss", $nome, $email, $senha);

        if ($stmt->execute()) {
            $success = 'Cadastro realizado com sucesso! Você pode fazer login agora.';
            // regenerate token after successful action
            $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
        } else {
            $error = 'Erro ao cadastrar: ' . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Viagens</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include('includes/header.php'); ?>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h2>Cadastro</h2>
            <?php if($error): ?><div class="error-message"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <?php if($success): ?><div class="success-message"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
            <form method="POST" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <label for="nome">Nome</label>
                <input id="nome" type="text" name="nome" required>

                <label for="email">Email</label>
                <input id="email" type="email" name="email" required>

                <label for="senha">Senha</label>
                <input id="senha" type="password" name="senha" required>

                <div class="auth-actions">
                    <button type="button" class="auth-back" onclick="history.back()">Voltar</button>
                    <button type="submit" class="auth-submit">Cadastrar</button>
                </div>
            </form>
            <p style="margin-top:12px; text-align:center">Já tem conta? <a href="login.php">Entrar</a></p>
        </div>
    </div>
    <script src="js/auth_validation.js" defer></script>
</body>
</html>
