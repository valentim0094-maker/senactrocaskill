<?php
// ============================================================
// pages/dashboard.php - Dashboard (área protegida)
// ============================================================
require_once __DIR__ . '/../includes/auth.php';
requerLogin();

$user = usuarioLogado();

// Contadores do usuário
$stmtAg = $pdo->prepare(
    "SELECT COUNT(*) FROM agendamentos
     WHERE id_usuario_origem = ? OR id_usuario_destino = ?"
);
$stmtAg->execute([$user['id'], $user['id']]);
$totalAgend = $stmtAg->fetchColumn();

$stmtAv = $pdo->prepare("SELECT COUNT(*), COALESCE(AVG(nota),0) FROM avaliacoes WHERE id_avaliado = ?");
$stmtAv->execute([$user['id']]);
[$totalAval, $mediaAval] = $stmtAv->fetch(PDO::FETCH_NUM);

// Últimos agendamentos
$stmtUlt = $pdo->prepare(
    "SELECT ag.*, u.nome AS nome_parceiro
     FROM agendamentos ag
     JOIN usuarios u ON u.id = IF(ag.id_usuario_origem = ?, ag.id_usuario_destino, ag.id_usuario_origem)
     WHERE ag.id_usuario_origem = ? OR ag.id_usuario_destino = ?
     ORDER BY ag.data_criacao DESC
     LIMIT 5"
);
$stmtUlt->execute([$user['id'], $user['id'], $user['id']]);
$ultimosAg = $stmtUlt->fetchAll();

// Últimas avaliações recebidas
$stmtUltAv = $pdo->prepare(
    "SELECT av.*, u.nome AS avaliador_nome
     FROM avaliacoes av
     JOIN usuarios u ON u.id = av.id_avaliador
     WHERE av.id_avaliado = ?
     ORDER BY av.data_criacao DESC
     LIMIT 3"
);
$stmtUltAv->execute([$user['id']]);
$ultimasAv = $stmtUltAv->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SkillSwap</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-skillswap">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">
        <a href="../index.php" class="navbar-brand-logo">Skill<span>Swap</span></a>
        <div class="d-flex align-items-center gap-3">
            <a href="../busca.php" class="nav-link-custom d-none d-md-inline">🔍 Buscar</a>
            <span style="color:var(--text-muted);font-size:.85rem;">
                Olá, <strong style="color:var(--white);"><?= h($user['nome']) ?></strong>
            </span>
            <a href="../logout.php" class="btn-outline-custom" style="padding:.4rem .9rem;font-size:.82rem;">Sair</a>
        </div>
    </div>
</nav>

