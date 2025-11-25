<?php
session_start();
include('includes/conexao.php');

// Garantir que a tabela de tentativas exista — evita erro caso o SQL não tenha sido importado
$createAttempts = "CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    email VARCHAR(255),
    attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    success TINYINT(1) NOT NULL DEFAULT 0,
    INDEX (ip),
    INDEX (email),
    INDEX (attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
try {
    $con->query($createAttempts);
} catch (Exception $e) {
    // Em caso de falha, não interromper — apenas continue sem bloqueio
}

$error = '';
$success = '';

// Ensure CSRF token exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

// Lockout configuration
$MAX_ATTEMPTS = 5;
$WINDOW_MINUTES = 15; // minutes

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // CSRF validation
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Solicitação inválida. Tente novamente.';
    } else {
        $email = trim($_POST['email']);
        $senha = $_POST['senha'];
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        // Check recent failed attempts by IP
        $q = "SELECT COUNT(*) as fails FROM login_attempts WHERE ip=? AND attempted_at > DATE_SUB(NOW(), INTERVAL $WINDOW_MINUTES MINUTE) AND success=0";
        if ($stmt = $con->prepare($q)) {
            $stmt->bind_param('s', $ip);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $fails_ip = intval($row['fails'] ?? 0);
            $stmt->close();
        } else {
            $fails_ip = 0;
        }

        // Also check attempts by email (if provided)
        $fails_email = 0;
        if ($email !== '') {
            $q2 = "SELECT COUNT(*) as fails FROM login_attempts WHERE email=? AND attempted_at > DATE_SUB(NOW(), INTERVAL $WINDOW_MINUTES MINUTE) AND success=0";
            if ($stmt2 = $con->prepare($q2)) {
                $stmt2->bind_param('s', $email);
                $stmt2->execute();
                $res2 = $stmt2->get_result();
                $row2 = $res2->fetch_assoc();
                $fails_email = intval($row2['fails'] ?? 0);
                $stmt2->close();
            }
        }

        if ($fails_ip >= $MAX_ATTEMPTS || $fails_email >= $MAX_ATTEMPTS) {
            $error = 'Muitas tentativas falhadas. Tente novamente em alguns minutos.';
        } else {
            // Proceed with authentication
            $sql = "SELECT * FROM usuarios WHERE email=?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            $login_success = 0;
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (password_verify($senha, $user['senha'])) {
                    $_SESSION['nome'] = $user['nome'];
                    // regenerate CSRF token on successful login
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
                    $login_success = 1;
                    // record successful attempt
                    if ($ins = $con->prepare("INSERT INTO login_attempts (ip, email, attempted_at, success) VALUES (?, ?, NOW(), ?)")) {
                        $ins->bind_param('ssi', $ip, $email, $login_success);
                        $ins->execute();
                        $ins->close();
                    }
                    header("Location: index.php");
                    exit;
                } else {
                    $error = 'Senha incorreta.';
                }
            } else {
                $error = 'Usuário não encontrado.';
            }

            // record failed attempt
            if (!$login_success) {
                if ($ins2 = $con->prepare("INSERT INTO login_attempts (ip, email, attempted_at, success) VALUES (?, ?, NOW(), 0)")) {
                    $ins2->bind_param('ss', $ip, $email);
                    $ins2->execute();
                    $ins2->close();
                }
            }
            if(isset($stmt) && $stmt) $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Viagens</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include('includes/header.php'); ?>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h2>Login</h2>
            <?php if($error): ?><div class="error-message"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <?php if($success): ?><div class="success-message"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
            <form method="POST" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required>

                <label for="senha">Senha</label>
                <input id="senha" type="password" name="senha" required>

                <div class="auth-actions">
                    <button type="button" class="auth-back" onclick="history.back()">Voltar</button>
                    <button type="submit" class="auth-submit">Entrar</button>
                </div>
            </form>
            <p style="margin-top:12px; text-align:center">Não tem uma conta? <a href="cadastro.php">Criar conta</a></p>
        </div>
    </div>
    <script src="js/auth_validation.js" defer></script>
</body>
</html>
