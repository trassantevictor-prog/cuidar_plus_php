<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen"';
ob_start(); ?>
<meta content="mobile_stack" name="shell-type"/>
<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "primary-fixed": "#87f4f3", "on-primary": "#ffffff", "on-error-container": "#93000a", "surface": "#fff8f4", "surface-bright": "#fff8f4", "surface-container-lowest": "#ffffff", "on-primary-container": "#003434", "inverse-primary": "#69d7d7", "surface-container-high": "#f7e5d6", "tertiary-fixed": "#ffdad5", "primary": "#006a6a", "on-tertiary-fixed-variant": "#7f2920", "inverse-on-surface": "#ffeee0", "on-error": "#ffffff", "surface-container-low": "#fff1e7", "secondary-fixed": "#ffdea4", "surface-tint": "#006a6a", "tertiary-fixed-dim": "#ffb4a9", "on-secondary-container": "#735200", "on-surface": "#231a11", "on-primary-fixed-variant": "#004f50", "on-secondary-fixed-variant": "#5d4200", "on-primary-fixed": "#002020", "surface-dim": "#e9d7c8", "on-surface-variant": "#3d4949", "error": "#ba1a1a", "tertiary": "#9f4035", "on-tertiary-container": "#5d100a", "surface-container": "#fdebdc", "surface-variant": "#f1dfd1", "error-container": "#ffdad6", "on-tertiary-fixed": "#410000", "secondary-fixed-dim": "#f4be4e", "on-tertiary": "#ffffff", "tertiary-container": "#e47566", "primary-fixed-dim": "#69d7d7", "inverse-surface": "#392f25", "secondary": "#7b5800", "on-background": "#231a11", "background": "#fff8f4", "outline-variant": "#bcc9c8", "on-secondary-fixed": "#261900", "surface-container-highest": "#f1dfd1", "on-secondary": "#ffffff", "primary-container": "#2ba5a5", "secondary-container": "#fdc656", "outline": "#6d7979" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "margin": "1rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "gutter-md": "1.5rem", "margin-lg": "2.5rem", "gutter": "1rem", "space-md": "1rem", "margin-md": "1.5rem", "space-xl": "2rem", "gutter-lg": "2rem" }, "fontFamily": { "headline-sm": ["Nunito Sans"], "headline-md": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "body-sm": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "body-md": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, "fontSize": { "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }], "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "700" }], "label-lg": ["16px", { "lineHeight": "20px", "fontWeight": "700" }], "headline-lg": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "label-md": ["14px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }], "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "headline-xl-mobile": ["26px", { "lineHeight": "34px", "fontWeight": "800" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "headline-xl": ["32px", { "lineHeight": "40px", "fontWeight": "800" }] } } } };</script><style>@layer base{html,body{width:100vw;margin:0;padding:0;}body{overscroll-behavior:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-xl pt-safe shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 px-margin flex items-center justify-between"><button aria-label="Voltar ou Fechar" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface hover:bg-surface-container transition-colors" onclick="history.back()" type="button"><span class="material-symbols-outlined text-[24px]">close</span></button><h1 class="font-headline-sm text-headline-sm text-on-surface tracking-tight text-center truncate px-space-sm flex-1">Alerta De Saúde &amp; Rotina</h1><div class="flex items-center justify-end w-11"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="flex flex-col relative w-full px-margin pt-16 pb-safe bg-surface flex-1"><div class="flex flex-col w-full pb-8 space-y-4">
<!-- Active Alert Banner Card -->
<div class="relative overflow-hidden rounded-2xl bg-surface-container-lowest p-4 shadow-sm">
<div class="flex items-center justify-between gap-2 mb-2">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container">
<span class="relative flex h-2 w-2">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
<span class="relative inline-flex rounded-full h-2 w-2 bg-secondary"></span>
</span>
<span class="font-label-sm text-label-sm">14:00 • Alerta Programado</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">schedule</span>
        3h pós-vacina
      </span>
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface mb-1">
      Aferição de Temperatura
    </h2>
<p class="font-body-md text-body-md text-on-surface-variant mb-3">
      Monitoramento rotineiro para Sofia Helena (4 anos) após dose da Gripe.
    </p>
<!-- Sofia Child Profile Pill -->
<div class="flex items-center gap-3 p-2.5 rounded-xl bg-surface-container-low">
<div class="relative w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="A portrait of a cheerful 4-year-old girl named Sofia with curly brown hair, wearing a cozy pale yellow t-shirt, warm indoor daylight, soft gentle domestic atmosphere, soft focus background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAbcNucmEAFr30DnKMQ76rTXzJDhXVPAyjV22UoQlts6574rcD6haSHLKtv1GuAV34-Nu3_Ym782O_Ylgdw_io-SqUPU6zhsdmF-J8adndJ9-dV0GdgUijhi6VBeiRuShML4U5WND9kyKeGaCvIsL0p5qbKxmu5Mqscbvo05AlGYnuaHSpVkwQtwp38l2TnjwmkNniSu1e2DeUFVTXb4P7ZjiZIXMY6xy3sy0CKh8Y"/>
</div>
<div class="flex flex-col min-w-0 flex-1">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md text-on-surface truncate">Sofia Helena</span>
<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-[11px] font-bold">4 anos</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">
          UBS Vila Mariana • Tomada hoje às 10:45
        </p>
