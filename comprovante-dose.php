<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-on-surface antialiased min-h-screen flex flex-col"';
ob_start(); ?>
<meta content="mobile_stack" name="shell-type"/>

<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "on-error": "#ffffff", "on-secondary": "#ffffff", "tertiary": "#9f4035", "inverse-primary": "#69d7d7", "on-background": "#231a11", "primary-fixed": "#87f4f3", "inverse-on-surface": "#ffeee0", "surface-tint": "#006a6a", "on-tertiary-container": "#5d100a", "surface-dim": "#e9d7c8", "on-secondary-container": "#735200", "outline": "#6d7979", "primary-container": "#2ba5a5", "surface-bright": "#fff8f4", "error": "#ba1a1a", "inverse-surface": "#392f25", "surface-variant": "#f1dfd1", "secondary": "#7b5800", "tertiary-container": "#e47566", "tertiary-fixed-dim": "#ffb4a9", "on-secondary-fixed-variant": "#5d4200", "on-primary": "#ffffff", "secondary-fixed-dim": "#f4be4e", "surface": "#fff8f4", "on-tertiary-fixed": "#410000", "surface-container-lowest": "#ffffff", "surface-container-highest": "#f1dfd1", "error-container": "#ffdad6", "on-tertiary-fixed-variant": "#7f2920", "on-secondary-fixed": "#261900", "on-tertiary": "#ffffff", "on-error-container": "#93000a", "outline-variant": "#bcc9c8", "secondary-fixed": "#ffdea4", "on-primary-fixed-variant": "#004f50", "surface-container-high": "#f7e5d6", "surface-container-low": "#fff1e7", "on-primary-container": "#003434", "on-surface": "#231a11", "surface-container": "#fdebdc", "secondary-container": "#fdc656", "on-primary-fixed": "#002020", "background": "#fff8f4", "on-surface-variant": "#3d4949", "primary-fixed-dim": "#69d7d7", "tertiary-fixed": "#ffdad5", "primary": "#006a6a" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "gutter-lg": "2rem", "margin-md": "1.5rem", "gutter": "1rem", "space-md": "1rem", "space-xl": "2rem", "gutter-md": "1.5rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "margin-lg": "2.5rem", "margin": "1rem" }, fontFamily: { "headline-md": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "body-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "body-sm": ["Nunito Sans"], "headline-sm": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, fontSize: { "headline-md": ["22px", { lineHeight: "28px", fontWeight: "700" }], "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.02em", fontWeight: "700" }], "label-lg": ["16px", { lineHeight: "20px", fontWeight: "700" }], "headline-lg": ["28px", { lineHeight: "36px", fontWeight: "700" }], "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }], "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "700" }], "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }], "label-md": ["14px", { lineHeight: "18px", fontWeight: "600" }], "body-sm": ["12px", { lineHeight: "16px", fontWeight: "400" }], "headline-sm": ["18px", { lineHeight: "24px", fontWeight: "600" }], "headline-xl-mobile": ["26px", { lineHeight: "34px", fontWeight: "800" }], "headline-xl": ["32px", { lineHeight: "40px", fontWeight: "800" }] } } } };</script><style>@layer base{body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 inset-x-0 z-50 bg-surface/80 backdrop-blur-xl pt-safe shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 px-gutter flex items-center justify-between"><button aria-label="Fechar confirmação" class="w-11 h-11 -ml-2 rounded-full flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors active:scale-95" onclick="window.location.href='#'" type="button"><span class="material-symbols-outlined text-[24px]">close</span></button><h1 class="font-headline-sm text-headline-sm text-on-surface tracking-tight text-center flex-1 mx-space-sm">Comprovante Enviado</h1><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></header><main class="flex-1 flex flex-col relative w-full pt-16 pb-safe bg-surface"><div class="flex flex-col w-full px-margin pb-margin-lg space-y-space-md">
<!-- Feedback de Sucesso & Confirmação Humanizada -->
<section class="flex flex-col items-center text-center pt-space-xs">
<!-- Ícone de Sucesso Animado & Brilhante -->
<div class="relative flex items-center justify-center mb-space-sm">
<div class="w-16 h-16 rounded-full bg-primary-container/20 flex items-center justify-center animate-pulse"></div>
<div class="absolute w-12 h-12 rounded-full bg-primary-container flex items-center justify-center shadow-md shadow-primary-container/30">
<span class="material-symbols-outlined text-on-primary text-[28px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<div class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-secondary-container flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-on-secondary-container text-[12px]" style="font-variation-settings: 'FILL' 1;">notifications_active</span>
</div>
</div>
<h2 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface tracking-tight">
      Dose Registrada &amp; Notificada!
    </h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs max-w-xs">
      Camila e Carlos já foram avisados no WhatsApp sobre a medicação da Sofia.
    </p>
