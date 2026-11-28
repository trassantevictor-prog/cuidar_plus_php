<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface flex flex-col min-h-screen"';
ob_start(); ?>
<meta content="mobile_stack" name="shell-type"/>

<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "primary-fixed": "#87f4f3", "on-primary": "#ffffff", "on-error-container": "#93000a", "surface": "#fff8f4", "surface-bright": "#fff8f4", "surface-container-lowest": "#ffffff", "on-primary-container": "#003434", "inverse-primary": "#69d7d7", "surface-container-high": "#f7e5d6", "tertiary-fixed": "#ffdad5", "primary": "#006a6a", "on-tertiary-fixed-variant": "#7f2920", "inverse-on-surface": "#ffeee0", "on-error": "#ffffff", "surface-container-low": "#fff1e7", "secondary-fixed": "#ffdea4", "surface-tint": "#006a6a", "tertiary-fixed-dim": "#ffb4a9", "on-secondary-container": "#735200", "on-surface": "#231a11", "on-primary-fixed-variant": "#004f50", "on-secondary-fixed-variant": "#5d4200", "on-primary-fixed": "#002020", "surface-dim": "#e9d7c8", "on-surface-variant": "#3d4949", "error": "#ba1a1a", "tertiary": "#9f4035", "on-tertiary-container": "#5d100a", "surface-container": "#fdebdc", "surface-variant": "#f1dfd1", "error-container": "#ffdad6", "on-tertiary-fixed": "#410000", "secondary-fixed-dim": "#f4be4e", "on-tertiary": "#ffffff", "tertiary-container": "#e47566", "primary-fixed-dim": "#69d7d7", "inverse-surface": "#392f25", "secondary": "#7b5800", "on-background": "#231a11", "background": "#fff8f4", "outline-variant": "#bcc9c8", "on-secondary-fixed": "#261900", "surface-container-highest": "#f1dfd1", "on-secondary": "#ffffff", "primary-container": "#2ba5a5", "secondary-container": "#fdc656", "outline": "#6d7979" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "margin": "1rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "gutter-md": "1.5rem", "margin-lg": "2.5rem", "gutter": "1rem", "space-md": "1rem", "margin-md": "1.5rem", "space-xl": "2rem", "gutter-lg": "2rem" }, "fontFamily": { "headline-sm": ["Nunito Sans"], "headline-md": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "body-sm": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "body-md": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, "fontSize": { "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }], "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "700" }], "label-lg": ["16px", { "lineHeight": "20px", "fontWeight": "700" }], "headline-lg": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "label-md": ["14px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }], "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "headline-xl-mobile": ["26px", { "lineHeight": "34px", "fontWeight": "800" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "headline-xl": ["32px", { "lineHeight": "40px", "fontWeight": "800" }] } } } };</script><style>@layer base{html,body{width:100vw;margin:0;padding:0;}body{overscroll-behavior:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-xl pt-safe shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 px-margin flex items-center justify-between"><button aria-label="Voltar ou Fechar" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface hover:bg-surface-container transition-colors" onclick="history.back()" type="button"><span class="material-symbols-outlined text-[24px]">close</span></button><h1 class="font-headline-sm text-headline-sm text-on-surface tracking-tight text-center truncate px-space-sm flex-1">Alerta De Saúde &amp; Rotina</h1><div class="flex items-center justify-end w-11"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="flex flex-col relative w-full px-margin pt-16 pb-safe bg-surface flex-1"><div class="flex flex-col w-full pb-10">
<!-- Backdrop Simulator & Bottom Sheet Wrapper (Tactile Floating Modal Style) -->
<div class="flex flex-col w-full bg-surface-container-lowest rounded-t-[28px] shadow-[0_16px_36px_-6px_rgba(24,94,94,0.18),0_6px_16px_-3px_rgba(89,77,66,0.1)] p-space-md pt-space-sm space-y-space-md">
<!-- Drag Handle / Grabber Indicator -->
<div class="flex justify-center items-center py-space-xs">
<div class="w-12 h-1.5 rounded-full bg-surface-container-highest"></div>
</div>
<!-- Sheet Header / Document Tagging -->
<div class="flex items-start justify-between">
<div class="flex flex-col space-y-1">
<div class="inline-flex items-center gap-1.5 bg-primary-container/15 text-primary px-3 py-1 rounded-full w-fit">
<span class="material-symbols-outlined text-[16px] text-primary" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<span class="font-label-sm text-label-sm">Documento Oficial ICP-Brasil</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-surface tracking-tight pt-1">Prescrição &amp; Conduta Térmica</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">Autorizada para cuidadores e familiares com validação ativa</p>
</div>
<button aria-label="Fechar modal" class="w-10 h-10 rounded-full bg-surface-container-low text-on-surface flex items-center justify-center hover:bg-surface-container transition-colors shrink-0" onclick="history.back()">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Doctor Identity & Verified Credential Card -->
<div class="bg-surface-container-low rounded-2xl p-space-md flex flex-col space-y-space-sm shadow-sm">
<div class="flex items-center justify-between gap-space-sm">
<div class="flex items-center space-x-space-sm min-w-0">
<div class="relative w-12 h-12 rounded-full overflow-hidden bg-surface-container-high shrink-0">
<img class="w-full h-full object-cover" data-alt="Fotografia de perfil profissional em alta resolução de um médico pediatra brasileiro sorridente na faixa dos 40 anos, vestindo jaleco branco e estetoscópio ao pescoço em consultório acolhedor e iluminado por luz natural suave com fundo turquesa quente e amadeirado suave" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAVKXYPkVLYebkghHTiJ3qAqg-9d-EcvG-pMWwOduyNUpy8gH4BC_Fztivd1YJMQ5sy_VRL6M-3gGIr-oG3iGeLZVoXjxRjrwvtYsVnMRRbhQvnI4SP0Ie-7ewism5Ygjw-kYgYIcanv7A7PRMbP4VMuwfsXJHlY6YnOnN0G9YSBA-xKOjfjc-FPUqGzuyQhO7CBa_oMwxdCzlIenzFZYEdb0Ps_HYpO3OST_Dw8o"/>
<div class="absolute bottom-0 right-0 w-4 h-4 bg-primary-container rounded-full flex items-center justify-center ring-2 ring-surface-container-lowest">
<span class="material-symbols-outlined text-on-primary text-[10px]" style="font-variation-settings: 'FILL' 1;">check</span>
</div>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg text-on-surface truncate">Dr. Marcelo Ramos</span>
<span class="font-body-sm text-body-sm text-on-surface-variant truncate">Pediatra • CRM-SP 139.842 • RQE 48.912</span>
<div class="flex items-center gap-1 text-primary pt-0.5">
<span class="material-symbols-outlined text-[13px]" style="font-variation-settings: 'FILL' 1;">lock</span>
<span class="font-label-sm text-label-sm">Assinatura Digital ICP-Brasil nº 9482-AD</span>
</div>
</div>
</div>
<a aria-label="Ligar para Dr. Marcelo Ramos" class="h-11 px-3 bg-surface-container-lowest rounded-xl flex items-center gap-1.5 text-primary shadow-sm hover:bg-surface-container transition-all shrink-0" href="tel:+5511999990000">
<span class="material-symbols-outlined text-[18px]">phone_in_talk</span>
<span class="font-label-sm text-label-sm hidden sm:inline">Ligar</span>
</a>
</div>
<!-- Validity Footnote -->
<div class="bg-surface-container-lowest/80 rounded-xl px-3 py-2 flex items-center justify-between text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-center gap-1.5 truncate">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span>Validade: 15/10/24 até 15/04/25</span>
</div>
<span class="bg-primary/10 text-primary px-2 py-0.5 rounded-full font-label-sm text-label-sm shrink-0">Vigente</span>
</div>
</div>
<!-- Patient Identity & Crucial Allergy Banner -->
<div class="bg-surface-container rounded-2xl p-space-md space-y-space-sm shadow-sm">
<div class="flex items-center justify-between">
<div class="flex items-center space-x-space-sm">
<div class="w-12 h-12 rounded-full overflow-hidden bg-secondary-fixed shrink-0">
<img class="w-full h-full object-cover" data-alt="Retrato carinhoso e nítido de uma menina de quatro anos chamada Sofia Helena com cabelos castanhos cacheados, bochechas rosadas e sorriso gentil, iluminação calorosa em ambiente doméstico acolhedor e tons suaves" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrZPMcRbKmI_wqQ8r4psVrtoIwUDRnGohYcPpw__zfs1SZp1N2evo6bNqrh5tpN8lLc27OqwFpfmuUkG1a0-2gEG2l2nNZEJSpqpSqB0tovPPCttyEaYPKn0kdxCH2rYJHn5GU_AAFau55Eq_dVM8qyC_6P7XtYzSdBzVmbIYM9LXeMqJoQkpFiSq00a4lvOYXTTUjYke5RvYTs8YZKeMsFMgj842QM_wUyIn_Kas"/>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm text-on-surface">Sofia Helena</span>
<span class="font-label-sm text-label-sm bg-surface-container-highest px-2 py-0.5 rounded-full text-on-surface-variant">4 anos</span>
</div>
<div class="flex items-center gap-2 pt-0.5">
<span class="font-body-md text-body-md text-on-surface-variant">Peso de referência:</span>
<span class="font-label-lg text-label-lg text-primary font-bold">16,2 kg</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">(10/10/24)</span>
</div>
</div>
</div>
</div>
<!-- Specialized Critical Alert Banner (Peanut Allergy) -->
<div class="bg-error-container text-on-error-container rounded-xl p-3 flex items-start gap-2.5 shadow-sm">
<div class="w-6 h-6 rounded-full bg-error text-on-error flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">warning</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md text-on-error-container font-bold">ALERTA SEVERO: Alergia a Amendoim</span>
<p class="font-body-sm text-body-sm text-on-error-container leading-tight mt-0.5">
            Checar sempre excipientes e flavorizantes de marcas genéricas desconhecidas. Utilizar apenas as marcas prescritas.
          </p>
