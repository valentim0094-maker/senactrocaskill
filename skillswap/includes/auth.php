<?php
// ============================================================
// auth.php - Funções de autenticação e segurança
// ============================================================

require_once __DIR__ . '/config.php';

// ------------------------------------------------------------
// Redireciona para login se o usuário não estiver autenticado
// ------------------------------------------------------------
function requerLogin(): void {
    if (empty($_SESSION['usuario_id'])) {
        header('Location: ' . SITE_URL . '/login.php?msg=acesso_negado');
        exit;
    }
}

// ------------------------------------------------------------
// Redireciona para dashboard se já estiver logado
// ------------------------------------------------------------
function redirecionarSeLogado(): void {
    if (!empty($_SESSION['usuario_id'])) {
        header('Location: ' . SITE_URL . '/pages/dashboard.php');
        exit;
    }
}

// ------------------------------------------------------------
// Retorna dados do usuário logado
// ------------------------------------------------------------
function usuarioLogado(): array|false {
    if (empty($_SESSION['usuario_id'])) return false;
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['usuario_id']]);
    return $stmt->fetch();
}

// ------------------------------------------------------------
// Registra novo usuário
// ------------------------------------------------------------
function registrarUsuario(string $nome, string $email, string $senha, string $habilidades): array {
    global $pdo;

    // Verifica e-mail duplicado
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([strtolower(trim($email))]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'msg' => 'Este e-mail já está cadastrado.'];
    }

    $hash = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 12]);
    $stmt = $pdo->prepare(
        'INSERT INTO usuarios (nome, email, senha, habilidades) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        trim($nome),
        strtolower(trim($email)),
        $hash,
        trim($habilidades)
    ]);

    return ['ok' => true, 'id' => $pdo->lastInsertId()];
}

// ------------------------------------------------------------
// Autentica usuário
// ------------------------------------------------------------
function autenticarUsuario(string $email, string $senha): array {
    global $pdo;

    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([strtolower(trim($email))]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($senha, $usuario['senha'])) {
        return ['ok' => false, 'msg' => 'E-mail ou senha incorretos.'];
    }

    // Regenera sessão para evitar session fixation
    session_regenerate_id(true);
    $_SESSION['usuario_id']   = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    return ['ok' => true];
}

// ------------------------------------------------------------
// Helpers de saída segura
// ------------------------------------------------------------
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function msgSessao(string $chave): string {
    if (!empty($_SESSION[$chave])) {
        $msg = $_SESSION[$chave];
        unset($_SESSION[$chave]);
        return $msg;
    }
    return '';
}
