<?php
// ============================================================
// pages/perfil_publico.php - Visualizar perfil de outro usuário
// HU-13: Visualizar Perfil de Outros Usuários
// ============================================================
require_once __DIR__ . '/../includes/auth.php';
requerLogin();

$meuId = $_SESSION['usuario_id'];

// Valida o ID passado na URL
$idPerfil = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idPerfil || $idPerfil === $meuId) {
    header('Location: ' . SITE_URL . '/pages/perfil.php');
    exit;
}

// Busca dados do usuário
$stmt = $pdo->prepare('SELECT id, nome, bio, habilidades, creditos, data_criacao FROM usuarios WHERE id = ? LIMIT 1');
$stmt->execute([$idPerfil]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header('Location: ' . SITE_URL . '/busca.php?msg=usuario_nao_encontrado');
    exit;
}

// Busca avaliações recebidas
$stmtAval = $pdo->prepare('
    SELECT a.nota, a.comentario, a.data_criacao, u.nome AS avaliador_nome
    FROM avaliacoes a
    JOIN usuarios u ON u.id = a.id_avaliador
    WHERE a.id_avaliado = ?
    ORDER BY a.data_criacao DESC
');
$stmtAval->execute([$idPerfil]);
$avaliacoes = $stmtAval->fetchAll();

// Calcula média
$mediaNotas = 0;
if (count($avaliacoes) > 0) {
    $soma = array_sum(array_column($avaliacoes, 'nota'));
    $mediaNotas = round($soma / count($avaliacoes), 1);
}

// Verifica se já existe agendamento entre os dois
$stmtAg = $pdo->prepare('
    SELECT COUNT(*) FROM agendamentos
    WHERE id_usuario_origem = ? AND id_usuario_destino = ?
    AND status IN (\'pendente\', \'confirmado\')
');
$stmtAg->execute([$meuId, $idPerfil]);
$jaAgendou = (bool) $stmtAg->fetchColumn();

// Habilidades como array
$habilidades = array_map('trim', explode(',', $usuario['habilidades'] ?? ''));
$habilidades = array_filter($habilidades);

// Estrelas HTML
function renderEstrelas(float $media, int $total): string {
    $html = '<div class="d-flex align-items-center gap-2">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($media)) {
            $html .= '<i class="bi bi-star-fill text-warning"></i>';
        } elseif ($i - $media < 1 && $i - $media > 0) {
            $html .= '<i class="bi bi-star-half text-warning"></i>';
        } else {
            $html .= '<i class="bi bi-star text-warning"></i>';
        }
    }
    $html .= '<span class="text-muted ms-1 small">(' . $total . ' ' . ($total === 1 ? 'avaliação' : 'avaliações') . ')</span>';
    $html .= '</div>';
    return $html;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($usuario['nome']) ?> — SkillSwap</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-skillswap">
    <div class="container">
        <a class="navbar-brand-logo" href="<?= SITE_URL ?>/pages/dashboard.php">
            Skill<span>Swap</span>
        </a>
        <div class="d-flex gap-2 ms-auto">
            <a href="<?= SITE_URL ?>/busca.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-search me-1"></i>Buscar
            </a>
            <a href="<?= SITE_URL ?>/pages/perfil.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-person me-1"></i>Meu Perfil
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row g-4">

        <!-- Coluna principal -->
        <div class="col-lg-8">

            <!-- Card de perfil -->
            <div class="card-skillswap p-4 mb-4">
                <div class="d-flex align-items-start gap-4 flex-wrap">
                    <!-- Avatar -->
                    <div class="avatar-circle-lg d-flex align-items-center justify-content-center flex-shrink-0">
                        <span class="display-5 fw-bold text-purple">
                            <?= strtoupper(mb_substr($usuario['nome'], 0, 1)) ?>
                        </span>
                    </div>

                    <!-- Dados -->
                    <div class="flex-grow-1">
                        <h2 class="fw-bold mb-1"><?= h($usuario['nome']) ?></h2>

                        <?php if ($mediaNotas > 0): ?>
                            <div class="mb-2">
                                <?= renderEstrelas($mediaNotas, count($avaliacoes)) ?>
                                <span class="badge-skillswap ms-1"><?= number_format($mediaNotas, 1) ?> / 5.0</span>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small mb-2">Sem avaliações ainda</p>
                        <?php endif; ?>

                        <p class="text-muted small mb-3">
                            <i class="bi bi-calendar3 me-1"></i>
                            Membro desde <?= date('M/Y', strtotime($usuario['data_criacao'])) ?>
                            &nbsp;·&nbsp;
                            <i class="bi bi-coin me-1"></i>
                            <?= $usuario['creditos'] ?> créditos
                        </p>

                        <?php if (!empty($usuario['bio'])): ?>
                            <p class="mb-0"><?= h($usuario['bio']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Habilidades -->
            <?php if (!empty($habilidades)): ?>
            <div class="card-skillswap p-4 mb-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-lightning-charge-fill text-purple me-2"></i>Habilidades que ensina
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($habilidades as $hab): ?>
                        <span class="skill-chip"><?= h($hab) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Avaliações -->
            <div class="card-skillswap p-4">
                <h5 class="fw-bold mb-4">
                    <i class="bi bi-chat-square-quote-fill text-purple me-2"></i>
                    Avaliações recebidas
                    <?php if (count($avaliacoes) > 0): ?>
                        <span class="badge bg-purple ms-2"><?= count($avaliacoes) ?></span>
                    <?php endif; ?>
                </h5>

                <?php if (empty($avaliacoes)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-chat-square display-4 d-block mb-2 opacity-25"></i>
                        Nenhuma avaliação ainda.
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($avaliacoes as $av): ?>
                            <div class="aval-card p-3 rounded-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="fw-semibold"><?= h($av['avaliador_nome']) ?></span>
                                    <span class="text-muted small">
                                        <?= date('d/m/Y', strtotime($av['data_criacao'])) ?>
                                    </span>
                                </div>
                                <div class="mb-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?= $i <= $av['nota'] ? '-fill' : '' ?> text-warning small"></i>
                                    <?php endfor; ?>
                                </div>
                                <?php if (!empty($av['comentario'])): ?>
                                    <p class="mb-0 text-muted"><?= h($av['comentario']) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- Coluna lateral -->
        <div class="col-lg-4">

            <!-- Ação: Agendar -->
            <div class="card-skillswap p-4 mb-4">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-calendar-check-fill text-purple me-2"></i>Agendar uma aula
                </h6>
                <?php if ($jaAgendou): ?>
                    <div class="alert-skillswap warning mb-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Você já tem um agendamento pendente ou confirmado com este usuário.
                    </div>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/pages/agendar.php?destino=<?= $idPerfil ?>"
                   class="btn btn-purple w-100 <?= $jaAgendou ? 'disabled' : '' ?>">
                    <i class="bi bi-calendar-plus me-2"></i>Solicitar aula
                </a>
            </div>

            <!-- Ação: Avaliar -->
            <div class="card-skillswap p-4">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-star-fill text-warning me-2"></i>Avaliar este professor
                </h6>
                <p class="text-muted small mb-3">Já aprendeu algo com <?= h(explode(' ', $usuario['nome'])[0]) ?>? Deixe sua avaliação!</p>
                <a href="<?= SITE_URL ?>/pages/avaliar.php?id=<?= $idPerfil ?>"
                   class="btn btn-outline-purple w-100">
                    <i class="bi bi-pencil-square me-2"></i>Escrever avaliação
                </a>
            </div>

        </div>
    </div>
</div>

<style>
.avatar-circle-lg {
    width: 80px; height: 80px;
    background: var(--purple-dim);
    border-radius: 50%;
    border: 2px solid var(--purple);
}
.bg-purple { background-color: var(--purple) !important; }
.btn-purple {
    background: var(--purple); color: #fff; border: none;
    padding: .55rem 1.2rem; border-radius: var(--radius-pill);
    font-weight: 600; transition: var(--transition);
}
.btn-purple:hover { background: var(--purple-light); color: #fff; }
.btn-purple.disabled { opacity: .5; pointer-events: none; }
.btn-outline-purple {
    border: 1.5px solid var(--purple); color: var(--purple);
    padding: .55rem 1.2rem; border-radius: var(--radius-pill);
    font-weight: 600; background: transparent; transition: var(--transition);
}
.btn-outline-purple:hover { background: var(--purple-dim); color: var(--purple); }
.aval-card { background: var(--bg-input); border: 1px solid var(--border); }
.alert-skillswap.warning {
    background: rgba(255,107,53,.1); border: 1px solid var(--orange);
    color: var(--orange); border-radius: var(--radius-sm); padding: .75rem 1rem;
    font-size: .875rem;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>