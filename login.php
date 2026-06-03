<?php
// ============================================================
// login.php - Página de Login
// ============================================================
require_once __DIR__ . '/includes/auth.php';

redirecionarSeLogado();

$erro    = '';
$sucesso = '';

// Mensagem após cadastro ou acesso negado
if (!empty($_GET['msg'])) {
    if ($_GET['msg'] === 'cadastro_ok') $sucesso = 'Conta criada com sucesso! Faça login.';
    if ($_GET['msg'] === 'acesso_negado') $erro = 'Você precisa estar logado para acessar essa página.';
    if ($_GET['msg'] === 'logout') $sucesso = 'Você saiu da conta com sucesso.';
}

// Processa o formulário de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } else {
        $resultado = autenticarUsuario($email, $senha);
        if ($resultado['ok']) {
            header('Location: pages/dashboard.php');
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
    <title>Entrar — SkillSwap</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">

        <!-- Logo -->
        <a href="index.php" class="auth-logo">Skill<span>Swap</span></a>
        <p style="text-align:center;color:var(--text-muted);font-size:.875rem;margin-bottom:2rem;">
            Bem-vindo de volta 👋
        </p>

        <!-- Alertas -->
        <?php if ($erro): ?>
            <div class="alert-custom alert-error alert-autodismiss">⚠ <?= h($erro) ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="alert-custom alert-success alert-autodismiss">✓ <?= h($sucesso) ?></div>
        <?php endif; ?>

        <!-- Formulário -->
        <form id="form-login" method="POST" action="login.php" novalidate>

            <div class="form-group">
                <label class="form-label-custom" for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control-custom"
                    placeholder="seu@email.com"
                    value="<?= h($_POST['email'] ?? '') ?>"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label-custom" for="senha">
                    Senha
                    <span style="float:right;">
                        <button type="button" class="toggle-pass"
                            data-target="senha"
                            style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:.75rem;">
                            👁 Ver
                        </button>
                    </span>
                </label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    class="form-control-custom"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div style="margin-top:1.5rem;">
                <button type="submit" class="btn-primary-custom w-100 justify-content-center" style="padding:.8rem;">
                    Entrar na conta →
                </button>
            </div>
        </form>

        <div class="divider"></div>

        <p style="text-align:center;font-size:.85rem;color:var(--text-muted);">
            Não tem conta?
            <a href="cadastro.php" style="color:var(--purple-light);font-weight:600;text-decoration:none;">
                Cadastre-se grátis
            </a>
        </p>

        <!-- Credenciais de demo -->
        <div class="alert-custom alert-info mt-3" style="font-size:.78rem;">
            💡 <strong>Demo:</strong> ana@exemplo.com / senha123
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
