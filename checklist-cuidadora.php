<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface antialiased flex flex-col min-h-screen"';
ob_start(); ?>
<meta content="mobile_stack" name="shell-type">

<style>@layer base{html,body{width:100%;margin:0;padding:0;}body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "tertiary-fixed": "#ffdad5", "surface-container-highest": "#f1dfd1", "primary": "#006a6a", "surface-variant": "#f1dfd1", "background": "#fff8f4", "surface-tint": "#006a6a", "on-primary-fixed-variant": "#004f50", "primary-fixed": "#87f4f3", "error-container": "#ffdad6", "on-error": "#ffffff", "secondary-container": "#fdc656", "on-tertiary-fixed": "#410000", "inverse-surface": "#392f25", "inverse-primary": "#69d7d7", "outline-variant": "#bcc9c8", "outline": "#6d7979", "error": "#ba1a1a", "primary-container": "#2ba5a5", "on-surface": "#231a11", "tertiary-container": "#e47566", "surface-bright": "#fff8f4", "on-tertiary-container": "#5d100a", "on-secondary-fixed-variant": "#5d4200", "secondary-fixed": "#ffdea4", "on-background": "#231a11", "on-primary-container": "#003434", "secondary-fixed-dim": "#f4be4e", "on-primary-fixed": "#002020", "on-primary": "#ffffff", "inverse-on-surface": "#ffeee0", "primary-fixed-dim": "#69d7d7", "on-surface-variant": "#3d4949", "surface-container-high": "#f7e5d6", "surface-container": "#fdebdc", "on-tertiary": "#ffffff", "on-tertiary-fixed-variant": "#7f2920", "tertiary-fixed-dim": "#ffb4a9", "secondary": "#7b5800", "surface-dim": "#e9d7c8", "surface": "#fff8f4", "on-secondary-fixed": "#261900", "on-secondary": "#ffffff", "surface-container-lowest": "#ffffff", "tertiary": "#9f4035", "surface-container-low": "#fff1e7", "on-error-container": "#93000a", "on-secondary-container": "#735200" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "space-xs": "0.25rem", "margin": "1rem", "margin-lg": "2.5rem", "margin-md": "1.5rem", "space-xl": "2rem", "space-sm": "0.5rem", "gutter": "1rem", "space-md": "1rem", "space-lg": "1.5rem", "gutter-lg": "2rem", "gutter-md": "1.5rem" }, fontFamily: { "body-sm": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "headline-sm": ["Nunito Sans"], "body-md": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "headline-md": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, fontSize: { "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "label-md": ["14px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }], "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "700" }], "label-lg": ["16px", { "lineHeight": "20px", "fontWeight": "700" }], "headline-xl-mobile": ["26px", { "lineHeight": "34px", "fontWeight": "800" }], "headline-lg": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "headline-xl": ["32px", { "lineHeight": "40px", "fontWeight": "800" }] } } } };</script>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 inset-x-0 z-50 bg-surface-container-lowest/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(89,77,66,0.05)] pt-safe"><div class="h-16 px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><button aria-label="Voltar" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface hover:bg-surface-container transition-colors" onclick="history.back()" type="button"><span class="material-symbols-outlined text-[24px]">arrow_back_ios_new</span></button><img alt="Cuidar+ Logo" class="h-7 w-auto object-contain hidden xs:block" src="assets/logo-cuidar-mais.png"><h1 class="font-headline-sm text-headline-sm text-on-surface truncate">Checklist</h1></div><div class="flex items-center gap-space-xs"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvVTjSUNd8A4fdWIeJyC6YsrkYMCROTveKeo99vHmF_BPSUuNZgxNH6YRDOnMkyM4qsQM3cHz_KXjQzcN-8xj3QCHvxiok6qhHBthP4pS-09t3SqpUw27EBZOYsn0UM_s2auViD-TSE1nYsIAbRW3zQhtsuyA-q6HnxgyKVrXUQyuMbkyQo5w90B8LtxbbbYHF1YSkn7koPNqbveVv4CWl1LnuORIofU4AOgif_NA"></div></div></header><main class="flex flex-col relative w-full pt-16 bg-surface min-h-screen"><div class="flex flex-col w-full pb-safe">
<!-- Interactive & Decorative Ambient Header -->
<div class="px-margin pt-space-md pb-space-xs flex flex-col items-center text-center">
<!-- Brand Logo -->
<div class="relative flex items-center justify-center mb-space-sm">
<div class="absolute -inset-2 bg-primary-fixed/25 rounded-full blur-xl pointer-events-none"></div>
<img alt="Cuidar+ Logo" class="h-16 w-auto max-w-[200px] object-contain relative z-10 transition-transform active:scale-95 duration-200" src="assets/logo-cuidar-mais.png">
</div>
<!-- Slogan & Warm Welcome Pill -->
<div class="inline-flex items-center gap-space-xs px-3 py-1 rounded-full bg-secondary-fixed/50 text-on-secondary-fixed mb-space-xs">
<span class="material-symbols-outlined text-[16px] text-secondary" style="font-variation-settings: 'FILL' 1;">favorite</span>
<span class="font-label-sm text-label-sm">Espaço Exclusivo da Cuidadora</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-[280px] leading-relaxed">
      Organize o dia das crianças com carinho e segurança
    </p>