</div>
</div>
</div>
<!-- Dosage Calculator Component with Interactive Switcher -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md space-y-space-md shadow-sm" id="calculator-section">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-9 h-9 rounded-xl bg-primary-container/20 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">calculate</span>
</div>
<div>
<span class="font-headline-sm text-headline-sm text-on-surface block">Cálculo de Dose Atual</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Baseado nos 16,2 kg da Sofia</span>
</div>
</div>
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container font-bold">Febre ≥ 37,8°C</span>
</div>
<!-- Drug Toggle Tabs -->
<div class="grid grid-cols-2 gap-2 bg-surface-container-low p-1.5 rounded-xl">
<button class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-lg font-label-md text-label-md transition-all bg-primary-container text-on-primary shadow-sm" id="tab-paracetamol" onclick="selectMedicine('paracetamol')" type="button">
<span class="material-symbols-outlined text-[18px]">water_drop</span>
<span>Paracetamol</span>
</button>
<button class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-lg font-label-md text-label-md transition-all text-on-surface-variant hover:text-on-surface" id="tab-dipirona" onclick="selectMedicine('dipirona')" type="button">
<span class="material-symbols-outlined text-[18px]">medication</span>
<span>Dipirona</span>
</button>
</div>
<!-- Paracetamol View Card -->
<div class="bg-surface-container-low rounded-2xl p-space-md flex flex-col space-y-space-sm transition-opacity duration-300" id="med-paracetamol-card">
<div class="flex items-start justify-between">
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Paracetamol Gotas Pediátrico</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Concentração: 200 mg/mL (1 gota = 10 mg)</span>
</div>
<span class="text-primary text-[28px] material-symbols-outlined">vaccines</span>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md flex items-center justify-between shadow-sm">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">opacity</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Dose Calculada</span>
<div class="flex items-baseline gap-1">
<span class="font-headline-xl text-headline-xl text-primary font-bold">16</span>
<span class="font-label-lg text-label-lg text-on-surface">gotas</span>
</div>
</div>
</div>
<div class="text-right">
<span class="font-label-sm text-label-sm text-secondary block font-bold">Regra Médica</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 gota / kg</span>
</div>
</div>
<div class="grid grid-cols-2 gap-2 pt-1 font-body-sm text-body-sm">
<div class="bg-surface-container rounded-xl p-2.5 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">timelapse</span>
<span class="text-on-surface">A cada 6 horas se febre</span>
</div>
<div class="bg-surface-container rounded-xl p-2.5 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">block</span>
<span class="text-on-surface">Máximo 4 doses ao dia</span>
</div>
</div>
</div>
<!-- Dipirona View Card (Initially Hidden via style) -->
<div class="bg-surface-container-low rounded-2xl p-space-md flex flex-col space-y-space-sm hidden transition-opacity duration-300" id="med-dipirona-card">
<div class="flex items-start justify-between">
<div>
<span class="font-label-lg text-label-lg text-on-surface block">Dipirona Monoidratada Gotas</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Concentração: 500 mg/mL (Pediátrico)</span>
</div>
<span class="text-primary text-[28px] material-symbols-outlined">prescriptions</span>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md flex items-center justify-between shadow-sm">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">opacity</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Dose Calculada</span>
<div class="flex items-baseline gap-1">
<span class="font-headline-xl text-headline-xl text-primary font-bold">8 a 16</span>
<span class="font-label-lg text-label-lg text-on-surface">gotas</span>
</div>
</div>
</div>
<div class="text-right">
<span class="font-label-sm text-label-sm text-secondary block font-bold">Regra Médica</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">0,5 a 1 gota / kg</span>
</div>
</div>
<div class="grid grid-cols-2 gap-2 pt-1 font-body-sm text-body-sm">
<div class="bg-surface-container rounded-xl p-2.5 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">timelapse</span>
<span class="text-on-surface">A cada 6 horas se febre alta</span>
</div>
<div class="bg-surface-container rounded-xl p-2.5 flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[18px]">warning_amber</span>
<span class="text-on-surface">Usar se persistência</span>
</div>
</div>
</div>
</div>
<!-- Clinical Guidelines & Non-Pharmacological Care -->
<div class="bg-surface-container-low rounded-2xl p-space-md space-y-space-sm shadow-sm">
<div class="flex items-center gap-2 pb-1">
<span class="material-symbols-outlined text-primary text-[22px]">health_and_safety</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Conduta Recomendada para a Cuidadora</h3>
</div>
<div class="space-y-2">
<div class="bg-surface-container-lowest p-3 rounded-xl flex items-start gap-3 shadow-sm">
<div class="w-8 h-8 rounded-lg bg-secondary-fixed/50 text-secondary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">thermostat</span>
</div>
<div class="text-on-surface">
<span class="font-label-md text-label-md block font-bold">Febre Baixa (37,3°C a 37,7°C)</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Não medicar de imediato. Oferecer água fresca, remover excesso de agasalhos e observar comportamento.
            </p>