<!-- Tag de Status de Envio -->
<div class="inline-flex items-center gap-space-xs bg-surface-container px-space-md py-1.5 rounded-full mt-space-sm shadow-sm">
<span class="w-2 h-2 rounded-full bg-primary-container animate-ping"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Notificação entregue às 14:16 • Sincronizado</span>
</div>
</section>
<!-- Card: Transparência com os Pais (WhatsApp & Mensagem) -->
<section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm space-y-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">chat</span>
<h3 class="font-label-lg text-label-lg text-on-surface">Comunicação com os Pais</h3>
</div>
<span class="font-label-sm text-label-sm text-primary font-bold">2 Notificados</span>
</div>
<!-- Lista de Status dos Pais -->
<div class="grid grid-cols-1 gap-space-xs pt-1">
<!-- Mãe -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-low rounded-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="relative shrink-0">
<img class="w-9 h-9 rounded-full object-cover" data-alt="Close-up portrait of Camila, a loving mother in her early 30s with gentle smile, natural soft lighting, warm domestic palette" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUKLitmcKoNanbfXu71xkhQ0-6xnM2FGaCYBHzNt6q6YkH2PuRjjtahKRUSbtBjcND1aXVGyxWwPwjtk3qf4M6ybns8ng_K513xyKgZYugXFbb8ucvGATMs4-sxKkr-kE2o_-F1H61GfUOsy1UnYoftb6CS_fMDNBhn5_iGELmbiYl76Wp5ioPbfcy3KljynIp_PZZiIkGVKJOSyU30f1VfRx6lVQF9yBl9JLCpmc"/>
<div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary text-[8px]">done_all</span>
</div>
</div>
<div class="min-w-0">
<p class="font-label-md text-label-md text-on-surface truncate">Camila Helena (Mãe)</p>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">Visualizado no WhatsApp há instantes</p>
</div>
</div>
<span class="material-symbols-outlined text-primary-container text-[18px] shrink-0" style="font-variation-settings: 'FILL' 1;">done_all</span>
</div>
<!-- Pai -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-low rounded-lg">
<div class="flex items-center gap-space-sm min-w-0">
<div class="relative shrink-0">
<img class="w-9 h-9 rounded-full object-cover" data-alt="Portrait of Carlos, a caring young father in a comfortable home office setting, natural daylight, warm undertones" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKPDeX6DP8xeq6zxv34jsG_WCpKcFwhgfPRPziXXPVUr77tmblU_Ao5T3xCHIjQc7Pg8QwhaRbg5wp-ueRI3gIqhJwpQ_KaMjVIeL5XUzcsgDaEUKiEK1BfYigML0p06davpE9OmIC2YSmHiH2tEo6vPIVn09XGY5R9Op7UiQgY2cLXhiOR1CDD60Rbwue5DhOBKZ_L1ZoW5s7CH5ryfq7YcNf786nQG5qO3QAbAg"/>
<div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-outline-variant flex items-center justify-center">
<span class="material-symbols-outlined text-on-surface-variant text-[8px]">check</span>
</div>
</div>
<div class="min-w-0">
<p class="font-label-md text-label-md text-on-surface truncate">Carlos Eduardo (Pai)</p>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">Entregue via WhatsApp e Push</p>
</div>
</div>
<span class="material-symbols-outlined text-outline text-[18px] shrink-0">check</span>
</div>
</div>
<!-- Prévia da Mensagem Automática -->
<div class="bg-surface-container-high/60 rounded-lg p-space-sm space-y-1">
<div class="flex items-center gap-1.5 text-on-surface-variant">
<span class="material-symbols-outlined text-[15px]">mark_chat_read</span>
<span class="font-label-sm text-label-sm uppercase tracking-wide">Mensagem transmitida</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface italic leading-relaxed">
        “Olá Camila e Carlos! Às 14:15 foi administrada 1 dose de Paracetamol Gotas Pediátrico (16 gotas) para a Sofia devido à febre de 37,9°C aferida às 14:00, conforme prescrição autorizada do Dr. Marcelo Ramos. Sofia tomou um copo de água e está repousando no quarto.”
      </p>
