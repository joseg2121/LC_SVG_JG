<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - Lucas CS & Jose Gabriel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include('includes/header.php'); ?>

<main style="max-width:1000px;margin:40px auto;padding:0 20px;">
    <section class="companies-section" style="padding:30px;">
        <h3>Sobre os Desenvolvedores</h3>
        <p style="color:#666; margin-bottom:20px;">Somos Lucas CS e Jose Gabriel — desenvolvedores apaixonados por criar experiências digitais confiáveis e elegantes para o setor de viagens. Juntos unimos expertise em PHP, MySQL, HTML/CSS e JavaScript para construir este portal.</p>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
            <div class="company-card" style="cursor:default;">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:10px;">
                    <div style="width:84px;height:56px;border-radius:8px;background:#eef2ff;display:flex;align-items:center;justify-content:center;font-weight:700;color:#374151;">LC</div>
                    <div>
                        <h4>Lucas CS</h4>
                        <div style="color:#6b7280;font-weight:600;">Full-stack Developer</div>
                    </div>
                </div>
                <p style="color:#666;">Lucas é responsável pela arquitetura do sistema, integração com bancos de dados MySQL e implementação de recursos de segurança e backend. Tem experiência em automação, otimização de consultas e UX orientado a desempenho.</p>
                <p style="margin-top:12px;color:#444;"><strong>Skills:</strong> PHP, MySQL, JavaScript, CSS, Segurança Web, DevOps básico</p>
            </div>

            <div class="company-card" style="cursor:default;">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:10px;">
                    <div style="width:84px;height:56px;border-radius:8px;background:#fff0f6;display:flex;align-items:center;justify-content:center;font-weight:700;color:#374151;">JG</div>
                    <div>
                        <h4>Jose Gabriel</h4>
                        <div style="color:#6b7280;font-weight:600;">Frontend & UX Engineer</div>
                    </div>
                </div>
                <p style="color:#666;">Jose Gabriel foca na experiência do usuário, design responsivo e interações modernas. Contribui com animações, acessibilidade e interface mobile-first para garantir que o portal seja agradável e intuitivo.</p>
                <p style="margin-top:12px;color:#444;"><strong>Skills:</strong> HTML, CSS, JavaScript, Acessibilidade, Design Responsivo, Performance Frontend</p>
            </div>
        </div>

        <section style="margin-top:28px;">
            <h4>Nossa Visão</h4>
            <p style="color:#666;">Criar um portal que conecte viajantes às melhores ofertas com transparência e segurança. Priorizamos experiência do usuário, desempenho e praticidade — tudo construído com tecnologias simples e testadas.</p>
            <h4 style="margin-top:18px;">Contato</h4>
            <p style="color:#666;">Para parcerias e dúvidas técnicas, envie um email para <a href="mailto:contato@seudominio.com">contato@seudominio.com</a> ou use os canais profissionais vinculados aos perfis dos desenvolvedores.</p>
        </section>
    </section>
</main>

<footer>
    <p>&copy; <?php echo date('Y'); ?> Lucas CS & Jose Gabriel — Todos os direitos reservados.</p>
</footer>

</body>
</html>