</div>
</div>
<div class="bg-surface-container-lowest p-3 rounded-xl flex items-start gap-3 shadow-sm">
<div class="w-8 h-8 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">water</span>
</div>
<div class="text-on-surface">
<span class="font-label-md text-label-md block font-bold">Banho Morno Confortável</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Banho rápido em temperatura ambiente ou morna leve. <span class="font-bold text-error">Jamais usar compressas de álcool</span> ou água fria.
            </p>
</div>
</div>
<div class="bg-surface-container-lowest p-3 rounded-xl flex items-start gap-3 shadow-sm">
<div class="w-8 h-8 rounded-lg bg-tertiary-container/30 text-tertiary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[18px]">notification_important</span>
</div>
<div class="text-on-surface">
<span class="font-label-md text-label-md block font-bold">Sinal de Alerta Vermelho</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Se a temperatura se mantiver acima de 38,5°C após 2 horas da dose, notifique imediatamente Carlos &amp; Camila e Dr. Marcelo.
            </p>
</div>
</div>
</div>
</div>
<!-- Official Validation Stamp & QR Code Proof -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md flex items-center justify-between shadow-sm">
<div class="flex items-center space-x-3">
<div class="w-14 h-14 bg-surface-container-high rounded-xl p-1 shrink-0 flex items-center justify-center">
<!-- Inline Crisp QR Code SVG Simulation -->
<svg class="w-full h-full text-on-surface" fill="currentColor" viewbox="0 0 32 32">
<rect fill="currentColor" height="10" rx="2" width="10" x="2" y="2"></rect>
<rect fill="#fff" height="6" width="6" x="4" y="4"></rect>
<rect fill="currentColor" height="3" width="3" x="5.5" y="5.5"></rect>
<rect fill="currentColor" height="10" rx="2" width="10" x="20" y="2"></rect>
<rect fill="#fff" height="6" width="6" x="22" y="4"></rect>
<rect fill="currentColor" height="3" width="3" x="23.5" y="5.5"></rect>
<rect fill="currentColor" height="10" rx="2" width="10" x="2" y="20"></rect>
<rect fill="#fff" height="6" width="6" x="4" y="22"></rect>
<rect fill="currentColor" height="3" width="3" x="5.5" y="23.5"></rect>
<rect fill="currentColor" height="3" width="3" x="14" y="4"></rect>
<rect fill="currentColor" height="3" width="3" x="14" y="10"></rect>
<rect fill="currentColor" height="4" width="4" x="14" y="16"></rect>
<rect fill="currentColor" height="3" width="3" x="20" y="14"></rect>
<rect fill="currentColor" height="3" width="4" x="26" y="14"></rect>
<rect fill="currentColor" height="4" width="4" x="20" y="22"></rect>
<rect fill="currentColor" height="4" width="4" x="26" y="22"></rect>
</svg>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">Verificação Médica Ativa</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Código Hash: CFM-88392-SP</span>
<span class="font-label-sm text-label-sm text-primary">Prontuário Infantil #0492-SOFIA</span>
</div>
</div>
<button aria-label="Baixar PDF da Receita" class="w-11 h-11 rounded-xl bg-surface-container flex items-center justify-center text-primary hover:bg-surface-container-high transition-colors" onclick="downloadPrescription()" type="button">
<span class="material-symbols-outlined text-[20px]">file_download</span>
</button>
</div>
<!-- Quick Action Administer Button (Primary Caregiver Role) -->
<div class="pt-space-xs space-y-space-sm">
<button class="w-full h-14 bg-primary-container hover:bg-primary text-on-primary rounded-2xl flex items-center justify-center gap-2.5 font-label-lg text-label-lg shadow-md active:scale-[0.99] transition-transform" id="administer-btn" onclick="openAdministrationModal()" type="button">
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
<span>Registrar Dose Administrada Agora</span>
</button>
<div class="flex gap-2">
<button class="flex-1 h-12 bg-surface-container-lowest text-primary rounded-xl flex items-center justify-center gap-2 font-label-md text-label-md shadow-sm hover:bg-surface-container transition-colors" onclick="shareWithParents()" type="button">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>Avisar Pais no WhatsApp</span>
</button>
<button class="px-4 h-12 bg-surface-container-lowest text-on-surface-variant rounded-xl flex items-center justify-center font-label-md text-label-md shadow-sm hover:bg-surface-container transition-colors" onclick="history.back()" type="button">
<span>Voltar</span>
</button>
</div>
</div>
<!-- Administration Confirmation Feedback Sheet (Initially Hidden) -->
<div class="hidden fixed inset-0 z-50 bg-inverse-surface/40 backdrop-blur-sm flex items-end sm:items-center justify-center p-space-md" id="confirmation-dialog">
<div class="bg-surface-container-lowest w-full max-w-sm rounded-[24px] p-space-md space-y-space-md shadow-2xl">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">task_alt</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm text-on-surface">Confirmar Registro</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sofia Helena • 16 gotas registradas</p>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-3 space-y-1 font-body-sm text-body-sm text-on-surface">
<div class="flex justify-between">
<span class="text-on-surface-variant">Medicamento:</span>
<span class="font-bold text-on-surface" id="confirm-med-name">Paracetamol Gotas</span>
</div>
<div class="flex justify-between">
<span class="text-on-surface-variant">Horário:</span>
<span class="font-bold text-primary" id="confirm-time">Agora</span>
</div>
<div class="flex justify-between">
<span class="text-on-surface-variant">Aviso aos Pais:</span>
<span class="font-bold text-primary">Notificação Instantânea</span>
</div>
</div>
<div class="flex gap-2">
<button class="flex-1 h-12 bg-surface-container rounded-xl font-label-md text-label-md text-on-surface hover:bg-surface-container-high transition-colors" onclick="closeConfirmationDialog()" type="button">
            Cancelar
          </button>
