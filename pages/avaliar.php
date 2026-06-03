<?php
// ============================================================
// pages/avaliar.php - Avaliar um usuário após aula
// HU-8: Avaliar Usuários
// ============================================================
require_once __DIR__ . '/../includes/auth.php';
requerLogin();

$meuId = $_SESSION['usuario_id'];

// Valida ID do avaliado
$idAvaliado = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idAvaliado || $idAvaliado === $meuId) {
    header('Location: ' . SITE_URL . '/pages/dashboard.php');
    exit;
}

// Busca dados do usuário avaliado
$stmt = $pdo->prepare('SELECT id, nome, habilidades FROM usuarios WHERE id = ? LIMIT 1');
$stmt->execute([$idAvaliado]);
$avaliado = $stmt->fetch();

if (!$avaliado) {
    header('Location: ' . SITE_URL . '/busca.php');
    exit;
}

$erro    = '';
$sucesso = '';

// ── Processar avaliação ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nota      = filter_input(INPUT_POST, 'nota',      FILTER_VALIDATE_INT);
    $comentario = trim($_POST['comentario'] ?? '');

    if (!$nota || $nota < 1 || $nota > 5) {
        $erro = 'Selecione uma nota de 1 a 5.';
    } else {
        // Verifica se já avaliou este usuário
        $stmtCheck = $pdo->prepare(
            'SELECT id FROM avaliacoes WHERE id_avaliador = ? AND id_avaliado = ? LIMIT 1'
        );
        $stmtCheck->execute([$meuId, $idAvaliado]);

        if ($stmtCheck->fetch()) {
            // Atualiza avaliação existente
            $stmtUp = $pdo->prepare(
                'UPDATE avaliacoes SET nota = ?, comentario = ? WHERE id_avaliador = ? AND id_avaliado = ?'
            );
            $stmtUp->execute([$nota, $comentario, $meuId, $idAvaliado]);
            $sucesso = 'Sua avaliação foi atualizada com sucesso!';
        } else {
            // Insere nova avaliação
            $stmtIns = $pdo->prepare(
                'INSERT INTO avaliacoes (id_avaliador, id_avaliado, nota, comentario) VALUES (?, ?, ?, ?)'
            );
            $stmtIns->execute([$meuId, $idAvaliado, $nota, $comentario]);
            $sucesso = 'Avaliação enviada com sucesso! Obrigado pelo feedback.';
        }

        if ($sucesso) {
            $_SESSION['flash_sucesso'] = $sucesso;
            header('Location: ' . SITE_URL . '/pages/perfil_publico.php?id=' . $idAvaliado);
            exit;
        }
    }
}

// Busca avaliação anterior (se existir)
$stmtAnterior = $pdo->prepare(
    'SELECT nota, comentario FROM avaliacoes WHERE id_avaliador = ? AND id_avaliado = ? LIMIT 1'
);
$stmtAnterior->execute([$meuId, $idAvaliado]);
$avaliacaoAnterior = $stmtAnterior->fetch();

