<?php
// ============================================================
// busca.php - Busca de usuários por habilidade (pública)
// ============================================================
require_once __DIR__ . '/includes/auth.php';

$usuarioLogado = usuarioLogado();
$q = trim($_GET['q'] ?? '');
$usuarios = [];

// Busca com prepared statement — sem SQL injection
if ($q !== '') {
    $stmt = $pdo->prepare(
        "SELECT u.*, COALESCE(AVG(a.nota),0) AS media_nota, COUNT(a.id) AS total_aval
         FROM usuarios u
         LEFT JOIN avaliacoes a ON a.id_avaliado = u.id
         WHERE u.habilidades LIKE ? AND u.id != ?
         GROUP BY u.id
         ORDER BY media_nota DESC
         LIMIT 30"
    );
    $stmt->execute(['%' . $q . '%', $_SESSION['usuario_id'] ?? 0]);
    $usuarios = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar habilidades — SkillSwap</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-skillswap">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="index.php" class="navbar-brand-logo">Skill<span>Swap</span></a>
        <div class="d-flex align-items-center gap-2">
            <?php if ($usuarioLogado): ?>
                <a href="pages/dashboard.php" class="nav-link-custom">Dashboard</a>
                <a href="logout.php" class="btn-outline-custom" style="padding:.45rem 1rem;">Sair</a>
            <?php else: ?>
                <a href="login.php"    class="nav-link-custom">Entrar</a>
                <a href="cadastro.php" class="btn-primary-custom">Cadastrar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container py-5">

    <!-- Busca -->
    <div class="text-center mb-5">
        <h1 style="font-size:2.2rem;font-weight:700;color:var(--white);letter-spacing:-.02em;margin-bottom:.5rem;">
            Encontre quem sabe o que você precisa
        </h1>
        <p style="color:var(--text-muted);margin-bottom:2rem;">
            Busque por habilidade e conecte-se com usuários da plataforma.
        </p>

        <div style="max-width:520px;margin:0 auto;position:relative;">
            <input
                type="text"
                id="busca-habilidade"
                class="form-control-custom"
                placeholder="Python, Design, Inglês, Excel..."
                value="<?= h($q) ?>"
                style="padding-right:3.5rem;font-size:1rem;"
            >
            <a href="busca.php?q=<?= urlencode($q) ?>"
               style="position:absolute;right:.6rem;top:50%;transform:translateY(-50%);
                      background:var(--purple);border:none;border-radius:var(--radius-sm);
                      padding:.4rem .75rem;color:#fff;text-decoration:none;font-size:.85rem;">
                🔍
            </a>
        </div>
    </div>

    <!-- Habilidades populares -->
    <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
        <?php
        $tags = ['Python','Design','Inglês','Excel','Marketing','JavaScript','Edição de Vídeo','Fotografia','Redação','Gestão'];
        foreach ($tags as $tag):
        ?>
            <a href="busca.php?q=<?= urlencode($tag) ?>"
               class="skill-chip <?= ($q === $tag) ? 'skill-chip-orange' : '' ?>"
               style="text-decoration:none;font-size:.82rem;padding:.35rem .9rem;">
                <?= h($tag) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Resultados -->
    <?php if ($q !== ''): ?>
        <div style="margin-bottom:1.5rem;">
            <h2 style="font-size:1.1rem;font-weight:700;color:var(--white);">
                <?= count($usuarios) ?> resultado<?= count($usuarios) !== 1 ? 's' : '' ?> para
                "<span style="color:var(--purple-light);"><?= h($q) ?></span>"
            </h2>
        </div>

        <?php if (empty($usuarios)): ?>
            <div class="dash-card text-center py-5">
                <div style="font-size:2.5rem;margin-bottom:1rem;">🔍</div>
                <div style="color:var(--text-muted);">Nenhum usuário encontrado para esta habilidade.</div>
                <a href="busca.php" class="btn-outline-custom mt-3" style="font-size:.85rem;">Ver todas as habilidades</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($usuarios as $u): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="user-card">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="user-avatar">
                                    <?= mb_strtoupper(mb_substr($u['nome'], 0, 1)) ?>
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <a href="pages/perfil_publico.php?id=<?= $u['id'] ?>"
                                    style="color:var(--white);text-decoration:none;">
                                    <div class="user-name"><?= h($u['nome']) ?></div>
                                    </a>
                                    <div class="user-bio">
                                        <?= h(mb_substr($u['bio'] ?? 'Usuário SkillSwap', 0, 80)) ?>
                                    </div>
                                </div>
                                <div style="text-align:right;flex-shrink:0;">
                                    <div class="stars">
                                        <?= str_repeat('★', (int)round($u['media_nota'])) ?>
                                        <?= str_repeat('☆', 5 - (int)round($u['media_nota'])) ?>
                                    </div>
                                    <div style="font-size:.72rem;color:var(--text-dim);">
                                        <?= $u['total_aval'] ?> avaliação<?= $u['total_aval'] !== '1' ? 'ões' : '' ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Habilidades em chips -->
                            <div class="d-flex flex-wrap gap-1 mb-3">
                                <?php
                                $habs = array_filter(array_map('trim', explode(',', $u['habilidades'] ?? '')));
                                foreach (array_slice($habs, 0, 4) as $hab):
                                    $destaque = (stripos($hab, $q) !== false);
                                ?>
                                    <span class="skill-chip <?= $destaque ? 'skill-chip-orange' : '' ?>" style="font-size:.72rem;">
                                        <?= h($hab) ?>
                                    </span>
                                <?php endforeach; ?>
                                <?php if (count($habs) > 4): ?>
                                    <span style="font-size:.72rem;color:var(--text-muted);align-self:center;">+<?= count($habs) - 4 ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex align-items-center justify-content-between">
                                <span style="font-size:.78rem;color:var(--text-muted);">
                                    💎 <?= $u['creditos'] ?> créditos
                                </span>
                                <?php if ($usuarioLogado): ?>
                                    <a href="pages/agendar.php?destino=<?= $u['id'] ?>"
                                       class="btn-primary-custom" style="font-size:.8rem;padding:.4rem .9rem;">
                                        Solicitar troca →
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn-outline-custom" style="font-size:.8rem;padding:.4rem .9rem;">
                                        Entrar para trocar
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- Estado inicial -->
        <div class="text-center py-4" style="color:var(--text-muted);">
            <div style="font-size:3rem;margin-bottom:1rem;">✨</div>
            <p>Digite uma habilidade acima para encontrar pessoas que podem te ajudar.</p>
        </div>
    <?php endif; ?>

</div>

<footer class="footer">
    <div class="container">© <?= date('Y') ?> SkillSwap</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
