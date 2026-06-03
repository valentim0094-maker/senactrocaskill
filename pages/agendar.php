<?php
// ============================================================
// pages/agendar.php - Criar e listar agendamentos
// ============================================================
require_once __DIR__ . '/../includes/auth.php';
requerLogin();

$user  = usuarioLogado();
$erro  = '';
$sucesso = '';

// ---- Lista de usuários para o select ----
$stmtUsers = $pdo->prepare('SELECT id, nome, habilidades FROM usuarios WHERE id != ? ORDER BY nome');
$stmtUsers->execute([$user['id']]);
$todosUsuarios = $stmtUsers->fetchAll();

// Pré-seleciona usuário se veio de busca.php
$preDestino = (int)($_GET['destino'] ?? 0);

// ---- Novo agendamento ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'criar') {

    $idDestino       = (int)($_POST['id_usuario_destino'] ?? 0);
    $habilidade      = trim($_POST['habilidade']          ?? '');
    $mensagem        = trim($_POST['mensagem']            ?? '');
    $dataAgendamento = trim($_POST['data_agendamento']    ?? '');

    if (!$idDestino || !$habilidade || !$dataAgendamento) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif ($idDestino === $user['id']) {
        $erro = 'Você não pode agendar consigo mesmo.';
    } elseif (strtotime($dataAgendamento) <= time()) {
        $erro = 'Escolha uma data futura.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO agendamentos (id_usuario_origem, id_usuario_destino, habilidade, mensagem, data_agendamento)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$user['id'], $idDestino, $habilidade, $mensagem, $dataAgendamento]);
        $sucesso = 'Agendamento criado! Aguarde a confirmação.';
    }
}

// ---- Atualizar status ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'status') {
    $idAg  = (int)($_POST['id_ag']   ?? 0);
    $novoStatus = $_POST['novo_status'] ?? '';
    $statusValidos = ['confirmado','concluido','cancelado'];

    if ($idAg && in_array($novoStatus, $statusValidos)) {
        // Só o destino pode confirmar/cancelar; só o origem pode cancelar
        $stmt = $pdo->prepare(
            'UPDATE agendamentos SET status=?
             WHERE id=? AND (id_usuario_origem=? OR id_usuario_destino=?)'
        );
        $stmt->execute([$novoStatus, $idAg, $user['id'], $user['id']]);

        // Se concluído, ganha créditos
        if ($novoStatus === 'concluido') {
            $pdo->prepare('UPDATE usuarios SET creditos = creditos + 5 WHERE id=?')
                ->execute([$user['id']]);
        }
        $sucesso = 'Status atualizado!';
    }
}

// ---- Listar agendamentos ----
$filtro = $_GET['filtro'] ?? 'todos';
$where = match($filtro) {
    'enviados'  => 'ag.id_usuario_origem = ' . $user['id'],
    'recebidos' => 'ag.id_usuario_destino = ' . $user['id'],
    default     => '(ag.id_usuario_origem = ' . $user['id'] . ' OR ag.id_usuario_destino = ' . $user['id'] . ')',
};

$stmtAg = $pdo->prepare(
    "SELECT ag.*,
            uo.nome AS nome_origem,
            ud.nome AS nome_destino
     FROM agendamentos ag
     JOIN usuarios uo ON uo.id = ag.id_usuario_origem
     JOIN usuarios ud ON ud.id = ag.id_usuario_destino
     WHERE $where
     ORDER BY ag.data_agendamento DESC"
);
$stmtAg->execute();
$agendamentos = $stmtAg->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos — SkillSwap</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar-skillswap">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">
        <a href="../index.php" class="navbar-brand-logo">Skill<span>Swap</span></a>
        <div class="d-flex align-items-center gap-2">
            <a href="dashboard.php" class="nav-link-custom">Dashboard</a>
            <a href="../logout.php" class="btn-outline-custom" style="padding:.4rem .9rem;font-size:.82rem;">Sair</a>
        </div>
    </div>
</nav>

