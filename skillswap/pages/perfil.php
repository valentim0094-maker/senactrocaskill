<?php
// ============================================================
// pages/perfil.php - Editar perfil e ver avaliações
// ============================================================
require_once __DIR__ . '/../includes/auth.php';
requerLogin();

$user  = usuarioLogado();
$erro  = '';
$sucesso = '';

// ---- Atualizar dados do perfil ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'atualizar_perfil') {

    $nome       = trim($_POST['nome']        ?? '');
    $bio        = trim($_POST['bio']         ?? '');
    $habilidades= trim($_POST['habilidades'] ?? '');
    $senhaAtual = $_POST['senha_atual']      ?? '';
    $novaSenha  = $_POST['nova_senha']       ?? '';

    if (strlen($nome) < 2) {
        $erro = 'Nome deve ter pelo menos 2 caracteres.';
    } else {
        // Atualiza dados básicos
        $stmt = $pdo->prepare('UPDATE usuarios SET nome=?, bio=?, habilidades=? WHERE id=?');
        $stmt->execute([$nome, $bio, $habilidades, $user['id']]);

        // Troca de senha (opcional)
        if ($senhaAtual !== '') {
            if (!password_verify($senhaAtual, $user['senha'])) {
                $erro = 'Senha atual incorreta.';
            } elseif (strlen($novaSenha) < 6) {
                $erro = 'Nova senha deve ter pelo menos 6 caracteres.';
            } else {
                $hash = password_hash($novaSenha, PASSWORD_BCRYPT, ['cost' => 12]);
                $stmt2 = $pdo->prepare('UPDATE usuarios SET senha=? WHERE id=?');
                $stmt2->execute([$hash, $user['id']]);
            }
        }

        if (!$erro) {
            $_SESSION['usuario_nome'] = $nome;
            $sucesso = 'Perfil atualizado com sucesso!';
            $user = usuarioLogado(); // recarrega
        }
    }
}

// ---- Enviar avaliação ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'avaliar') {
    $idAvaliado = (int)($_POST['id_avaliado'] ?? 0);
    $nota       = (int)($_POST['nota']        ?? 0);
    $comentario = trim($_POST['comentario']   ?? '');

    if ($idAvaliado > 0 && $nota >= 1 && $nota <= 5) {
        // Verifica se já avaliou
        $check = $pdo->prepare('SELECT id FROM avaliacoes WHERE id_avaliador=? AND id_avaliado=?');
        $check->execute([$user['id'], $idAvaliado]);
        if ($check->fetch()) {
            $erro = 'Você já avaliou este usuário.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO avaliacoes (id_avaliador, id_avaliado, nota, comentario) VALUES (?,?,?,?)');
            $stmt->execute([$user['id'], $idAvaliado, $nota, $comentario]);
            $sucesso = 'Avaliação enviada!';
        }
    }
}

// Avaliações recebidas
$stmtAv = $pdo->prepare(
    "SELECT av.*, u.nome AS avaliador_nome
     FROM avaliacoes av
     JOIN usuarios u ON u.id = av.id_avaliador
     WHERE av.id_avaliado = ?
     ORDER BY av.data_criacao DESC"
);
$stmtAv->execute([$user['id']]);
$avaliacoes = $stmtAv->fetchAll();