</div>
</div>
</div>
<!-- Interactive Thermometer Component -->
<div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm space-y-4">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">device_thermostat</span>
<span class="font-headline-sm text-headline-sm text-on-surface">Leitura Térmica</span>
</div>
<!-- Site selector buttons -->
<div class="flex bg-surface-container-low p-1 rounded-xl" id="site-selector">
<button class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all bg-primary text-on-primary shadow-xs" id="site-axilar" onclick="setSite('axilar')" type="button">
          Axilar
        </button>
<button class="px-2.5 py-1 rounded-lg text-xs font-bold transition-all text-on-surface-variant" id="site-testa" onclick="setSite('testa')" type="button">
          Testa (IR)
        </button>
</div>
</div>
<!-- Gauge & Stepper Controller -->
<div class="p-4 rounded-2xl bg-surface-container flex flex-col items-center justify-center relative transition-colors duration-300" id="gauge-container">
<div class="flex items-center justify-center gap-6 w-full">
<!-- Decrement Button -->
<button aria-label="Diminuir 0.1 grau" class="w-12 h-12 rounded-full bg-surface-container-lowest text-on-surface shadow-sm flex items-center justify-center active:scale-95 transition-transform" onclick="adjustTemp(-0.1)" type="button">
<span class="material-symbols-outlined text-[24px]">remove</span>
</button>
<!-- Temperature Display -->
<div class="flex flex-col items-center">
<div class="flex items-baseline">
<span class="font-headline-xl-mobile text-headline-xl-mobile text-on-surface tracking-tight font-extrabold text-4xl" id="temp-val">37.2</span>
<span class="font-headline-sm text-headline-sm text-on-surface-variant ml-1">°C</span>
</div>
<!-- Dynamic Status Badge -->
<div class="mt-1 px-3 py-1 rounded-full font-label-sm text-label-sm inline-flex items-center gap-1.5 bg-primary-fixed text-on-primary-fixed-variant transition-colors" id="status-badge">
<span class="w-1.5 h-1.5 rounded-full bg-primary" id="status-dot"></span>
<span id="status-text">Normal / Sem febre</span>
</div>
</div>
<!-- Increment Button -->
<button aria-label="Aumentar 0.1 grau" class="w-12 h-12 rounded-full bg-surface-container-lowest text-on-surface shadow-sm flex items-center justify-center active:scale-95 transition-transform" onclick="adjustTemp(0.1)" type="button">
<span class="material-symbols-outlined text-[24px]">add</span>
</button>
</div>
<!-- Quick Scale Reference Bar -->
<div class="w-full mt-4 flex items-center gap-1 px-2">
<div class="h-1.5 flex-1 rounded-full bg-primary-container" title="36.0 - 37.2 Normal"></div>
<div class="h-1.5 flex-1 rounded-full bg-secondary-container" title="37.3 - 37.7 Febril"></div>
<div class="h-1.5 flex-1 rounded-full bg-tertiary-container" title="37.8+ Febre"></div>
</div>
<div class="w-full flex justify-between text-[10px] text-on-surface-variant mt-1 px-2 font-bold">
<span>36.0°C</span>
<span>37.3°C Febril</span>
<span>37.8°C Febre</span>
</div>
</div>
<!-- Quick Preset Chips -->
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block mb-2 font-semibold">Atalhos de leitura frequente:</span>
<div class="grid grid-cols-4 gap-2">
<button class="py-2 rounded-xl bg-surface-container-low text-on-surface font-label-sm text-label-sm active:scale-95 transition-all text-center" onclick="setExactTemp(36.8)" type="button">
          36.8°C
        </button>
<button class="py-2 rounded-xl bg-surface-container-low text-on-surface font-label-sm text-label-sm active:scale-95 transition-all text-center" onclick="setExactTemp(37.2)" type="button">
          37.2°C
        </button>
<button class="py-2 rounded-xl bg-surface-container-low text-on-surface font-label-sm text-label-sm active:scale-95 transition-all text-center" onclick="setExactTemp(37.5)" type="button">
          37.5°C
        </button>
<button class="py-2 rounded-xl bg-surface-container-low text-on-surface font-label-sm text-label-sm active:scale-95 transition-all text-center" onclick="setExactTemp(38.1)" type="button">
          38.1°C
        </button>
