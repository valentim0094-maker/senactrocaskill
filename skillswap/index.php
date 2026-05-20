<?php
// ============================================================
// index.php - Landing Page
// ============================================================
require_once __DIR__ . '/includes/auth.php';

// Se já logado, vai pro dashboard
if (!empty($_SESSION['usuario_id'])) {
    header('Location: pages/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap — Troque habilidades, cresça junto</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar-skillswap">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="index.php" class="navbar-brand-logo">Skill<span>Swap</span></a>

        <div class="d-flex align-items-center gap-2">
            <a href="login.php"    class="nav-link-custom d-none d-md-inline">Entrar</a>
            <a href="cadastro.php" class="btn-primary-custom">Começar grátis</a>
        </div>
    </div>
</nav>

<!-- ===================== HERO ===================== -->
<section class="hero-section">
    <div class="hero-bg"></div>
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Texto -->
            <div class="col-lg-6 hero-content">
                <div class="hero-eyebrow">
                    <span class="hero-eyebrow-dot"></span>
                    Plataforma de troca de habilidades
                </div>

                <h1 class="hero-title">
                    Troque<br>
                    habilidades,<br>
                    <span class="highlight">cresça junto</span>
                </h1>

                <p class="hero-subtitle">
                    Conecte-se com pessoas talentosas, ensine o que sabe
                    e aprenda o que precisa — sem custo, com comunidade.
                </p>

                <div class="hero-cta">
                    <a href="cadastro.php" class="btn-orange-custom">
                        ✦ Começar grátis
                    </a>
                    <a href="busca.php" class="btn-outline-custom">
                        Explorar habilidades →
                    </a>
                </div>

                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-value">2.4k+</div>
                        <div class="hero-stat-label">Usuários ativos</div>
                    </div>
                    <div>
                        <div class="hero-stat-value">180+</div>
                        <div class="hero-stat-label">Habilidades</div>
                    </div>
                    <div>
                        <div class="hero-stat-value">98%</div>
                        <div class="hero-stat-label">Satisfação</div>
                    </div>
                </div>
            </div>

            <!-- Visual decorativo -->
            <div class="col-lg-6 d-none d-lg-block hero-visual">
                <div class="floating-card-main">
                    <!-- Header do card -->
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <div style="font-size:.7rem;color:var(--text-muted);font-weight:600;letter-spacing:.08em;text-transform:uppercase;">Match do dia</div>
                            <div style="font-weight:700;color:var(--white);margin-top:.1rem;">Ana Souza</div>
                        </div>
                        <div class="avatar-stack">
                            <div class="av av-1">A</div>
                            <div class="av av-2">B</div>
                            <div class="av av-3">C</div>
                            <div class="av av-4">+5</div>
                        </div>
                    </div>

                    <!-- Skills chips -->
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="skill-chip">🎨 Figma</span>
                        <span class="skill-chip">✏️ UI Design</span>
                        <span class="skill-chip-orange skill-chip">🐍 Python</span>
                        <span class="skill-chip">📊 Excel</span>
                        <span class="skill-chip-orange skill-chip">🗣️ Inglês</span>
                    </div>

                    <!-- Progress bar de créditos -->
                    <div style="margin-bottom:1.25rem;">
                        <div class="d-flex justify-content-between" style="font-size:.75rem;color:var(--text-muted);margin-bottom:.4rem;">
                            <span>Créditos disponíveis</span>
                            <span style="color:var(--purple-light);font-weight:600;">24 pts</span>
                        </div>
                        <div style="height:6px;background:var(--bg-input);border-radius:3px;overflow:hidden;">
                            <div style="width:60%;height:100%;background:linear-gradient(90deg,var(--purple),var(--orange));border-radius:3px;"></div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <a href="cadastro.php" class="btn-primary-custom w-100 justify-content-center">
                        Solicitar troca →
                    </a>
                </div>

                <!-- Card flutuante superior direito -->
                <div class="floating-card" style="top:-30px;right:-20px;">
                    <div style="font-size:.7rem;color:var(--text-muted);margin-bottom:.3rem;">⭐ Avaliação média</div>
                    <div style="font-size:1.5rem;font-weight:700;color:var(--white);">4.9 <span style="font-size:.9rem;color:var(--text-muted);">/ 5</span></div>
                </div>

                <!-- Card flutuante inferior esquerdo -->
                <div class="floating-card" style="bottom:-20px;left:-10px;">
                    <div style="font-size:.7rem;color:var(--text-muted);margin-bottom:.3rem;">🔥 Trocas hoje</div>
                    <div style="font-size:1.4rem;font-weight:700;color:var(--orange);">+38</div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ===================== FEATURES ===================== -->
<section class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">Como funciona</div>
            <h2 class="section-title">Tudo que você precisa<br>para trocar habilidades</h2>
            <p class="section-subtitle">
                Uma plataforma simples e poderosa para conectar pessoas
                que querem aprender e ensinar.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <div class="feature-title">Perfil de habilidades</div>
                    <p class="feature-desc">Cadastre o que você sabe e o que quer aprender. Nosso sistema faz o match ideal.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <div class="feature-title">Busca inteligente</div>
                    <p class="feature-desc">Encontre pessoas com as habilidades que você precisa em segundos.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <div class="feature-title">Agendamento fácil</div>
                    <p class="feature-desc">Marque sessões de troca diretamente pela plataforma, com confirmação automática.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <div class="feature-title">Sistema de reputação</div>
                    <p class="feature-desc">Avalie e seja avaliado. Construa sua reputação e ganhe créditos.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== HOW IT WORKS ===================== -->
<section class="how-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">Passo a passo</div>
            <h2 class="section-title">Comece em 3 passos</h2>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="step-number">1</div>
                <div class="step-title">Crie seu perfil</div>
                <p class="step-desc">Cadastre-se gratuitamente e adicione suas habilidades e o que deseja aprender.</p>
            </div>
            <div class="col-md-4">
                <div class="step-number">2</div>
                <div class="step-title">Encontre pessoas</div>
                <p class="step-desc">Busque usuários com as habilidades que você precisa e faça propostas de troca.</p>
            </div>
            <div class="col-md-4">
                <div class="step-number">3</div>
                <div class="step-title">Troque e cresça</div>
                <p class="step-desc">Confirme o agendamento, realize a sessão e avalie sua experiência.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CTA FINAL ===================== -->
<section class="cta-section">
    <div class="container">
        <div class="cta-box">
            <div class="hero-eyebrow mx-auto mb-3" style="width:fit-content;">
                <span class="hero-eyebrow-dot"></span>
                Grátis para sempre
            </div>
            <h2 class="section-title mb-3">Pronto para trocar habilidades?</h2>
            <p style="color:var(--text-muted);margin-bottom:2rem;max-width:480px;margin-left:auto;margin-right:auto;">
                Junte-se a milhares de pessoas que já estão aprendendo e ensinando na maior plataforma de troca de habilidades do Brasil.
            </p>
            <a href="cadastro.php" class="btn-orange-custom">
                ✦ Criar conta grátis
            </a>
        </div>
    </div>
</section>

<!-- ===================== FOOTER ===================== -->
<footer class="footer">
    <div class="container">
        <div class="navbar-brand-logo d-inline-block mb-2" style="font-size:1.1rem;">Skill<span style="color:var(--purple);">Swap</span></div>
        <p>© <?= date('Y') ?> SkillSwap. Feito com ✨ para quem quer crescer.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