</div>
</section>
<!-- Recibo / Comprovante Digital da Dose -->
<section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm space-y-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-lg bg-primary-container/15 flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">medication</span>
</div>
<div>
<h3 class="font-label-lg text-label-lg text-on-surface">Comprovante de Dose</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Prescrição Dr. Marcelo Ramos</p>
</div>
</div>
<div class="text-right">
<span class="inline-block px-2 py-0.5 rounded-full bg-secondary-container/30 text-on-secondary-container font-label-sm text-label-sm">Via Oral</span>
</div>
</div>
<!-- Identificação da Criança & Foto da Sofia -->
<div class="flex items-center justify-between p-space-sm bg-surface-container-low rounded-lg">
<div class="flex items-center gap-space-sm">
<img class="w-11 h-11 rounded-full object-cover shadow-xs" data-alt="Sweet 4-year-old girl Sofia Helena resting comfortably with a teddy bear, soft ambient bedroom lighting, warm domestic feel" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCfvKC1u3EkNwqkWMv9N-tmQLlSeaHdgqFcDaB6QcgSR8Y9XvtuesfmFlL83uHEB3sxlUdtYZB5dPiurcW0THYvsdwlQECfVF7wvH6sFVrYbvEQXqDV2Wh3jIu-BWg56rM2w8AyU83Pp7AFuhy9Eg34mIedcu1NoOMETCh-cz1pEyYlaP1mnU3RPzueuoD13z-C7ca_PqB_7K6OOV8OhrUZfcKHTgqrvq9l9TDl6X4"/>
<div>
<h4 class="font-label-md text-label-md text-on-surface">Sofia Helena</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">4 anos • 16,2 kg • Alergia: Nenhuma</p>
</div>
</div>
<div class="text-right">
<span class="font-label-sm text-label-sm text-primary-container font-bold">14:15</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Hoje</p>
</div>
</div>
<!-- Detalhes Clínicos em Grade -->
<div class="grid grid-cols-2 gap-space-sm">
<div class="bg-surface-container-low p-space-sm rounded-lg">
<p class="font-label-sm text-label-sm text-on-surface-variant">Medicamento</p>
<p class="font-label-md text-label-md text-on-surface mt-0.5">Paracetamol 200mg/mL</p>
<span class="font-body-sm text-body-sm text-on-surface-variant">Gotas Pediátrico</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg">
<p class="font-label-sm text-label-sm text-on-surface-variant">Dose Ministrada</p>
<p class="font-headline-sm text-headline-sm text-primary mt-0.5">16 gotas</p>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 gota/kg calculada</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg">
<p class="font-label-sm text-label-sm text-on-surface-variant">Motivo da Administração</p>
<p class="font-label-md text-label-md text-tertiary mt-0.5">Febre 37,9°C (14:00)</p>
<span class="font-body-sm text-body-sm text-on-surface-variant">Pós-vacinação DTPa</span>
</div>
<div class="bg-surface-container-low p-space-sm rounded-lg">
<p class="font-label-sm text-label-sm text-on-surface-variant">Executado por</p>
<p class="font-label-md text-label-md text-on-surface mt-0.5">Cida (Babá)</p>
<span class="font-body-sm text-body-sm text-on-surface-variant">Cuidadora autorizada</span>
</div>
</div>
<!-- Rastreio & Validação Médica -->
<div class="flex items-center justify-between pt-1 text-on-surface-variant">
<div class="flex items-center gap-1.5 min-w-0">
<span class="material-symbols-outlined text-primary text-[18px]">verified</span>
<span class="font-body-sm text-body-sm truncate">CRM-SP 139.842 • ICP-Brasil</span>
</div>
<span class="font-label-sm text-label-sm font-mono text-outline shrink-0">#MED-2024-SOF-1415</span>
</div>
<!-- Botões de Ação do Comprovante -->
<div class="grid grid-cols-2 gap-space-sm pt-space-xs">
<button class="h-11 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md flex items-center justify-center gap-1.5 active:scale-95 transition-transform" type="button">
<span class="material-symbols-outlined text-[18px]">share</span>
<span>Compartilhar</span>
</button>
<button class="h-11 rounded-lg bg-surface-container-high text-on-surface font-label-md text-label-md flex items-center justify-center gap-1.5 active:scale-95 transition-transform" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_add</span>
<span>Prontuário</span>
</button>
</div>
</section>
<!-- Próximos Passos & Cronômetro de Segurança Pediátrica -->
<section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm space-y-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-lg bg-secondary-container/20 flex items-center justify-center">
<span class="material-symbols-outlined text-secondary text-[20px]" style="font-variation-settings: 'FILL' 1;">timer</span>
</div>
<div>
<h3 class="font-label-lg text-label-lg text-on-surface">Próximos Passos de Cuidado</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Intervalos de segurança programados</p>
</div>
</div>
<!-- Timeline Próximas Ações -->
<div class="space-y-space-sm">
<!-- 1h: Nova Aferição -->
<div class="flex items-start gap-space-sm p-space-sm bg-surface-container-low rounded-lg">
<div class="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">device_thermostat</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between">
<h4 class="font-label-md text-label-md text-on-surface">Medir Temperatura Novamente</h4>
<span class="font-label-sm text-label-sm text-primary font-bold">15:15</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
            Em 1 hora para acompanhar a resposta térmica. Alarme já sincronizado.
          </p>
