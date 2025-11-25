<header>
    <div class="brand">
        <a href="/LCSVG/index.php" class="brand-link">
            <img src="/LCSVG/logotipo.png" alt="Logotipo da Empresa" class="site-logo">
            <h1>Portal de Viagens Premium</h1>
        </a>
    </div>
    <nav>
        <a href="/LCSVG/index.php">Início</a>
        <a href="/LCSVG/pesquisar.php">Pesquisar</a>
        <a href="/LCSVG/dicas.php">Dicas de Viagem</a>
        <a href="/LCSVG/sobre.php">Sobre</a>
    <a href="/LCSVG/admin_login.php" style="background: rgba(255,100,100,0.2); color: #ff6464;">Admin</a>
        <?php if(isset($_SESSION['nome'])): ?>
            <a href="/LCSVG/logout.php">Sair (<?php echo htmlspecialchars($_SESSION['nome']); ?>)</a>
        <?php else: ?>
            <a href="/LCSVG/login.php">Login</a>
            <a href="/LCSVG/cadastro.php">Cadastro</a>
        <?php endif; ?>
    </nav>
    <script src="/LCSVG/js/bg_slideshow.js" defer></script>
</header>