<!-- Warm Vector Illustration Motif -->
<div class="mt-space-sm relative w-24 h-24 flex items-center justify-center">
<div class="absolute inset-0 bg-surface-container-high rounded-full opacity-80 scale-95 animate-pulse"></div>
<svg class="relative z-10 w-20 h-20 text-primary-container" fill="none" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
<!-- Sunbeam backdrop -->
<circle cx="50" cy="50" fill="#FDEBDC" r="32"></circle>
<path d="M50 8V16M50 84V92M8 50H16M84 50H92M20.3 20.3L26 26M74 74L79.7 79.7M20.3 79.7L26 74M74 26L79.7 20.3" stroke="#FDC656" stroke-linecap="round" stroke-width="3"></path>
<!-- Protective Hands / Gentle Nest -->
<path d="M28 58C28 46 40 40 50 40C60 40 72 46 72 58C72 70 50 78 50 78C50 78 28 70 28 58Z" fill="#2BA5A5" fill-opacity="0.15"></path>
<path d="M38 52C38 46 43 43 50 43C57 43 62 46 62 52C62 59 50 67 50 67C50 67 38 59 38 52Z" fill="#2BA5A5"></path>
<!-- Floating Little Star -->
<path d="M66 32L67.5 35.5L71 36L68.5 38.5L69 42L66 40L63 42L63.5 38.5L61 36L64.5 35.5L66 32Z" fill="#FDC656"></path>
</svg>
</div>
</div>
<!-- Main Login Card (Natural Canvas Layer) -->
<div class="px-margin mt-space-xs">
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
<!-- Card Title -->
<div class="flex items-center justify-between">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Entrar na sua rotina</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Pronta para acompanhar os pequenos?</p>
</div>
<div class="w-10 h-10 rounded-full bg-primary-fixed/40 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">waving_hand</span>
</div>
</div>
<!-- Form Container -->
<form class="flex flex-col gap-space-md" id="loginForm" onsubmit="event.preventDefault(); handleLoginSubmit();">
<!-- Input: E-mail -->
<div class="flex flex-col gap-1.5">
<div class="grid grid-cols-[1fr_auto_1fr] items-center gap-1"><label class="font-label-md text-label-md text-on-surface flex items-center justify-between" for="emailInput">
<span>E-mail cadastrado</span>
<span class="font-label-sm text-label-sm text-primary hidden flex items-center gap-0.5" id="emailFormatHint">
<span class="material-symbols-outlined text-[14px]">check_circle</span> Válido
            </span>