</div>
</div>
<!-- 6h: Próxima Dose Permitida -->
<div class="flex items-start gap-space-sm p-space-sm bg-surface-container-low rounded-lg">
<div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px]">lock_clock</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between">
<h4 class="font-label-md text-label-md text-on-surface">Próxima Dose Permitida</h4>
<span class="font-label-sm text-label-sm text-secondary font-bold">Após 20:15</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
            Intervalo estrito de 6h (máximo 4 doses ao dia). Medicamento bloqueado até este horário.
          </p>
</div>
</div>
</div>
<!-- Dica de Conforto Humanizada -->
<div class="bg-surface-container p-space-sm rounded-lg flex items-center gap-space-sm">
<span class="material-symbols-outlined text-secondary text-[22px] shrink-0" style="font-variation-settings: 'FILL' 1;">spa</span>
<p class="font-body-sm text-body-sm text-on-surface">
<strong class="font-label-sm text-label-sm text-secondary">Acolhimento:</strong> Mantenha o quarto arejado, roupas leves e ofereça pequenos goles de água fresca para a Sofia.
      </p>
</div>
</section>
<!-- Ações Finais / CTA do Fluxo -->
<footer class="pt-space-xs space-y-space-sm">
<button class="w-full h-12 rounded-xl bg-primary-container hover:bg-primary-container/90 active:scale-[0.98] text-on-primary font-label-lg text-label-lg shadow-sm flex items-center justify-center gap-space-xs transition-all" onclick="window.location.href='#'" type="button">
<span class="material-symbols-outlined text-[20px]">calendar_today</span>
<span>Voltar para Rotina Diária</span>
</button>
<div class="flex items-center justify-between px-space-xs pt-1">
<button class="inline-flex items-center gap-1 text-on-surface-variant hover:text-on-surface font-label-md text-label-md py-2" onclick="window.location.href='#'" type="button">
<span class="material-symbols-outlined text-[18px]">history</span>
<span>Ver Linha do Tempo</span>
</button>
<button class="inline-flex items-center gap-1 text-tertiary hover:text-tertiary-container font-label-md text-label-md py-2" onclick="window.location.href='#'" type="button">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">call</span>
<span>Ligar para os Pais</span>
</button>
</div>
</footer>
</div></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