</div>
</div>
</div>
<!-- Symptoms Multi-Select Checklist -->
<div class="rounded-2xl bg-surface-container-lowest p-4 shadow-sm space-y-3">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">sentiment_satisfied</span>
<span class="font-label-lg text-label-lg text-on-surface">Como a Sofia está agora?</span>
</div>
<div class="flex flex-wrap gap-2" id="symptoms-container">
<button class="px-3 py-2 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors bg-primary text-on-primary active:scale-95" data-selected="true" onclick="toggleSymptom(this)" type="button">
<span class="material-symbols-outlined text-[16px]">check</span>
        Disposta e brincando
      </button>
<button class="px-3 py-2 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors bg-primary text-on-primary active:scale-95" data-selected="true" onclick="toggleSymptom(this)" type="button">
<span class="material-symbols-outlined text-[16px]">check</span>
        Pele um pouco quente
      </button>
<button class="px-3 py-2 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors bg-surface-container-low text-on-surface active:scale-95" data-selected="false" onclick="toggleSymptom(this)" type="button">
<span class="material-symbols-outlined text-[16px] hidden">check</span>
        Chorosa / Irritada
      </button>
<button class="px-3 py-2 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors bg-surface-container-low text-on-surface active:scale-95" data-selected="false" onclick="toggleSymptom(this)" type="button">
<span class="material-symbols-outlined text-[16px] hidden">check</span>
        Sonolenta
      </button>
<button class="px-3 py-2 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors bg-surface-container-low text-on-surface active:scale-95" data-selected="false" onclick="toggleSymptom(this)" type="button">
<span class="material-symbols-outlined text-[16px] hidden">check</span>
        Sem apetite
      </button>
<button class="px-3 py-2 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors bg-surface-container-low text-on-surface active:scale-95" data-selected="false" onclick="toggleSymptom(this)" type="button">
<span class="material-symbols-outlined text-[16px] hidden">check</span>
        Local da picada sem inchaço
      </button>
</div>
</div>
<!-- Authorized Pediatric Protocol Card -->
<div class="rounded-2xl bg-surface-container-low p-4 shadow-sm space-y-3">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="Close-up portrait of Dr. Marcelo Ramos, a warm Brazilian pediatrician with glasses and stethoscope, smiling kindly, high quality studio lighting, wearing soft scrubs, inviting pediatric medical consultation aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuALWiqQDf735wuBYS5SkaBaac3KdwzrTVVHYK2MUtu1waFZB6czitjKh8vKzOMoBCikKSBJjG1XNPmNEkaTbWLCsis3L2mreNdp7_rW9dBN4n0zXHqNhYsQia0ZnHmCcq1HbEbdyzSPJMrqgq0O64rhg5vCbwdRZzR9aSQOhSoVsjWXGMLOd-8UTtzBFFW5GU91lptlLcedSUrFnymPgirgPYCZy9oGMos0rHPKgOI"/>
</div>
<div>
<span class="font-label-md text-label-md text-on-surface block">Dr. Marcelo Ramos</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Pediatra • CRM-SP 139.842</span>
</div>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant text-[11px] font-bold">
<span class="material-symbols-outlined text-[14px]">verified</span>
        Autorizado
      </span>
</div>
<!-- Protocol Guidance -->
<div class="space-y-2 p-3 rounded-xl bg-surface-container-lowest">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] mt-0.5">water_drop</span>
<p class="font-body-sm text-body-sm text-on-surface">
<strong>Até 37.7°C:</strong> Estimular água fresca, roupas leves e repouso. Não utilizar compressas mornas ou álcool.
        </p>
</div>
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-tertiary text-[18px] mt-0.5">medication</span>
<p class="font-body-sm text-body-sm text-on-surface">
<strong>A partir de 37.8°C:</strong> Paracetamol gotas ou Dipirona conforme peso da Sofia (16,2 kg). Checar dosagem exata antes da administração.
        </p>
</div>
</div>
<button class="w-full py-2.5 px-4 rounded-xl bg-surface-container-lowest text-primary font-label-md text-label-md flex items-center justify-center gap-2 shadow-xs active:scale-98 transition-transform" type="button">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
      Ver Receita Médica Autorizada
    </button>
</div>
<!-- Notification & Submission Controls -->
<div class="space-y-3 pt-1">
<!-- WhatsApp Family Notification Toggle -->
<label class="flex items-center justify-between p-3.5 rounded-2xl bg-surface-container-lowest shadow-sm cursor-pointer select-none">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-full bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">forum</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">Avisar Camila &amp; Carlos</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Notificação instantânea com registro</span>
</div>
</div>
<input checked="" class="w-5 h-5 accent-primary rounded cursor-pointer" type="checkbox"/>
</label>
<!-- Main Submission CTA -->
<button class="w-full h-12 rounded-2xl bg-primary text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-2 shadow-md active:scale-98 transition-transform" id="save-btn" onclick="saveRecord()" type="button">
<span class="material-symbols-outlined text-[20px]">task_alt</span>
      Registrar Temperatura &amp; Notificar Pais
    </button>