<!-- LAYOUT PRINCIPAL -->
<div class="d-flex">

    <!-- Sidebar -->
    <aside class="sidebar d-none d-lg-flex flex-column">
        <div style="padding:.5rem .85rem;margin-bottom:1rem;">
            <div class="user-avatar" style="width:40px;height:40px;font-size:1rem;display:inline-flex;">
                <?= mb_strtoupper(mb_substr($user['nome'], 0, 1)) ?>
            </div>
            <div style="display:inline-block;vertical-align:middle;margin-left:.75rem;">
                <div style="font-weight:600;font-size:.875rem;color:var(--white);"><?= h($user['nome']) ?></div>
                <div style="font-size:.72rem;color:var(--text-muted);">💎 <?= $user['creditos'] ?> créditos</div>
            </div>
        </div>

        <div class="sidebar-section">Menu</div>
        <a href="dashboard.php" class="sidebar-link active">📊 Dashboard</a>
        <a href="perfil.php"    class="sidebar-link">👤 Meu Perfil</a>
        <a href="agendar.php"   class="sidebar-link">📅 Agendar</a>
        <a href="../busca.php"  class="sidebar-link">🔍 Buscar</a>

        <div class="sidebar-section">Conta</div>
        <a href="../logout.php" class="sidebar-link" style="color:#FCA5A5 !important;">🚪 Sair</a>
    </aside>

    <!-- Conteúdo -->
    <main style="flex:1;padding:2rem;min-width:0;">

        <!-- Header -->
        <div style="margin-bottom:2rem;">
            <h1 style="font-size:1.6rem;font-weight:700;color:var(--white);letter-spacing:-.02em;">
                Bom dia, <?= h(explode(' ', $user['nome'])[0]) ?> 👋
            </h1>
            <p style="color:var(--text-muted);font-size:.875rem;">Aqui está um resumo da sua conta.</p>
        </div>

        <!-- Stats cards -->
        <div class="row g-3 mb-4">

            <div class="col-sm-6 col-xl-3">
                <div class="dash-card">
                    <div class="dash-card-icon" style="background:var(--purple-dim);">💎</div>
                    <div class="dash-stat"><?= $user['creditos'] ?></div>
                    <div class="dash-stat-label">Créditos disponíveis</div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="dash-card">
                    <div class="dash-card-icon" style="background:var(--orange-dim);">📅</div>
                    <div class="dash-stat"><?= $totalAgend ?></div>
                    <div class="dash-stat-label">Agendamentos</div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="dash-card">
                    <div class="dash-card-icon" style="background:rgba(245,158,11,0.15);">⭐</div>
                    <div class="dash-stat"><?= number_format($mediaAval, 1) ?></div>
                    <div class="dash-stat-label">Nota média (<?= $totalAval ?> avaliações)</div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="dash-card">
                    <div class="dash-card-icon" style="background:rgba(34,197,94,0.12);">🎯</div>
                    <div class="dash-stat">
                        <?= count(array_filter(array_map('trim', explode(',', $user['habilidades'] ?? '')))) ?>
                    </div>
                    <div class="dash-stat-label">Habilidades cadastradas</div>
                </div>
            </div>

        </div>

        <!-- Ações rápidas -->
        <div class="dash-card mb-4">
            <h2 style="font-size:1rem;font-weight:700;color:var(--white);margin-bottom:1rem;">Ações rápidas</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="../busca.php" class="btn-primary-custom" style="font-size:.85rem;">🔍 Buscar habilidade</a>
                <a href="agendar.php"  class="btn-outline-custom" style="font-size:.85rem;">📅 Novo agendamento</a>
                <a href="perfil.php"   class="btn-outline-custom" style="font-size:.85rem;">✏️ Editar perfil</a>
            </div>
        </div>

        <div class="row g-4">

            <!-- Últimos agendamentos -->
            <div class="col-lg-7">
                <div class="dash-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 style="font-size:1rem;font-weight:700;color:var(--white);margin:0;">Últimos agendamentos</h2>
                        <a href="agendar.php" style="font-size:.78rem;color:var(--purple-light);text-decoration:none;">Ver todos →</a>
                    </div>

                    <?php if (empty($ultimosAg)): ?>
                        <div style="color:var(--text-muted);font-size:.875rem;padding:1rem 0;text-align:center;">
                            Nenhum agendamento ainda.
                            <a href="../busca.php" style="color:var(--purple-light);">Buscar pessoas</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($ultimosAg as $ag): ?>
                            <div class="schedule-row">
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:600;font-size:.875rem;color:var(--white);">
                                        <?= h($ag['habilidade']) ?>
                                    </div>
                                    <div style="font-size:.78rem;color:var(--text-muted);">
                                        com <?= h($ag['nome_parceiro']) ?> ·
                                        <?= date('d/m/Y H:i', strtotime($ag['data_agendamento'])) ?>
                                    </div>
                                </div>
                                <span class="badge-status badge-<?= $ag['status'] ?>">
                                    <?= ucfirst($ag['status']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Avaliações recebidas -->
            <div class="col-lg-5">
                <div class="dash-card">
                    <h2 style="font-size:1rem;font-weight:700;color:var(--white);margin-bottom:1rem;">
                        Avaliações recebidas
                    </h2>

                    <?php if (empty($ultimasAv)): ?>
                        <div style="color:var(--text-muted);font-size:.875rem;text-align:center;padding:1rem 0;">
                            Nenhuma avaliação ainda.
                        </div>
                    <?php else: ?>
                        <?php foreach ($ultimasAv as $av): ?>
                            <div style="border-bottom:1px solid var(--border);padding:.85rem 0;">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="user-avatar" style="width:28px;height:28px;font-size:.72rem;">
                                        <?= mb_strtoupper(mb_substr($av['avaliador_nome'], 0, 1)) ?>
                                    </div>
                                    <strong style="font-size:.85rem;color:var(--white);"><?= h($av['avaliador_nome']) ?></strong>
                                    <span class="stars" style="font-size:.8rem;margin-left:auto;">
                                        <?= str_repeat('★', (int)$av['nota']) ?><?= str_repeat('☆', 5 - (int)$av['nota']) ?>
                                    </span>
                                </div>
                                <?php if ($av['comentario']): ?>
                                    <p style="font-size:.8rem;color:var(--text-muted);margin:0;padding-left:36px;">
                                        "<?= h($av['comentario']) ?>"
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- /row -->

        <!-- Minhas habilidades -->
        <div class="dash-card mt-4">
            <h2 style="font-size:1rem;font-weight:700;color:var(--white);margin-bottom:1rem;">Minhas habilidades</h2>
            <div class="d-flex flex-wrap gap-2">
                <?php
                $habs = array_filter(array_map('trim', explode(',', $user['habilidades'] ?? '')));
                if ($habs):
                    foreach ($habs as $i => $hab):
                ?>
                    <span class="skill-chip <?= ($i % 2 === 0) ? '' : 'skill-chip-orange' ?>">
                        <?= h($hab) ?>
                    </span>
                <?php
                    endforeach;
                else:
                ?>
                    <span style="color:var(--text-muted);font-size:.875rem;">
                        Nenhuma habilidade cadastrada.
                        <a href="perfil.php" style="color:var(--purple-light);">Adicionar agora</a>
                    </span>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