</label>
<a href="cadastro-cuidadora.php" class="font-label-sm text-label-sm font-bold text-primary whitespace-nowrap px-1">Não tem conta? Criar acesso</a>
<span aria-hidden="true"></span>
</div>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-[22px] text-outline pointer-events-none transition-colors duration-200" id="emailIcon">mail</span>
<input autocomplete="email" class="w-full h-12 pl-11 pr-4 bg-surface-container-lowest rounded-[14px] text-on-surface font-body-md text-body-md placeholder:text-outline-variant outline-none bg-surface-container-low transition-all duration-200 focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#2BA5A5]" id="emailInput" inputmode="email" name="email" placeholder="ex: claudia.cuidadora@email.com" required="" type="email">
</div>
<span class="font-body-sm text-body-sm text-error hidden flex items-center gap-1 mt-0.5" id="emailErrorMsg">
<span class="material-symbols-outlined text-[14px]">error</span>
            Por favor, informe um formato de e-mail válido.
          </span>
</div>
<!-- Input: Senha -->
<div class="flex flex-col gap-1.5">
<label class="font-label-md text-label-md text-on-surface" for="passwordInput">
            Senha de acesso
          </label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-[22px] text-outline pointer-events-none transition-colors duration-200" id="passIcon">lock</span>
<input autocomplete="current-password" class="w-full h-12 pl-11 pr-12 bg-surface-container-lowest rounded-[14px] text-on-surface font-body-md text-body-md placeholder:text-outline-variant outline-none bg-surface-container-low transition-all duration-200 focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#2BA5A5]" id="passwordInput" name="password" placeholder="Digite sua senha pessoal" required="" type="password">
<button aria-label="Alternar visibilidade da senha" class="absolute right-1 w-11 h-11 flex items-center justify-center text-outline hover:text-on-surface active:scale-90 transition-transform rounded-full" id="togglePasswordBtn" type="button">
<span class="material-symbols-outlined text-[20px]" id="eyeIcon">visibility</span>
</button>
</div>
<!-- Forgot Password Link (Touch-friendly > 44px) -->
<div class="flex justify-end mt-0.5">
<button class="min-h-[44px] px-2 flex items-center font-label-md text-label-md text-primary active:opacity-75 transition-opacity" onclick="triggerForgotFeedback()" type="button">
              Esqueci minha senha
            </button>
</div>
</div>
<!-- Submit Button -->
<button class="w-full min-h-[52px] bg-primary-container text-on-primary font-label-lg text-label-lg rounded-[14px] shadow-sm flex items-center justify-center gap-space-xs transition-all duration-150 active:scale-[0.98] active:bg-primary" id="submitButton" type="submit">
<span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">favorite</span>
<span>Entrar no Cuidar+</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</form>
<!-- Security & Encryption Shield Card -->
<div class="bg-surface-container-low rounded-xl p-space-sm flex items-start gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container-highest flex items-center justify-center text-primary shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface">Ambiente Seguro e Protegido</span>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-tight mt-0.5">
            Os dados de saúde, fotos e rotina dos pequenos são guardados sob criptografia de ponta a ponta.
          </p>