<!-- Snooze Button -->
<button class="w-full h-11 rounded-2xl bg-surface-container-low text-on-surface-variant font-label-md text-label-md flex items-center justify-center gap-1.5 active:scale-98 transition-all" onclick="snoozeAlert()" type="button">
<span class="material-symbols-outlined text-[18px]">snooze</span>
      Adiar Alerta em 15 minutos
    </button>
</div>
<!-- Discreete Emergency Footer -->
<div class="pt-2 flex justify-center">
<button class="inline-flex items-center gap-1.5 py-2 px-3 rounded-full text-on-surface-variant hover:text-error transition-colors" type="button">
<span class="material-symbols-outlined text-[16px] text-error">emergency</span>
<span class="font-label-sm text-label-sm">Falar com Pediatra ou SOS Cuidador</span>
</button>
</div>
</div>
<script>
  let currentTemp = 37.2;

  function updateTempDisplay() {
    const valEl = document.getElementById('temp-val');
    const badgeEl = document.getElementById('status-badge');
    const dotEl = document.getElementById('status-dot');
    const textEl = document.getElementById('status-text');

    valEl.textContent = currentTemp.toFixed(1);

    if (currentTemp < 37.3) {
      badgeEl.className = 'mt-1 px-3 py-1 rounded-full font-label-sm text-label-sm inline-flex items-center gap-1.5 bg-primary-fixed text-on-primary-fixed-variant transition-colors';
      dotEl.className = 'w-1.5 h-1.5 rounded-full bg-primary';
      textEl.textContent = 'Normal / Sem febre';
    } else if (currentTemp >= 37.3 && currentTemp <= 37.7) {
      badgeEl.className = 'mt-1 px-3 py-1 rounded-full font-label-sm text-label-sm inline-flex items-center gap-1.5 bg-secondary-fixed text-on-secondary-fixed-variant transition-colors';
      dotEl.className = 'w-1.5 h-1.5 rounded-full bg-secondary';
      textEl.textContent = 'Estado Febril / Atenção';
    } else {
      badgeEl.className = 'mt-1 px-3 py-1 rounded-full font-label-sm text-label-sm inline-flex items-center gap-1.5 bg-tertiary-fixed text-on-tertiary-fixed-variant transition-colors';
      dotEl.className = 'w-1.5 h-1.5 rounded-full bg-tertiary';
      textEl.textContent = 'Febre Detectada';
    }
  }

  function adjustTemp(delta) {
    currentTemp = Math.round((currentTemp + delta) * 10) / 10;
    if (currentTemp < 35.0) currentTemp = 35.0;
    if (currentTemp > 41.0) currentTemp = 41.0;
    updateTempDisplay();
  }

  function setExactTemp(val) {
    currentTemp = val;
    updateTempDisplay();
  }

  function setSite(site) {
    const axilarBtn = document.getElementById('site-axilar');
    const testaBtn = document.getElementById('site-testa');

    if (site === 'axilar') {
      axilarBtn.className = 'px-2.5 py-1 rounded-lg text-xs font-bold transition-all bg-primary text-on-primary shadow-xs';
      testaBtn.className = 'px-2.5 py-1 rounded-lg text-xs font-bold transition-all text-on-surface-variant';
    } else {
      testaBtn.className = 'px-2.5 py-1 rounded-lg text-xs font-bold transition-all bg-primary text-on-primary shadow-xs';
      axilarBtn.className = 'px-2.5 py-1 rounded-lg text-xs font-bold transition-all text-on-surface-variant';
    }
  }

  function toggleSymptom(button) {
    const isSelected = button.getAttribute('data-selected') === 'true';
    const icon = button.querySelector('.material-symbols-outlined');

    if (isSelected) {
      button.setAttribute('data-selected', 'false');
      button.className = 'px-3 py-2 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors bg-surface-container-low text-on-surface active:scale-95';
      icon.classList.add('hidden');
    } else {
      button.setAttribute('data-selected', 'true');
      button.className = 'px-3 py-2 rounded-full font-label-md text-label-md flex items-center gap-1.5 transition-colors bg-primary text-on-primary active:scale-95';
      icon.classList.remove('hidden');
    }
  }

  function saveRecord() {
    const btn = document.getElementById('save-btn');
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">refresh</span> Salvando e Enviando...';
    setTimeout(() => {
      btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">check_circle</span> Registro Salvo com Sucesso!';
      btn.classList.remove('bg-primary');
      btn.classList.add('bg-primary-container');
    }, 800);
  }

  function snoozeAlert() {
    alert('Alerta reagendado para às 14:15.');
  }
</script></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
