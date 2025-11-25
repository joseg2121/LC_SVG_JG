<?php
session_start();

// Limpar variáveis de sessão admin
if(isset($_SESSION['admin_logged'])) {
    unset($_SESSION['admin_logged']);
}
if(isset($_SESSION['admin_login_time'])) {
    unset($_SESSION['admin_login_time']);
}

// Redirecionar para home
header('Location: index.php');
exit;
?>
