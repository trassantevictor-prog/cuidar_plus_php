<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-on-surface flex flex-col min-h-screen"';
ob_start(); ?>
<meta content="mobile_stack" name="shell-type"/>
<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "inverse-on-surface": "#ffeee0", "secondary": "#7b5800", "inverse-surface": "#392f25", "on-surface": "#231a11", "on-primary-fixed": "#002020", "on-primary": "#ffffff", "primary-fixed-dim": "#69d7d7", "on-error-container": "#93000a", "background": "#fff8f4", "error": "#ba1a1a", "outline-variant": "#bcc9c8", "surface-tint": "#006a6a", "surface-dim": "#e9d7c8", "tertiary": "#9f4035", "primary-container": "#2ba5a5", "on-tertiary": "#ffffff", "on-tertiary-fixed-variant": "#7f2920", "secondary-fixed": "#ffdea4", "on-surface-variant": "#3d4949", "on-tertiary-fixed": "#410000", "surface-container": "#fdebdc", "on-secondary-fixed": "#261900", "surface-container-highest": "#f1dfd1", "surface-variant": "#f1dfd1", "on-primary-fixed-variant": "#004f50", "secondary-container": "#fdc656", "on-secondary-container": "#735200", "outline": "#6d7979", "tertiary-container": "#e47566", "inverse-primary": "#69d7d7", "on-tertiary-container": "#5d100a", "tertiary-fixed-dim": "#ffb4a9", "surface-bright": "#fff8f4", "error-container": "#ffdad6", "primary": "#006a6a", "secondary-fixed-dim": "#f4be4e", "on-secondary": "#ffffff", "tertiary-fixed": "#ffdad5", "surface-container-high": "#f7e5d6", "surface-container-low": "#fff1e7", "on-error": "#ffffff", "on-primary-container": "#003434", "on-secondary-fixed-variant": "#5d4200", "on-background": "#231a11", "surface": "#fff8f4", "surface-container-lowest": "#ffffff", "primary-fixed": "#87f4f3" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "space-xs": "0.25rem", "gutter": "1rem", "space-sm": "0.5rem", "gutter-lg": "2rem", "margin": "1rem", "space-lg": "1.5rem", "space-xl": "2rem", "gutter-md": "1.5rem", "margin-md": "1.5rem", "space-md": "1rem", "margin-lg": "2.5rem" }, fontFamily: { "headline-md": ["Nunito Sans"], "body-md": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-xl": ["Nunito Sans"], "label-md": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "body-sm": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "headline-sm": ["Nunito Sans"] }, fontSize: { "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "700" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "label-lg": ["16px", { "lineHeight": "20px", "fontWeight": "700" }], "headline-xl": ["32px", { "lineHeight": "40px", "fontWeight": "800" }], "label-md": ["14px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-xl-mobile": ["26px", { "lineHeight": "34px", "fontWeight": "800" }], "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }], "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "headline-lg": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }] } } } };</script><style>@layer base{html,body{width:100vw;margin:0;padding:0;}body{overscroll-behavior:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 inset-x-0 z-50 bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(89,77,66,0.05)] pt-safe"><div class="h-20 px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-xs"><button aria-label="Voltar ou fechar" class="w-11 h-11 rounded-full flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors" onclick="history.back()"><span class="material-symbols-outlined text-[24px]">close</span></button><div class="flex flex-col ml-space-xs"><h1 class="font-headline-sm text-headline-sm text-on-surface leading-tight">Registro Rápido De Vacina</h1><span class="font-label-sm text-label-sm text-primary font-bold">Modo Babá / Cuidadora</span></div></div><div class="flex items-center"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="flex flex-col relative w-full px-margin pt-20 pb-safe bg-surface min-h-screen"><div class="flex flex-col w-full pb-32">
<!-- Top Real-time Status Banner -->
<div class="flex items-center justify-between bg-primary-container/15 rounded-xl px-space-md py-space-sm mb-space-md shadow-sm">
<div class="flex items-center gap-space-xs min-w-0">
<div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-on-primary text-[18px]">bolt</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider truncate">Registro Rápido</span>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">Sincroniza com Camila &amp; Carlos</span>
</div>
</div>
<div class="flex items-center gap-1 shrink-0 bg-surface-container-lowest px-2 py-1 rounded-full shadow-sm">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
<span class="font-label-sm text-label-sm text-primary font-bold">Online</span>
</div>
</div>
<!-- Child Selector (Horizontal Scrollable Carousel) -->
<div class="flex flex-col gap-space-xs mb-space-md">
<div class="flex items-center justify-between">
<h2 class="font-label-lg text-label-lg text-on-surface">Quem tomou a vacina?</h2>
<span class="font-label-sm text-label-sm text-on-surface-variant">1 selecionada</span>
</div>
<div class="flex gap-space-sm overflow-x-auto pb-1 -mx-margin px-margin">
<!-- Active Child Card: Sofia -->
<button class="flex items-center gap-space-sm p-space-sm bg-surface-container-lowest rounded-xl shadow-md min-w-[240px] text-left relative transition-transform active:scale-[0.98]" type="button">
<div class="relative shrink-0">
<img class="w-12 h-12 rounded-full object-cover" data-alt="A portrait of a cheerful 4-year-old girl named Sofia smiling warmly outdoors in warm golden sunlight with braided brown hair and a bright yellow pastel top" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBYIUE-Pn4cfupxvg4817dpWnCeGeHoaxHNssk8H6yRYF2rfcnf8G-dQUhLSaOUP1eB7cKOxSbqqUvS5eLl-AMH1rKr-MYkDm8RJCJbpN96dB15GiHmKH6Dh5uEx7z60eT4Yi2q69d1iWAn5nfHUFnWivvJfetENXty9hOlni7oMFcbpBQ8qv-jkhKu1Y7mVDfWOa6YF6b-DSxfgYM0-26Uf4QR80PAsva6h9pzVxs"/>
<div class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-primary flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary text-[14px]" style="font-variation-settings: 'FILL' 1;">check</span>
</div>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1">
<span class="font-label-md text-label-md text-on-surface font-bold truncate">Sofia Helena</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">4 anos</span>
</div>
<span class="font-label-sm text-label-sm text-primary font-bold truncate">Gripe Pendente Hoje</span>
</div>
<div class="absolute top-2 right-2 w-2 h-2 rounded-full bg-primary"></div>
</button>
<!-- Inactive Child Card: Pedro -->
<button class="flex items-center gap-space-sm p-space-sm bg-surface-container rounded-xl shadow-sm min-w-[210px] text-left opacity-75 transition-transform active:scale-[0.98]" type="button">
<div class="relative shrink-0">
<img class="w-12 h-12 rounded-full object-cover" data-alt="A portrait of a 1-year-old baby boy named Pedro smiling playfully with curious eyes wearing a cozy soft cream knit sweater in soft daylight" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAslql71FmbFiWXo6Xe0G1J0X06-urWwFtmopMgEdzPfPrsMGkhEAS1vkE24WNnmttBwiRKyHKYYofzDG2y4I9NjZBHKapgrdrffEYoCGn118f3scxLgDANmLCEiNh66TR_LHVzSoP2imO2V_ERLWUnW5gYzca16xUSqNwp9Zy9jPIayYQQ0y-VcEreTFYuNhVSnsarKsHWuTvKYSWHC2aHktM_kSRkPE0O24ej4U4"/>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-1">
<span class="font-label-md text-label-md text-on-surface font-semibold truncate">Pedro H.</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 ano</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tudo em dia ✓</span>
</div>
</button>
</div>
</div>
<!-- Smart Vaccine Highlight Box -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl p-space-md shadow-md mb-space-md relative overflow-hidden">
<div class="flex items-start justify-between gap-space-sm mb-space-xs">
<div class="flex items-center gap-2">
<div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">vaccines</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase tracking-wider bg-secondary-container/40 px-2 py-0.5 rounded-full">Sugerida</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Campanha 2024</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Gripe (Influenza)</h3>
</div>
</div>
<div class="w-7 h-7 rounded-full bg-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-on-primary text-[18px]">check</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-sm">
      Dose Anual Tetravalente indicada no cartão de vacinação para a idade de 4 anos.
    </p>
<div class="flex items-center gap-1.5 bg-surface-container-high/60 rounded-lg px-2.5 py-1.5 text-on-surface-variant mb-space-md">
<span class="material-symbols-outlined text-[18px] text-primary">location_on</span>
<span class="font-label-sm text-label-sm font-semibold truncate">Agendada hoje na UBS Vila Mariana</span>
</div>
<!-- Alternative Rapid Chips -->
<div class="flex flex-col gap-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">Ou selecione outra aplicada:</span>
<div class="flex flex-wrap gap-1.5">
<span class="px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold cursor-pointer active:bg-surface-container-high transition-colors">Febre Amarela</span>
<span class="px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold cursor-pointer active:bg-surface-container-high transition-colors">DTPa Reforço</span>
<span class="px-3 py-1.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold cursor-pointer active:bg-surface-container-high transition-colors">Varicela</span>
<span class="px-3 py-1.5 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-bold cursor-pointer active:bg-surface-container transition-colors">+ Outra</span>
</div>
</div>
</div>
<!-- Document & Card Photo Capture (Centerpiece) -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl p-space-md shadow-md mb-space-md">
<div class="flex items-center justify-between mb-space-xs">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">photo_camera</span>
<h3 class="font-label-lg text-label-lg text-on-surface">Foto do Comprovante</h3>
</div>
<span class="flex items-center gap-1 bg-primary/10 text-primary px-2 py-0.5 rounded-full font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
        OCR Lido
      </span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">
      Folha da caderneta de vacinação fotografada com selo oficial e assinatura do posto.
    </p>
<!-- Preview Container -->
<div class="relative w-full rounded-xl overflow-hidden bg-surface-container-highest aspect-[16/10] shadow-inner mb-space-sm">
<img class="w-full h-full object-cover" data-alt="A clear close-up photograph of an official Brazilian child vaccination card document with visible stamp of UBS Vila Mariana health unit, nurse signature and vaccine batch sticker AB8829 on warm textured paper under bright indoor clinic lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAp7lLdWg511Fm9zDufGeWZhzaNeCheg5kAWCh4eDReKOhusl-8erBoK85KQcUIBYXVQd_IwMKes84CpWYRfZiTfb9rYMut189BFCBoG5fZXKiG2Lnqdqp3YP2AfeRAJ40eQ1lzNwdMFT4ES7NdPFTXZZ49bwC6WH2cVi59UoaW-g2aRCvMS0Cm7x0ukmbE2rn_Xq3ioDGwp--K3ty6bK9CxRYP347EFSc4YkvTT7Q"/>
<!-- Smart Overlay Detection Tag -->
<div class="absolute bottom-2 left-2 right-2 bg-inverse-surface/85 backdrop-blur-sm rounded-lg px-2.5 py-1.5 flex items-center justify-between text-inverse-on-surface">
<div class="flex items-center gap-1.5 min-w-0">
<span class="material-symbols-outlined text-primary-fixed text-[16px]">check_circle</span>
<span class="font-label-sm text-label-sm font-bold truncate">Lote #AB8829 detectado</span>
</div>
<span class="font-body-sm text-body-sm text-inverse-on-surface/80">Sanofi / Butantan</span>
</div>
</div>
<!-- Dual Action Buttons -->
<div class="grid grid-cols-2 gap-space-sm">
<button class="h-12 flex items-center justify-center gap-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md font-bold active:scale-[0.98] transition-transform" type="button">
<span class="material-symbols-outlined text-[20px] text-primary">photo_camera</span>
        Nova Foto
      </button>
<button class="h-12 flex items-center justify-center gap-1.5 rounded-lg bg-surface-container text-on-surface font-label-md text-label-md font-bold active:scale-[0.98] transition-transform" type="button">
<span class="material-symbols-outlined text-[20px] text-on-surface-variant">zoom_in</span>
        Ver Grande
      </button>
</div>
</div>
<!-- Simplified Essential Form Details -->
<div class="flex flex-col bg-surface-container-lowest rounded-xl p-space-md shadow-md mb-space-md">
<h3 class="font-label-lg text-label-lg text-on-surface mb-space-sm flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">assignment</span>
      Dados Confirmados da Aplicação
    </h3>
<div class="grid grid-cols-2 gap-space-sm mb-space-sm">
<div class="flex flex-col bg-surface-container-low p-space-sm rounded-lg">
<span class="font-label-sm text-label-sm text-on-surface-variant">Data &amp; Horário</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Hoje • 10:45</span>
</div>
<div class="flex flex-col bg-surface-container-low p-space-sm rounded-lg">
<span class="font-label-sm text-label-sm text-on-surface-variant">Local / Posto</span>
<span class="font-label-md text-label-md text-on-surface font-bold truncate">UBS Vila Mariana</span>
</div>
</div>
<div class="flex flex-col bg-surface-container-low p-space-sm rounded-lg mb-space-md">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">Lote da Vacina</span>
<span class="font-label-sm text-label-sm text-primary font-bold">Validado</span>
</div>
<span class="font-label-md text-label-md text-on-surface font-bold">#AB8829 - Butantan / Sanofi (Val. 12/2025)</span>
</div>
<!-- Immediate Child Behavior / Reactions Quick Selector -->
<div class="flex flex-col gap-1.5">
<label class="font-label-sm text-label-sm text-on-surface-variant font-bold">Como a Sofia reagiu? (Toque para registrar)</label>
<div class="flex flex-wrap gap-2" id="reaction-chips">
<button class="reaction-pill h-10 px-3 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold flex items-center gap-1.5 shadow-sm active:scale-95 transition-transform" type="button">
<span>😊</span>
<span>Tranquila / Chorou pouco</span>
</button>
<button class="reaction-pill h-10 px-3 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold flex items-center gap-1.5 active:scale-95 transition-transform" type="button">
<span>😴</span>
<span>Ficou sonolenta</span>
</button>
<button class="reaction-pill h-10 px-3 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold flex items-center gap-1.5 active:scale-95 transition-transform" type="button">
<span>🩹</span>
<span>Curativo braço esq.</span>
</button>
<button class="reaction-pill h-10 px-3 rounded-full bg-surface-container text-on-surface font-label-sm text-label-sm font-semibold flex items-center gap-1.5 active:scale-95 transition-transform" type="button" onclick="window.location.href='afericao-temperatura.php'">
<span>🤒</span>
<span>Febre baixa</span>
</button>
</div>
</div>
</div>
<!-- Pediatrician Care Advice Card for Nanny -->
<div class="flex flex-col bg-secondary-fixed/40 rounded-xl p-space-md shadow-sm mb-space-md">
<div class="flex items-center gap-2 mb-2">
<div class="w-7 h-7 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container">
<span class="material-symbols-outlined text-[18px]">medical_services</span>
</div>
<span class="font-label-md text-label-md text-on-surface font-bold">Orientações do Dr. Marcelo (Pediatra)</span>
</div>
<ul class="flex flex-col gap-1.5 text-on-surface font-body-sm text-body-sm pl-1">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">water_drop</span>
<span>Oferecer água e manter a Sofia bem hidratada durante o dia.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">do_not_touch</span>
<span>Não massagear nem friccionar o local da picada.</span>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-secondary text-[16px] shrink-0 mt-0.5">schedule</span>
<span class="font-bold">Próxima aferição de temperatura sugerida: 14:00.</span>
</li>
</ul>
</div>
<!-- Sticky Bottom Confirmation Sheet -->
<div class="fixed bottom-0 inset-x-0 bg-surface-container-lowest/95 backdrop-blur-md px-margin py-3 shadow-[0_-4px_16px_rgba(35,26,17,0.08)] z-40 max-w-[1280px] mx-auto pb-safe">
<!-- Immediate WhatsApp & Push Toggle -->
<label class="flex items-center justify-between gap-space-sm mb-2 cursor-pointer bg-surface-container-low px-3 py-2 rounded-lg">
<div class="flex items-center gap-2 min-w-0">
<span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">send_and_archive</span>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-surface font-bold truncate">Avisar Camila &amp; Carlos agora</span>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">Envia resumo com foto no WhatsApp</span>
</div>
</div>
<input checked="" class="w-5 h-5 accent-primary rounded cursor-pointer shrink-0" type="checkbox"/>
</label>
<!-- Main Action Button -->
<button class="w-full h-12 bg-primary rounded-xl text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md active:scale-[0.98] transition-transform" id="confirm-dose-btn" type="button">
<span class="material-symbols-outlined text-[20px]">check</span>
      Confirmar e Enviar aos Pais
    </button>
<!-- Save Draft Button -->
<button class="w-full py-1.5 text-center font-label-md text-label-md text-on-surface-variant hover:text-on-surface active:opacity-75 transition-colors" type="button">
      Salvar como Rascunho
    </button>
</div>
</div>
<script>
  // Simple micro-interaction for reaction chips
  document.querySelectorAll('.reaction-pill').forEach(btn => {
    btn.addEventListener('click', () => {
      btn.classList.toggle('bg-primary');
      btn.classList.toggle('text-on-primary');
      btn.classList.toggle('bg-surface-container');
      btn.classList.toggle('text-on-surface');
      btn.classList.toggle('shadow-sm');
    });
  });

  // Action confirmation feedback
  const confirmBtn = document.getElementById('confirm-dose-btn');
  if (confirmBtn) {
    confirmBtn.addEventListener('click', () => {
      confirmBtn.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">sync</span> Enviando aos pais...';
      confirmBtn.classList.add('opacity-90');
      setTimeout(() => {
        confirmBtn.innerHTML = '<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: \'FILL\' 1;">check_circle</span> Notificação Enviada!';
        confirmBtn.classList.remove('opacity-90');
      }, 900);
    });
  }
</script></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