// Média
$mediaAval = count($avaliacoes) > 0
    ? array_sum(array_column($avaliacoes, 'nota')) / count($avaliacoes)
    : 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil — SkillSwap</title>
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
        <a href="perfil.php"    class="sidebar-link active">👤 Meu Perfil</a>
        <a href="agendar.php"   class="sidebar-link">📅 Agendar</a>
        <a href="../busca.php"  class="sidebar-link">🔍 Buscar</a>
        <div class="sidebar-section">Conta</div>
        <a href="../logout.php" class="sidebar-link" style="color:#FCA5A5 !important;">🚪 Sair</a>
    </aside>

    <!-- Conteúdo -->
    <main style="flex:1;padding:2rem;min-width:0;">

        <h1 style="font-size:1.6rem;font-weight:700;color:var(--white);letter-spacing:-.02em;margin-bottom:1.5rem;">
            Meu Perfil
        </h1>

        <?php if ($erro):    ?><div class="alert-custom alert-error   alert-autodismiss">⚠ <?= h($erro) ?></div><?php endif; ?>
        <?php if ($sucesso): ?><div class="alert-custom alert-success  alert-autodismiss">✓ <?= h($sucesso) ?></div><?php endif; ?>

        <div class="row g-4">

            <!-- Formulário de edição -->
            <div class="col-lg-7">
                <div class="dash-card">
                    <h2 style="font-size:1rem;font-weight:700;color:var(--white);margin-bottom:1.5rem;">
                        Editar informações
                    </h2>

                    <form method="POST" action="perfil.php" novalidate>
                        <input type="hidden" name="acao" value="atualizar_perfil">

                        <div class="form-group">
                            <label class="form-label-custom" for="nome">Nome completo</label>
                            <input type="text" id="nome" name="nome" class="form-control-custom"
                                   value="<?= h($user['nome']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom">E-mail</label>
                            <input type="email" class="form-control-custom"
                                   value="<?= h($user['email']) ?>" disabled
                                   style="opacity:.5;cursor:not-allowed;">
                            <div style="font-size:.72rem;color:var(--text-dim);margin-top:.3rem;">
                                O e-mail não pode ser alterado.
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom" for="bio">Bio / Apresentação</label>
                            <textarea id="bio" name="bio" class="form-control-custom"
                                      placeholder="Fale um pouco sobre você..."><?= h($user['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom" for="habilidades">
                                Habilidades <span style="color:var(--text-dim);font-weight:400;">(separadas por vírgula)</span>
                            </label>
                            <textarea id="habilidades" name="habilidades" class="form-control-custom"
                                      style="min-height:80px;"
                                      placeholder="Python, Design, Inglês..."><?= h($user['habilidades'] ?? '') ?></textarea>
                        </div>

                        <div class="divider"></div>
                        <p style="font-size:.85rem;font-weight:600;color:var(--text-muted);margin-bottom:1rem;">
                            🔒 Trocar senha (opcional)
                        </p>

                        <div class="form-group">
                            <label class="form-label-custom" for="senha_atual">Senha atual</label>
                            <input type="password" id="senha_atual" name="senha_atual"
                                   class="form-control-custom" placeholder="••••••••">
                        </div>

                        <div class="form-group">
                            <label class="form-label-custom" for="nova_senha">Nova senha</label>
                            <input type="password" id="nova_senha" name="nova_senha"
                                   class="form-control-custom" placeholder="Mínimo 6 caracteres">
                        </div>

                        <button type="submit" class="btn-primary-custom" style="margin-top:.5rem;">
                            Salvar alterações →
                        </button>
                    </form>
                </div>
            </div>

            <!-- Painel de avaliações -->
            <div class="col-lg-5">
                <!-- Card de resumo -->
                <div class="dash-card mb-4 text-center">
                    <div class="user-avatar mx-auto mb-3" style="width:64px;height:64px;font-size:1.5rem;">
                        <?= mb_strtoupper(mb_substr($user['nome'], 0, 1)) ?>
                    </div>
                    <div style="font-size:1.1rem;font-weight:700;color:var(--white);"><?= h($user['nome']) ?></div>
                    <div style="font-size:.8rem;color:var(--text-muted);margin-bottom:1rem;"><?= h($user['email']) ?></div>

                    <div class="d-flex justify-content-center gap-4">
                        <div>
                            <div style="font-size:1.4rem;font-weight:700;color:var(--white);">
                                <?= number_format($mediaAval, 1) ?>
                            </div>
                            <div style="font-size:.72rem;color:var(--text-muted);">Nota média</div>
                        </div>
                        <div>
                            <div style="font-size:1.4rem;font-weight:700;color:var(--white);"><?= count($avaliacoes) ?></div>
                            <div style="font-size:.72rem;color:var(--text-muted);">Avaliações</div>
                        </div>
                        <div>
                            <div style="font-size:1.4rem;font-weight:700;color:var(--orange);"><?= $user['creditos'] ?></div>
                            <div style="font-size:.72rem;color:var(--text-muted);">Créditos</div>
                        </div>
                    </div>
                </div>

                <!-- Avaliações -->
                <div class="dash-card">
                    <h3 style="font-size:.9rem;font-weight:700;color:var(--white);margin-bottom:1rem;">
                        Avaliações recebidas
                    </h3>

                    <?php if (empty($avaliacoes)): ?>
                        <div style="color:var(--text-muted);font-size:.875rem;text-align:center;padding:1rem 0;">
                            Nenhuma avaliação ainda.
                        </div>
                    <?php else: ?>
                        <?php foreach ($avaliacoes as $av): ?>
                            <div style="border-bottom:1px solid var(--border);padding:.85rem 0;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar" style="width:30px;height:30px;font-size:.75rem;flex-shrink:0;">
                                        <?= mb_strtoupper(mb_substr($av['avaliador_nome'], 0, 1)) ?>
                                    </div>
                                    <strong style="font-size:.82rem;color:var(--white);flex:1;"><?= h($av['avaliador_nome']) ?></strong>
                                    <span class="stars" style="font-size:.78rem;">
                                        <?= str_repeat('★', (int)$av['nota']) ?><?= str_repeat('☆', 5 - (int)$av['nota']) ?>
                                    </span>
                                </div>
                                <?php if ($av['comentario']): ?>
                                    <p style="font-size:.78rem;color:var(--text-muted);margin:.5rem 0 0 38px;">
                                        "<?= h($av['comentario']) ?>"
                                    </p>
                                <?php endif; ?>
                                <div style="font-size:.7rem;color:var(--text-dim);margin-top:.35rem;padding-left:38px;">
                                    <?= date('d/m/Y', strtotime($av['data_criacao'])) ?>
                                </div>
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