$primeiroNome = explode(' ', $avaliado['nome'])[0];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avaliar <?= h($primeiroNome) ?> — SkillSwap</title>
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
            <a href="<?= SITE_URL ?>/pages/perfil_publico.php?id=<?= $idAvaliado ?>"
               class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Voltar ao perfil
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <!-- Cabeçalho -->
            <div class="text-center mb-4">
                <div class="avatar-circle-xl mx-auto mb-3 d-flex align-items-center justify-content-center">
                    <span class="display-4 fw-bold text-purple">
                        <?= strtoupper(mb_substr($avaliado['nome'], 0, 1)) ?>
                    </span>
                </div>
                <h3 class="fw-bold mb-1">Avaliar <?= h($primeiroNome) ?></h3>
                <p class="text-muted">Como foi a sua experiência de aprendizado?</p>
            </div>

            <!-- Alertas -->
            <?php if ($erro): ?>
                <div class="alert-skillswap error mb-4">
                    <i class="bi bi-exclamation-circle me-2"></i><?= h($erro) ?>
                </div>
            <?php endif; ?>

            <?php if ($avaliacaoAnterior): ?>
                <div class="alert-skillswap info mb-4">
                    <i class="bi bi-info-circle me-2"></i>
                    Você já avaliou este usuário. Preencha o formulário para atualizar sua avaliação.
                </div>
            <?php endif; ?>

            <!-- Formulário -->
            <div class="card-skillswap p-4">
                <form method="POST" action="" id="formAvaliar">

                    <!-- Estrelas interativas -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold mb-3">
                            <i class="bi bi-star-fill text-warning me-1"></i>Sua nota
                        </label>
                        <div class="star-rating d-flex gap-2 justify-content-center mb-2" id="starRating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <button type="button"
                                        class="star-btn <?= ($avaliacaoAnterior && $avaliacaoAnterior['nota'] >= $i) ? 'active' : '' ?>"
                                        data-valor="<?= $i ?>"
                                        title="<?= $i ?> estrela<?= $i > 1 ? 's' : '' ?>">
                                    <i class="bi bi-star<?= ($avaliacaoAnterior && $avaliacaoAnterior['nota'] >= $i) ? '-fill' : '' ?>"></i>
                                </button>
                            <?php endfor; ?>
                        </div>
                        <input type="hidden" name="nota" id="notaInput"
                               value="<?= $avaliacaoAnterior ? $avaliacaoAnterior['nota'] : '' ?>">
                        <p class="text-center text-muted small" id="notaTexto">
                            <?php
                            if ($avaliacaoAnterior) {
                                $labels = ['', 'Ruim', 'Regular', 'Bom', 'Muito bom', 'Excelente!'];
                                echo $labels[$avaliacaoAnterior['nota']];
                            } else {
                                echo 'Clique nas estrelas para avaliar';
                            }
                            ?>
                        </p>
                    </div>

                    <!-- Comentário -->
                    <div class="mb-4">
                        <label for="comentario" class="form-label fw-semibold">
                            <i class="bi bi-chat-text me-1"></i>Comentário
                            <span class="text-muted fw-normal">(opcional)</span>
                        </label>
                        <textarea class="form-control input-skillswap"
                                  id="comentario" name="comentario"
                                  rows="4"
                                  maxlength="500"
                                  placeholder="Conte como foi sua experiência, o que aprendeu, se recomendaria..."
                        ><?= h($avaliacaoAnterior['comentario'] ?? '') ?></textarea>
                        <div class="d-flex justify-content-end mt-1">
                            <span class="text-muted small" id="charCount">0 / 500</span>
                        </div>
                    </div>

                    <!-- Botões -->
                    <div class="d-flex gap-3">
                        <a href="<?= SITE_URL ?>/pages/perfil_publico.php?id=<?= $idAvaliado ?>"
                           class="btn btn-outline-secondary flex-fill">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-purple flex-fill" id="btnSubmit" disabled>
                            <i class="bi bi-send me-2"></i>
                            <?= $avaliacaoAnterior ? 'Atualizar avaliação' : 'Enviar avaliação' ?>
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<style>
.avatar-circle-xl {
    width: 96px; height: 96px;
    background: var(--purple-dim);
    border-radius: 50%;
    border: 2px solid var(--purple);
}
.star-btn {
    background: none; border: none; cursor: pointer;
    font-size: 2.5rem; color: var(--text-dim);
    transition: transform .15s ease, color .15s ease;
    padding: 0 4px; line-height: 1;
}
.star-btn:hover, .star-btn.active { color: #FFC107; transform: scale(1.15); }
.star-btn i { pointer-events: none; }
.btn-purple {
    background: var(--purple); color: #fff; border: none;
    padding: .6rem 1.4rem; border-radius: var(--radius-pill);
    font-weight: 600; transition: var(--transition);
}
.btn-purple:hover:not(:disabled) { background: var(--purple-light); color: #fff; }
.btn-purple:disabled { opacity: .45; cursor: not-allowed; }
.alert-skillswap.error {
    background: rgba(220,53,69,.1); border: 1px solid #dc3545;
    color: #dc3545; border-radius: var(--radius-sm); padding: .75rem 1rem; font-size: .875rem;
}
.alert-skillswap.info {
    background: rgba(124,92,252,.1); border: 1px solid var(--purple);
    color: var(--purple-light); border-radius: var(--radius-sm); padding: .75rem 1rem; font-size: .875rem;
}
</style>

<script>
const stars      = document.querySelectorAll('.star-btn');
const notaInput  = document.getElementById('notaInput');
const notaTexto  = document.getElementById('notaTexto');
const btnSubmit  = document.getElementById('btnSubmit');
const comentario = document.getElementById('comentario');
const charCount  = document.getElementById('charCount');
const labels     = ['', 'Ruim', 'Regular', 'Bom', 'Muito bom', 'Excelente!'];

// Estado inicial (se houver avaliação anterior)
if (notaInput.value) btnSubmit.disabled = false;

// Atualiza ícones de estrela
function setEstrelas(valor) {
    stars.forEach((btn, idx) => {
        const icon = btn.querySelector('i');
        if (idx < valor) {
            btn.classList.add('active');
            icon.className = 'bi bi-star-fill';
        } else {
            btn.classList.remove('active');
            icon.className = 'bi bi-star';
        }
    });
}

// Hover
stars.forEach(btn => {
    btn.addEventListener('mouseenter', () => setEstrelas(+btn.dataset.valor));
    btn.addEventListener('mouseleave', () => setEstrelas(+notaInput.value || 0));
    btn.addEventListener('click', () => {
        const v = +btn.dataset.valor;
        notaInput.value = v;
        notaTexto.textContent = labels[v];
        setEstrelas(v);
        btnSubmit.disabled = false;
    });
});

// Contador de caracteres
comentario.addEventListener('input', () => {
    charCount.textContent = `${comentario.value.length} / 500`;
});
charCount.textContent = `${comentario.value.length} / 500`;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
