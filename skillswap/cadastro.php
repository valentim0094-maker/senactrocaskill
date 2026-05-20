<?php
// ============================================================
// cadastro.php - Página de Cadastro
// ============================================================
require_once __DIR__ . '/includes/auth.php';

redirecionarSeLogado();

$erro    = '';
$dados   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome       = trim($_POST['nome']       ?? '');
    $email      = trim($_POST['email']      ?? '');
    $senha      = $_POST['senha']           ?? '';
    $confirma   = $_POST['confirma_senha']  ?? '';
    $habilidades= trim($_POST['habilidades']?? '');

    $dados = compact('nome', 'email', 'habilidades');

    // Validação backend
    if (strlen($nome) < 2) {
        $erro = 'Nome deve ter pelo menos 2 caracteres.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'Senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirma) {
        $erro = 'As senhas não coincidem.';
    } else {
        $resultado = registrarUsuario($nome, $email, $senha, $habilidades);
        if ($resultado['ok']) {
            header('Location: login.php?msg=cadastro_ok');
            exit;
        } else {
            $erro = $resultado['msg'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta — SkillSwap</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width:480px;">

        <a href="index.php" class="auth-logo">Skill<span>Swap</span></a>
        <p style="text-align:center;color:var(--text-muted);font-size:.875rem;margin-bottom:2rem;">
            Crie sua conta gratuita ✨
        </p>

        <?php if ($erro): ?>
            <div class="alert-custom alert-error alert-autodismiss">⚠ <?= h($erro) ?></div>
        <?php endif; ?>

        <form id="form-cadastro" method="POST" action="cadastro.php" novalidate>

            <div class="form-group">
                <label class="form-label-custom" for="nome">Nome completo</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    class="form-control-custom"
                    placeholder="Maria da Silva"
                    value="<?= h($dados['nome'] ?? '') ?>"
                    autocomplete="name"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label-custom" for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control-custom"
                    placeholder="seu@email.com"
                    value="<?= h($dados['email'] ?? '') ?>"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label-custom" for="senha">
                    Senha
                    <button type="button" class="toggle-pass"
                        data-target="senha"
                        style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:.75rem;float:right;">
                        👁 Ver
                    </button>
                </label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    class="form-control-custom"
                    placeholder="Mínimo 6 caracteres"
                    autocomplete="new-password"
                    required
                >
                <div id="forca-senha" style="font-size:.75rem;margin-top:.3rem;font-weight:600;"></div>
            </div>

            <div class="form-group">
                <label class="form-label-custom" for="confirma_senha">Confirmar senha</label>
                <input
                    type="password"
                    id="confirma_senha"
                    name="confirma_senha"
                    class="form-control-custom"
                    placeholder="Repita a senha"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label-custom" for="habilidades">
                    Suas habilidades
                    <span style="color:var(--text-dim);font-weight:400;">(separe por vírgula)</span>
                </label>
                <textarea
                    id="habilidades"
                    name="habilidades"
                    class="form-control-custom"
                    placeholder="Ex: Python, Design Gráfico, Inglês, Excel..."
                    style="min-height:80px;"
                ><?= h($dados['habilidades'] ?? '') ?></textarea>
            </div>

            <div style="margin-top:1.5rem;">
                <button type="submit" class="btn-orange-custom w-100 justify-content-center" style="padding:.8rem;">
                    ✦ Criar conta grátis
                </button>
            </div>
        </form>

        <div class="divider"></div>

        <p style="text-align:center;font-size:.85rem;color:var(--text-muted);">
            Já tem conta?
            <a href="login.php" style="color:var(--purple-light);font-weight:600;text-decoration:none;">
                Fazer login
            </a>
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