</div>
</div>
</div>
</div>
<!-- Discreet Support & Help Section -->
<div class="px-margin my-space-md flex flex-col items-center text-center gap-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant">
<span class="material-symbols-outlined text-[18px] text-secondary">support_agent</span>
<span class="font-body-sm text-body-sm">Precisa de ajuda com seu cadastro?</span>
</div>
<button class="min-h-[44px] px-space-md py-1 rounded-full bg-surface-container-high text-primary font-label-md text-label-md flex items-center gap-1 active:scale-95 transition-all" onclick="triggerSupportModal()" type="button">
<span>Falar com o suporte à cuidadora</span>
<span class="material-symbols-outlined text-[16px]">chevron_right</span>
</button>
</div>
<!-- Dynamic Feedback Banner (Hidden by default) -->
<div class="fixed bottom-6 left-4 right-4 max-w-sm mx-auto bg-inverse-surface text-inverse-on-surface rounded-xl p- space-md shadow-xl flex items-center gap-space-sm transform translate-y-32 opacity-0 transition-all duration-300 pointer-events-none z-50" id="toastNotification">
<span class="material-symbols-outlined text-secondary-fixed text-[24px]" id="toastIcon">info</span>
<span class="font-body-md text-body-md flex-1" id="toastMessage">Informação atualizada.</span>
</div>
</div>
<script>
  // Password Visibility Toggle
  const toggleBtn = document.getElementById('togglePasswordBtn');
  const passInput = document.getElementById('passwordInput');
  const eyeIcon = document.getElementById('eyeIcon');
  const emailInput = document.getElementById('emailInput');
  const emailIcon = document.getElementById('emailIcon');
  const passIcon = document.getElementById('passIcon');
  const emailHint = document.getElementById('emailFormatHint');
  const emailErr = document.getElementById('emailErrorMsg');

  if (toggleBtn && passInput && eyeIcon) {
    toggleBtn.addEventListener('click', () => {
      const isPassword = passInput.getAttribute('type') === 'password';
      passInput.setAttribute('type', isPassword ? 'text' : 'password');
      eyeIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
    });
  }

  // Interactive focus cues for icons
  if (emailInput && emailIcon) {
    emailInput.addEventListener('focus', () => {
      emailIcon.classList.add('text-primary');
      emailIcon.classList.remove('text-outline');
    });
    emailInput.addEventListener('blur', () => {
      emailIcon.classList.remove('text-primary');
      emailIcon.classList.add('text-outline');
      validateEmailFormat();
    });
    emailInput.addEventListener('input', validateEmailFormat);
  }

  if (passInput && passIcon) {
    passInput.addEventListener('focus', () => {
      passIcon.classList.add('text-primary');
      passIcon.classList.remove('text-outline');
    });
    passInput.addEventListener('blur', () => {
      passIcon.classList.remove('text-primary');
      passIcon.classList.add('text-outline');
    });
  }

  function validateEmailFormat() {
    const val = emailInput.value.trim();
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!val) {
      emailHint.classList.add('hidden');
      emailErr.classList.add('hidden');
      return;
    }
    if (regex.test(val)) {
      emailHint.classList.remove('hidden');
      emailErr.classList.add('hidden');
    } else {
      emailHint.classList.add('hidden');
      emailErr.classList.remove('hidden');
    }
  }

  function showToast(message, iconName = 'info') {
    const toast = document.getElementById('toastNotification');
    const msg = document.getElementById('toastMessage');
    const icon = document.getElementById('toastIcon');
    if (!toast) return;

    msg.textContent = message;
    icon.textContent = iconName;

    toast.classList.remove('translate-y-32', 'opacity-0', 'pointer-events-none');
    toast.classList.add('translate-y-0', 'opacity-100');

    setTimeout(() => {
      toast.classList.add('translate-y-32', 'opacity-0', 'pointer-events-none');
      toast.classList.remove('translate-y-0', 'opacity-100');
    }, 3200);
  }

  function triggerForgotFeedback() {
    showToast('Enviaremos instruções seguras para o seu e-mail cadastrado.', 'lock_reset');
  }

  function triggerSupportModal() {
    showToast('Atendimento rápido via WhatsApp à cuidadora ativado.', 'chat');
  }

  async function handleLoginSubmit() {
  const btn = document.getElementById('submitButton');
  const emailField = document.getElementById('emailInput') || document.getElementById('email');
  const passField  = document.getElementById('passwordInput');
  const originalText = btn.innerHTML;
  btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[22px]">progress_activity</span><span>Acessando...</span>';
  btn.setAttribute('disabled', 'true');

  try {
    const resp = await fetch('api/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        email: emailField ? emailField.value.trim() : '',
        password: passField ? passField.value : ''
      })
    });
    const data = await resp.json();

    if (resp.ok && data.ok) {
      showToast('Bem-vinda de volta, ' + data.nome + '!', 'sentiment_very_satisfied');
      setTimeout(() => { window.location.href = 'index.php'; }, 900);
    } else {
      btn.innerHTML = originalText;
      btn.removeAttribute('disabled');
      showToast(data.erro || 'E-mail ou senha invalidos.', 'error');
    }
  } catch (e) {
    btn.innerHTML = originalText;
    btn.removeAttribute('disabled');
    showToast('Nao foi possivel conectar. Tente novamente.', 'wifi_off');
  }
}
</script></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