<div class="d-flex">
    <!-- Sidebar -->
    <aside class="sidebar d-none d-lg-flex flex-column">
        <div class="sidebar-section">Menu</div>
        <a href="dashboard.php" class="sidebar-link">📊 Dashboard</a>
        <a href="perfil.php"    class="sidebar-link">👤 Meu Perfil</a>
        <a href="agendar.php"   class="sidebar-link active">📅 Agendar</a>
        <a href="../busca.php"  class="sidebar-link">🔍 Buscar</a>
        <div class="sidebar-section">Conta</div>
        <a href="../logout.php" class="sidebar-link" style="color:#FCA5A5 !important;">🚪 Sair</a>
    </aside>

    <!-- Conteúdo -->
    <main style="flex:1;padding:2rem;min-width:0;">

        <h1 style="font-size:1.6rem;font-weight:700;color:var(--white);letter-spacing:-.02em;margin-bottom:1.5rem;">
            Agendamentos
        </h1>

        <?php if ($erro):    ?><div class="alert-custom alert-error   alert-autodismiss">⚠ <?= h($erro) ?></div><?php endif; ?>
        <?php if ($sucesso): ?><div class="alert-custom alert-success  alert-autodismiss">✓ <?= h($sucesso) ?></div><?php endif; ?>

        <div class="row g-4">

            <!-- Formulário de novo agendamento -->
            <div class="col-lg-5">
                <div class="dash-card">
                    <h2 style="font-size:1rem;font-weight:700;color:var(--white);margin-bottom:1.5rem;">
                        📅 Novo agendamento
                    </h2>

                    <form method="POST" action="agendar.php">
                        <input type="hidden" name="acao" value="criar">

                        <div class="form-group">
                            <label class="form-label-custom" for="id_usuario_destino">Para quem?</label>
                            <select id="id_usuario_destino" name="id_usuario_destino" class="form-control-custom" required>
                                <option value="">Selecione um usuário...</option>
                                <?php foreach ($todosUsuarios as $u): ?>
                                    <option value="<?= $u['id'] ?>"
                                        <?= ($preDestino === $u['id']) ? 'selected' : '' ?>>
                                        <?= h($u['nome']) ?>
                                        <?= $u['habilidades'] ? '— ' . h(mb_substr($u['habilidades'], 0, 40)) : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom" for="habilidade">Habilidade a trocar</label>
                            <input type="text" id="habilidade" name="habilidade"
                                   class="form-control-custom"
                                   placeholder="Ex: Python, Design, Inglês..."
                                   required>
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom" for="data_agendamento">Data e hora</label>
                            <input type="datetime-local" id="data_agendamento" name="data_agendamento"
                                   class="form-control-custom"
                                   min="<?= date('Y-m-d\TH:i') ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom" for="mensagem">Mensagem (opcional)</label>
                            <textarea id="mensagem" name="mensagem" class="form-control-custom"
                                      style="min-height:80px;"
                                      placeholder="Descreva o que você gostaria de aprender ou ensinar..."></textarea>
                        </div>

                        <button type="submit" class="btn-primary-custom w-100 justify-content-center" style="padding:.75rem;">
                            Enviar solicitação →
                        </button>
                    </form>
                </div>
            </div>

            <!-- Lista de agendamentos -->
            <div class="col-lg-7">
                <div class="dash-card">
                    <!-- Filtros -->
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <h2 style="font-size:1rem;font-weight:700;color:var(--white);margin:0;">Seus agendamentos</h2>
                        <div class="d-flex gap-1">
                            <?php
                            $filtros = ['todos' => 'Todos', 'enviados' => 'Enviados', 'recebidos' => 'Recebidos'];
                            foreach ($filtros as $k => $v):
                            ?>
                                <a href="?filtro=<?= $k ?>"
                                   style="font-size:.75rem;padding:.3rem .7rem;border-radius:var(--radius-pill);
                                          text-decoration:none;font-weight:600;
                                          background:<?= ($filtro === $k) ? 'var(--purple-dim)' : 'transparent' ?>;
                                          color:<?= ($filtro === $k) ? 'var(--purple-light)' : 'var(--text-muted)' ?>;
                                          border:1px solid <?= ($filtro === $k) ? 'rgba(124,92,252,.3)' : 'var(--border)' ?>;">
                                    <?= $v ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <?php if (empty($agendamentos)): ?>
                        <div style="text-align:center;color:var(--text-muted);padding:2rem 0;">
                            <div style="font-size:2rem;margin-bottom:.75rem;">📭</div>
                            Nenhum agendamento ainda.
                        </div>
                    <?php else: ?>
                        <?php foreach ($agendamentos as $ag):
                            $sou_origem = ($ag['id_usuario_origem'] == $user['id']);
                            $parceiro   = $sou_origem ? $ag['nome_destino'] : $ag['nome_origem'];
                            $direcao    = $sou_origem ? '→ Para' : '← De';
                        ?>
                            <div class="schedule-row" style="flex-direction:column;align-items:flex-start;gap:.75rem;">
                                <div class="d-flex align-items-start justify-content-between w-100 flex-wrap gap-2">
                                    <div>
                                        <div style="font-weight:700;color:var(--white);font-size:.9rem;">
                                            <?= h($ag['habilidade']) ?>
                                        </div>
                                        <div style="font-size:.78rem;color:var(--text-muted);margin-top:.15rem;">
                                            <?= $direcao ?> <strong style="color:var(--text);"><?= h($parceiro) ?></strong>
                                            · <?= date('d/m/Y \à\s H:i', strtotime($ag['data_agendamento'])) ?>
                                        </div>
                                        <?php if ($ag['mensagem']): ?>
                                            <div style="font-size:.75rem;color:var(--text-dim);margin-top:.25rem;font-style:italic;">
                                                "<?= h(mb_substr($ag['mensagem'], 0, 80)) ?><?= mb_strlen($ag['mensagem']) > 80 ? '…' : '' ?>"
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge-status badge-<?= $ag['status'] ?>">
                                        <?= ucfirst($ag['status']) ?>
                                    </span>
                                </div>

                                <!-- Ações de status -->
                                <?php if ($ag['status'] === 'pendente'): ?>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <?php if (!$sou_origem): ?>
                                            <!-- Destino pode confirmar -->
                                            <form method="POST">
                                                <input type="hidden" name="acao"       value="status">
                                                <input type="hidden" name="id_ag"      value="<?= $ag['id'] ?>">
                                                <input type="hidden" name="novo_status" value="confirmado">
                                                <button type="submit" class="btn-primary-custom" style="font-size:.75rem;padding:.35rem .85rem;">
                                                    ✓ Confirmar
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST">
                                            <input type="hidden" name="acao"       value="status">
                                            <input type="hidden" name="id_ag"      value="<?= $ag['id'] ?>">
                                            <input type="hidden" name="novo_status" value="cancelado">
                                            <button type="submit"
                                                    data-confirm="Cancelar este agendamento?"
                                                    class="btn-outline-custom" style="font-size:.75rem;padding:.35rem .85rem;border-color:rgba(239,68,68,.3);color:#FCA5A5;">
                                                ✕ Cancelar
                                            </button>
                                        </form>
                                    </div>
                                <?php elseif ($ag['status'] === 'confirmado'): ?>
                                    <form method="POST">
                                        <input type="hidden" name="acao"       value="status">
                                        <input type="hidden" name="id_ag"      value="<?= $ag['id'] ?>">
                                        <input type="hidden" name="novo_status" value="concluido">
                                        <button type="submit"
                                                data-confirm="Marcar como concluído? Você receberá +5 créditos."
                                                class="btn-primary-custom" style="font-size:.75rem;padding:.35rem .85rem;background:rgba(34,197,94,.2);border:1px solid rgba(34,197,94,.3);color:#86EFAC;">
                                            ✓ Marcar como concluído (+5 créditos)
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
