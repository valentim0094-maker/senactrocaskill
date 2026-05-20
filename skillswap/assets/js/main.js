/* ============================================================
   SkillSwap - JavaScript principal
   ============================================================ */

'use strict';

// ---------------------------------------------------------------
// VALIDAÇÃO DE FORMULÁRIOS
// ---------------------------------------------------------------

/**
 * Valida form de cadastro
 */
function validarCadastro(e) {
    const nome   = document.getElementById('nome');
    const email  = document.getElementById('email');
    const senha  = document.getElementById('senha');
    const conf   = document.getElementById('confirma_senha');
    let ok = true;

    limparErros();

    if (!nome.value.trim() || nome.value.trim().length < 2) {
        mostrarErro(nome, 'Nome deve ter pelo menos 2 caracteres.');
        ok = false;
    }

    if (!validarEmail(email.value)) {
        mostrarErro(email, 'Informe um e-mail válido.');
        ok = false;
    }

    if (senha.value.length < 6) {
        mostrarErro(senha, 'Senha deve ter pelo menos 6 caracteres.');
        ok = false;
    }

    if (conf && senha.value !== conf.value) {
        mostrarErro(conf, 'As senhas não coincidem.');
        ok = false;
    }

    if (!ok) e.preventDefault();
}

/**
 * Valida form de login
 */
function validarLogin(e) {
    const email = document.getElementById('email');
    const senha = document.getElementById('senha');
    let ok = true;

    limparErros();

    if (!validarEmail(email.value)) {
        mostrarErro(email, 'Informe um e-mail válido.');
        ok = false;
    }

    if (!senha.value) {
        mostrarErro(senha, 'Informe a senha.');
        ok = false;
    }

    if (!ok) e.preventDefault();
}

// ---------------------------------------------------------------
// HELPERS
// ---------------------------------------------------------------

function validarEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function mostrarErro(campo, msg) {
    campo.classList.add('is-invalid-custom');
    const div = document.createElement('div');
    div.className = 'field-error';
    div.style.cssText = 'color:#FCA5A5;font-size:0.78rem;margin-top:0.3rem;';
    div.textContent = msg;
    campo.parentNode.appendChild(div);
}

function limparErros() {
    document.querySelectorAll('.is-invalid-custom').forEach(el => el.classList.remove('is-invalid-custom'));
    document.querySelectorAll('.field-error').forEach(el => el.remove());
}

// ---------------------------------------------------------------
// FEEDBACK VISUAL NOS INPUTS
// ---------------------------------------------------------------
document.querySelectorAll('.form-control-custom').forEach(input => {
    input.addEventListener('focus', () => input.style.borderColor = 'var(--purple)');
    input.addEventListener('blur',  () => input.style.borderColor = '');
});

// ---------------------------------------------------------------
// BIND DOS FORMULÁRIOS
// ---------------------------------------------------------------
const frmCadastro = document.getElementById('form-cadastro');
if (frmCadastro) frmCadastro.addEventListener('submit', validarCadastro);

const frmLogin = document.getElementById('form-login');
if (frmLogin) frmLogin.addEventListener('submit', validarLogin);

// ---------------------------------------------------------------
// AUTO-DISMISS ALERTAS
// ---------------------------------------------------------------
setTimeout(() => {
    document.querySelectorAll('.alert-autodismiss').forEach(el => {
        el.style.transition = 'opacity 0.5s ease';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 5000);

// ---------------------------------------------------------------
// BARRA DE BUSCA - Enter redireciona
// ---------------------------------------------------------------
const searchInput = document.getElementById('busca-habilidade');
if (searchInput) {
    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const q = encodeURIComponent(this.value.trim());
            window.location.href = 'busca.php?q=' + q;
        }
    });
}

// ---------------------------------------------------------------
// CONFIRMAÇÃO DE AÇÕES DESTRUTIVAS
// ---------------------------------------------------------------
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function (e) {
        if (!confirm(this.dataset.confirm)) e.preventDefault();
    });
});

// ---------------------------------------------------------------
// FORÇA DA SENHA
// ---------------------------------------------------------------
const senhaInput = document.getElementById('senha');
const forcaMeter = document.getElementById('forca-senha');

if (senhaInput && forcaMeter) {
    senhaInput.addEventListener('input', function () {
        const v = this.value;
        let score = 0;
        if (v.length >= 6)  score++;
        if (v.length >= 10) score++;
        if (/[A-Z]/.test(v)) score++;
        if (/[0-9]/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;

        const labels = ['', 'Muito fraca', 'Fraca', 'Moderada', 'Forte', 'Muito forte'];
        const colors = ['', '#EF4444', '#F97316', '#F59E0B', '#22C55E', '#7C5CFC'];

        forcaMeter.textContent = labels[score] || '';
        forcaMeter.style.color = colors[score] || '';
    });
}

// ---------------------------------------------------------------
// TOGGLE SENHA VISÍVEL
// ---------------------------------------------------------------
document.querySelectorAll('.toggle-pass').forEach(btn => {
    btn.addEventListener('click', function () {
        const target = document.getElementById(this.dataset.target);
        if (!target) return;
        const visible = target.type === 'text';
        target.type = visible ? 'password' : 'text';
        this.textContent = visible ? '👁' : '🙈';
    });
});

console.log('%cSkillSwap ✨', 'color:#7C5CFC;font-size:1.2rem;font-weight:700;');