<button class="flex-1 h-12 bg-primary-container text-on-primary rounded-xl font-label-md text-label-md shadow-sm hover:bg-primary transition-colors" onclick="finalizeAdministration()" type="button">
            Confirmar e Enviar
          </button>
</div>
</div>
</div>
</div>
</div>
<script>
  let currentMedicine = 'paracetamol';

  function selectMedicine(type) {
    currentMedicine = type;
    const tabParacetamol = document.getElementById('tab-paracetamol');
    const tabDipirona = document.getElementById('tab-dipirona');
    const cardParacetamol = document.getElementById('med-paracetamol-card');
    const cardDipirona = document.getElementById('med-dipirona-card');

    if (type === 'paracetamol') {
      tabParacetamol.className = "flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-lg font-label-md text-label-md transition-all bg-primary-container text-on-primary shadow-sm";
      tabDipirona.className = "flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-lg font-label-md text-label-md transition-all text-on-surface-variant hover:text-on-surface";
      cardParacetamol.classList.remove('hidden');
      cardDipirona.classList.add('hidden');
    } else {
      tabDipirona.className = "flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-lg font-label-md text-label-md transition-all bg-primary-container text-on-primary shadow-sm";
      tabParacetamol.className = "flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-lg font-label-md text-label-md transition-all text-on-surface-variant hover:text-on-surface";
      cardDipirona.classList.remove('hidden');
      cardParacetamol.classList.add('hidden');
    }
  }

  function openAdministrationModal() {
    const dialog = document.getElementById('confirmation-dialog');
    const medNameEl = document.getElementById('confirm-med-name');
    const timeEl = document.getElementById('confirm-time');
    
    medNameEl.textContent = currentMedicine === 'paracetamol' ? 'Paracetamol Gotas (16 gotas)' : 'Dipirona Gotas (12 a 16 gotas)';
    
    const now = new Date();
    const formatted = now.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
    timeEl.textContent = formatted;

    dialog.classList.remove('hidden');
  }

  function closeConfirmationDialog() {
    document.getElementById('confirmation-dialog').classList.add('hidden');
  }

  function finalizeAdministration() {
    closeConfirmationDialog();
    const btn = document.getElementById('administer-btn');
    btn.innerHTML = `
      <span class="material-symbols-outlined text-[24px]">verified</span>
      <span>Dose Registrada com Sucesso!</span>
    `;
    btn.classList.remove('bg-primary-container', 'hover:bg-primary');
    btn.classList.add('bg-primary', 'cursor-default');

    setTimeout(() => {
      alert('Registro salvo! Camila e Carlos foram notificados no app Cuidar+ com o horário e a dosagem administrada.');
    }, 200);
  }

  function downloadPrescription() {
    alert('Iniciando download da Prescrição Médica Oficial assinada pelo Dr. Marcelo Ramos (PDF autenticado ICP-Brasil).');
  }

  function shareWithParents() {
    const text = encodeURIComponent('Olá Camila e Carlos, acessei a receita autorizada do Dr. Marcelo para a Sofia (16,2 kg). Estou acompanhando a rotina e a medicação conforme a dosagem.');
    window.open(`https://api.whatsapp.com/send?text=${text}`, '_blank');
  }
</script></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
