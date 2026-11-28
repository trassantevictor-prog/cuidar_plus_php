<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface antialiased flex flex-col min-h-screen"';
ob_start(); ?>
<meta content="mobile_tab" name="shell-type">


<style>@layer base{html,body{width:100%;margin:0;padding:0;}body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "tertiary-fixed": "#ffdad5", "surface-container-highest": "#f1dfd1", "primary": "#006a6a", "surface-variant": "#f1dfd1", "background": "#fff8f4", "surface-tint": "#006a6a", "on-primary-fixed-variant": "#004f50", "primary-fixed": "#87f4f3", "error-container": "#ffdad6", "on-error": "#ffffff", "secondary-container": "#fdc656", "on-tertiary-fixed": "#410000", "inverse-surface": "#392f25", "inverse-primary": "#69d7d7", "outline-variant": "#bcc9c8", "outline": "#6d7979", "error": "#ba1a1a", "primary-container": "#2ba5a5", "on-surface": "#231a11", "tertiary-container": "#e47566", "surface-bright": "#fff8f4", "on-tertiary-container": "#5d100a", "on-secondary-fixed-variant": "#5d4200", "secondary-fixed": "#ffdea4", "on-background": "#231a11", "on-primary-container": "#003434", "secondary-fixed-dim": "#f4be4e", "on-primary-fixed": "#002020", "on-primary": "#ffffff", "inverse-on-surface": "#ffeee0", "primary-fixed-dim": "#69d7d7", "on-surface-variant": "#3d4949", "surface-container-high": "#f7e5d6", "surface-container": "#fdebdc", "on-tertiary": "#ffffff", "on-tertiary-fixed-variant": "#7f2920", "tertiary-fixed-dim": "#ffb4a9", "secondary": "#7b5800", "surface-dim": "#e9d7c8", "surface": "#fff8f4", "on-secondary-fixed": "#261900", "on-secondary": "#ffffff", "surface-container-lowest": "#ffffff", "tertiary": "#9f4035", "surface-container-low": "#fff1e7", "on-error-container": "#93000a", "on-secondary-container": "#735200" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "space-xs": "0.25rem", "margin": "1rem", "margin-lg": "2.5rem", "margin-md": "1.5rem", "space-xl": "2rem", "space-sm": "0.5rem", "gutter": "1rem", "space-md": "1rem", "space-lg": "1.5rem", "gutter-lg": "2rem", "gutter-md": "1.5rem" }, fontFamily: { "body-sm": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "headline-sm": ["Nunito Sans"], "body-md": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "headline-md": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, fontSize: { "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "label-md": ["14px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }], "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "700" }], "label-lg": ["16px", { "lineHeight": "20px", "fontWeight": "700" }], "headline-xl-mobile": ["26px", { "lineHeight": "34px", "fontWeight": "800" }], "headline-lg": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "headline-xl": ["32px", { "lineHeight": "40px", "fontWeight": "800" }] } } } };</script><style>
    body {
      min-height: max(884px, 100dvh);
    }
  </style>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 inset-x-0 z-50 bg-surface-container-lowest/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(89,77,66,0.05)] pt-safe"><div class="h-16 px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><img alt="Cuidar+ Logo" class="h-8 w-auto object-contain" src="https://lh3.googleusercontent.com/aida/ALJJyrAdC4ZBWD-ziFNnygmmMDp0M_gast184nqvuqKYR2aDw-GqFUuhCGheMbRH9nBQNCxdC-l36P5Irnt_nb5SdtQHIPNB8enP0h_C7bxX1oeG3nM9KwejMEDIcDvPhX-wYbNegjNQs0QExBFwFk1Q2OwvsNExBibWqxlSTgj0nr-SLWXEEUEbKhBMKHZk6F35QfwmH4uv0BP8DeNiljQjfvLybarHZeibJu2BD6PH7Hw"><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary tracking-tight leading-none">Cuidar+</span><div class="flex items-center gap-1 mt-0.5"><span class="w-1.5 h-1.5 rounded-full bg-primary-container animate-pulse"></span><span class="font-label-sm text-label-sm text-on-surface-variant">Cuidado Ativo</span></div></div></div><div class="flex items-center gap-space-sm"><span class="hidden sm:inline font-headline-md text-headline-md text-on-surface">Home</span><a aria-label="Configurações e Perfil da Babá" class="relative flex items-center justify-center p-0.5 rounded-full hover:bg-surface-container transition-colors min-w-[44px] min-h-[44px]" data-path="configuracoes" href="index.php"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvVTjSUNd8A4fdWIeJyC6YsrkYMCROTveKeo99vHmF_BPSUuNZgxNH6YRDOnMkyM4qsQM3cHz_KXjQzcN-8xj3QCHvxiok6qhHBthP4pS-09t3SqpUw27EBZOYsn0UM_s2auViD-TSE1nYsIAbRW3zQhtsuyA-q6HnxgyKVrXUQyuMbkyQo5w90B8LtxbbbYHF1YSkn7koPNqbveVv4CWl1LnuORIofU4AOgif_NA"><span class="absolute bottom-1 right-1 w-2.5 h-2.5 rounded-full bg-secondary-container border border-surface-container-lowest"></span></a></div></div></header><main class="flex flex-col relative w-full pt-16 pb-20 bg-surface min-h-screen"><div class="flex flex-col w-full pb-10">
<!-- Header Context & Progress Section -->
<section class="px-margin pt-space-md flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold">Rotina em Tempo Real</span>
<h1 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface font-extrabold tracking-tight">Checklist Diário</h1>
</div>
<div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container-high text-on-surface-variant text-label-sm font-semibold shadow-sm">
<span class="material-symbols-outlined text-[16px] text-primary">calendar_today</span>
<span>24 Out, Seg</span>
</div>
</div>
<!-- Motivational Progress Widget -->
<div class="mt-space-xs p-space-md rounded-2xl bg-surface-container-lowest shadow-[0_4px_16px_rgba(89,77,66,0.06)] flex flex-col gap-space-sm relative overflow-hidden">
<div class="flex justify-between items-baseline">
<div class="flex items-center gap-2">
<span class="flex items-center justify-center w-6 h-6 rounded-full bg-secondary-fixed text-secondary">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">star</span>
</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">5 de 12 concluídas</span>
</div>
<span class="font-label-lg text-label-lg text-primary font-extrabold" id="progress-percentage-label">42%</span>
</div>
<!-- Warm Two-tone Progress Track -->
<div class="w-full h-3 rounded-full bg-surface-container overflow-hidden p-0.5">
<div class="h-full rounded-full bg-gradient-to-r from-primary-container via-primary to-secondary-container transition-all duration-500 ease-out" style="width: 42%;"></div>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px] text-primary-container">sentiment_very_satisfied</span>
<span class="italic">Metade do caminho! As crianças estão tranquilas e bem cuidadas.</span>
</div>
</div>
</section>
<!-- Child Selection & Filter Pills -->
<section class="mt-space-md px-margin flex items-center justify-between gap-space-sm">
<div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
<!-- Filter: All -->
<button class="filter-chip active flex items-center gap-1.5 px-4 h-11 rounded-full bg-primary text-on-primary font-label-md text-label-md shadow-sm transition-transform active:scale-95" data-filter="all">
<span class="material-symbols-outlined text-[18px]">family_restroom</span>
<span>Todos (2)</span>
</button>
<!-- Filter: Sofia (Lavender/Purple tint) -->
<button class="filter-chip flex items-center gap-1.5 px-3.5 h-11 rounded-full bg-surface-container text-on-surface font-label-md text-label-md transition-transform active:scale-95" data-filter="sofia">
<span class="w-6 h-6 rounded-full bg-[#8B5CF6]/20 text-[#8B5CF6] flex items-center justify-center font-bold text-xs">S</span>
<span>Sofia</span>
</button>
<!-- Filter: Pedro (Blue tint) -->
<button class="filter-chip flex items-center gap-1.5 px-3.5 h-11 rounded-full bg-surface-container text-on-surface font-label-md text-label-md transition-transform active:scale-95" data-filter="pedro">
<span class="w-6 h-6 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] flex items-center justify-center font-bold text-xs">P</span>
<span>Pedro</span>
</button>
</div>
<!-- Quick Action: Add task -->
<button aria-label="Nova tarefa avulsa" class="shrink-0 flex items-center justify-center w-11 h-11 rounded-full bg-surface-container-high text-primary hover:bg-primary hover:text-on-primary transition-all active:scale-90 shadow-sm" onclick="alert('Adicionar nova tarefa avulsa aberta!')">
<span class="material-symbols-outlined text-[24px]">add_task</span>
</button>
</section>
<!-- Main Checklist Groups -->
<div class="px-margin flex flex-col gap-space-lg mt-space-md">
<!-- PERÍODO DA MANHÃ -->
<section class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]" style="font-variation-settings: 'FILL' 1;">light_mode</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">Manhã</h2>
</div>
<span class="font-label-sm text-label-sm text-primary font-bold bg-primary-fixed/40 px-2 py-0.5 rounded-full">3/3 Concluídos</span>
</div>
<!-- Item 1: Café -->
<article class="p-4 rounded-2xl bg-surface-container-low shadow-sm flex items-start justify-between gap-3 opacity-80 transition-all hover:opacity-100">
<div class="flex items-start gap-3">
<button aria-label="Desmarcar café da manhã" class="mt-0.5 w-8 h-8 rounded-xl bg-[#3fae6a] text-white flex items-center justify-center shrink-0 shadow-sm active:scale-95">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant line-through font-semibold">08:30</span>
<div class="flex gap-1">
<span class="w-4 h-4 rounded-full bg-[#8B5CF6]/20 text-[#8B5CF6] text-[10px] flex items-center justify-center font-bold">S</span>
<span class="w-4 h-4 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] text-[10px] flex items-center justify-center font-bold">P</span>
</div>
</div>
<h3 class="font-label-lg text-label-lg text-on-surface-variant line-through font-bold">Café da manhã saudável</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-through">Frutas picadinhas e leite morno consumidos com sucesso.</p>
</div>
</div>
<span class="material-symbols-outlined text-[20px] text-on-surface-variant">restaurant</span>
</article>
<!-- Item 2: Dentes -->
<article class="p-4 rounded-2xl bg-surface-container-low shadow-sm flex items-start justify-between gap-3 opacity-80 transition-all hover:opacity-100">
<div class="flex items-start gap-3">
<button aria-label="Desmarcar escovação" class="mt-0.5 w-8 h-8 rounded-xl bg-[#3fae6a] text-white flex items-center justify-center shrink-0 shadow-sm active:scale-95">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant line-through font-semibold">09:30</span>
<div class="flex gap-1">
<span class="w-4 h-4 rounded-full bg-[#8B5CF6]/20 text-[#8B5CF6] text-[10px] flex items-center justify-center font-bold">S</span>
<span class="w-4 h-4 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] text-[10px] flex items-center justify-center font-bold">P</span>
</div>
</div>
<h3 class="font-label-lg text-label-lg text-on-surface-variant line-through font-bold">Escovação dos dentes</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-through">Uso de fio dental guiado e pasta infantil.</p>
</div>
</div>
<span class="material-symbols-outlined text-[20px] text-on-surface-variant">clean_hands</span>
</article>
<!-- Item 3: Parquinho -->
<article class="p-4 rounded-2xl bg-surface-container-low shadow-sm flex items-start justify-between gap-3 opacity-80 transition-all hover:opacity-100">
<div class="flex items-start gap-3">
<button aria-label="Desmarcar parquinho" class="mt-0.5 w-8 h-8 rounded-xl bg-[#3fae6a] text-white flex items-center justify-center shrink-0 shadow-sm active:scale-95">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant line-through font-semibold">10:15</span>
<div class="flex gap-1">
<span class="w-4 h-4 rounded-full bg-[#8B5CF6]/20 text-[#8B5CF6] text-[10px] flex items-center justify-center font-bold">S</span>
<span class="w-4 h-4 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] text-[10px] flex items-center justify-center font-bold">P</span>
</div>
</div>
<h3 class="font-label-lg text-label-lg text-on-surface-variant line-through font-bold">Brincadeira no parquinho</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-through">Sol matinal, corrida e água mineral fresquinha.</p>
</div>
</div>
<span class="material-symbols-outlined text-[20px] text-on-surface-variant">nature_people</span>
</article>
</section>
<!-- PERÍODO DA TARDE (CRITICAL & ONGOING) -->
<section class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary-container text-[20px]" style="font-variation-settings: 'FILL' 1;">wb_sunny</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">Tarde</h2>
<span class="w-2 h-2 rounded-full bg-primary-container animate-ping"></span>
</div>
<span class="font-label-sm text-label-sm text-primary font-bold bg-primary/10 px-2 py-0.5 rounded-full">Em Andamento</span>
</div>
<!-- Almoço Concluído com Alerta de Alergia -->
<article class="p-4 rounded-2xl bg-surface-container-low shadow-sm flex items-start justify-between gap-3 opacity-80">
<div class="flex items-start gap-3">
<button aria-label="Almoço finalizado" class="mt-0.5 w-8 h-8 rounded-xl bg-[#3fae6a] text-white flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant line-through font-semibold">12:30</span>
<span class="px-1.5 py-0.2 rounded bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold">ALERTA AMENDOIM</span>
</div>
<h3 class="font-label-lg text-label-lg text-on-surface-variant line-through font-bold">Almoço nutritivo</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-through">Cardápio 100% seguro conferido para Sofia.</p>
</div>
</div>
<span class="material-symbols-outlined text-[20px] text-on-surface-variant">soup_kitchen</span>
</article>
<!-- Soneca do Pedro Concluída -->
<article class="p-4 rounded-2xl bg-surface-container-low shadow-sm flex items-start justify-between gap-3 opacity-80">
<div class="flex items-start gap-3">
<button aria-label="Soneca finalizada" class="mt-0.5 w-8 h-8 rounded-xl bg-[#3fae6a] text-white flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-on-surface-variant line-through font-semibold">13:30</span>
<span class="w-4 h-4 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] text-[10px] flex items-center justify-center font-bold">P</span>
</div>
<h3 class="font-label-lg text-label-lg text-on-surface-variant line-through font-bold">Soneca da tarde (Pedro)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant line-through">Acordou bem-disposto e hidratado no quarto silencioso.</p>
</div>
</div>
<span class="material-symbols-outlined text-[20px] text-on-surface-variant">bedtime</span>
</article>
<!-- MEDICAMENTO OBRIGATÓRIO (CRÍTICO EM DESTAQUE) -->
<article class="p-space-md rounded-2xl bg-[#ffdad6]/40 shadow-md flex flex-col gap-space-sm relative overflow-hidden transition-all duration-300" id="med-card">
<div class="flex items-start justify-between">
<div class="flex items-center gap-2">
<span class="flex items-center justify-center w-8 h-8 rounded-xl bg-error text-on-error">
<span class="material-symbols-outlined text-[20px]">medication</span>
</span>
<div class="flex flex-col">
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-error text-on-error font-extrabold tracking-wide uppercase">14:00 • Obrigatório</span>
<span class="px-2 py-0.5 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] font-bold text-[11px]">Pedro (2 anos)</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-extrabold mt-0.5">Amoxicilina 5ml Susp. Oral</h3>
</div>
</div>
</div>
<div class="p-3 rounded-xl bg-surface-container-lowest/80 text-on-surface font-body-sm text-body-sm flex flex-col gap-1">
<div class="flex items-center gap-1.5 font-bold text-error">
<span class="material-symbols-outlined text-[16px]">priority_high</span>
<span>Instrução Médica dos Pais</span>
</div>
<p class="text-on-surface-variant">Agitar o frasco vigorosamente antes de dosar na seringa plástica. Administrar devagar na lateral da bochecha.</p>
</div>
<!-- Protocolo de Segurança e Ação de Confirmação Rápida -->
<div class="flex flex-col gap-2 pt-1">
<div class="flex items-center gap-1 text-[11px] text-on-error-container font-semibold">
<span class="material-symbols-outlined text-[16px] text-error">shield_locked</span>
<span>Exige dupla confirmação para segurança pediátrica</span>
</div>
<button class="w-full min-h-[52px] px-4 rounded-xl bg-error text-on-error font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-sm active:scale-[0.98] transition-transform" id="btn-open-med-modal">
<span class="material-symbols-outlined text-[22px]">vaccines</span>
<span>Confirmar que foi administrado</span>
</button>
</div>
</article>
<!-- Item 15:30: Massinha e Desenho -->
<article class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex items-start justify-between gap-3 active:bg-surface-container transition-colors cursor-pointer" onclick="toggleTask(this)">
<div class="flex items-start gap-3">
<div class="mt-0.5 w-8 h-8 rounded-xl bg-surface-container-highest text-transparent flex items-center justify-center shrink-0 transition-colors check-icon-box">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-primary font-bold">15:30</span>
<div class="flex gap-1">
<span class="w-4 h-4 rounded-full bg-[#8B5CF6]/20 text-[#8B5CF6] text-[10px] flex items-center justify-center font-bold">S</span>
<span class="w-4 h-4 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] text-[10px] flex items-center justify-center font-bold">P</span>
</div>
</div>
<h3 class="font-label-lg text-label-lg text-on-surface font-bold task-title">Atividade criativa: Massinha e desenho</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Mesa da sala protegida com toalha lavável.</p>
</div>
</div>
<span class="material-symbols-outlined text-[22px] text-primary-container">palette</span>
</article>
<!-- Item 16:30: Lanche -->
<article class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex items-start justify-between gap-3 active:bg-surface-container transition-colors cursor-pointer" onclick="toggleTask(this)">
<div class="flex items-start gap-3">
<div class="mt-0.5 w-8 h-8 rounded-xl bg-surface-container-highest text-transparent flex items-center justify-center shrink-0 transition-colors check-icon-box">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-primary font-bold">16:30</span>
<span class="px-1.5 py-0.2 rounded bg-tertiary-fixed text-on-tertiary-fixed text-[10px] font-bold">Sem Oleaginosas</span>
</div>
<h3 class="font-label-lg text-label-lg text-on-surface font-bold task-title">Lanche da tarde especial</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Iogurte integral batido com morango e biscoito de arroz.</p>
</div>
</div>
<span class="material-symbols-outlined text-[22px] text-secondary">bakery_dining</span>
</article>
<!-- Item 17:15: Banho -->
<article class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex items-start justify-between gap-3 active:bg-surface-container transition-colors cursor-pointer" onclick="toggleTask(this)">
<div class="flex items-start gap-3">
<div class="mt-0.5 w-8 h-8 rounded-xl bg-surface-container-highest text-transparent flex items-center justify-center shrink-0 transition-colors check-icon-box">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-sm text-label-sm text-primary font-bold">17:15</span>
<div class="flex gap-1">
<span class="w-4 h-4 rounded-full bg-[#8B5CF6]/20 text-[#8B5CF6] text-[10px] flex items-center justify-center font-bold">S</span>
<span class="w-4 h-4 rounded-full bg-[#0EA5E9]/20 text-[#0EA5E9] text-[10px] flex items-center justify-center font-bold">P</span>
</div>
</div>
<h3 class="font-label-lg text-label-lg text-on-surface font-bold task-title">Banho quentinho da tarde</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Troca para pijaminhas limpos e confortáveis.</p>
</div>
</div>
<span class="material-symbols-outlined text-[22px] text-primary">bathtub</span>
</article>
</section>
<!-- PERÍODO DA NOITE -->
<section class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-on-surface-variant text-[20px]" style="font-variation-settings: 'FILL' 1;">nightlight</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">Noite</h2>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold bg-surface-container-high px-2 py-0.5 rounded-full">Aguardando</span>
</div>
<!-- Item 18:30: Jantar -->
<article class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex items-start justify-between gap-3 active:bg-surface-container transition-colors cursor-pointer" onclick="toggleTask(this)">
<div class="flex items-start gap-3">
<div class="mt-0.5 w-8 h-8 rounded-xl bg-surface-container-highest text-transparent flex items-center justify-center shrink-0 transition-colors check-icon-box">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-primary font-bold">18:30</span>
<h3 class="font-label-lg text-label-lg text-on-surface font-bold task-title">Jantar leve</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sopa de mandioquinha e legumes macios em cubos.</p>
</div>
</div>
<span class="material-symbols-outlined text-[22px] text-on-surface-variant">dinner_dining</span>
</article>
<!-- Item 19:30: Historinha -->
<article class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex items-start justify-between gap-3 active:bg-surface-container transition-colors cursor-pointer" onclick="toggleTask(this)">
<div class="flex items-start gap-3">
<div class="mt-0.5 w-8 h-8 rounded-xl bg-surface-container-highest text-transparent flex items-center justify-center shrink-0 transition-colors check-icon-box">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-primary font-bold">19:30</span>
<h3 class="font-label-lg text-label-lg text-on-surface font-bold task-title">Leitura e desaceleração</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Luz suave, música calma e livro favorito.</p>
</div>
</div>
<span class="material-symbols-outlined text-[22px] text-on-surface-variant">auto_stories</span>
</article>
<!-- Item 20:00: Passagem do Bastão -->
<article class="p-4 rounded-2xl bg-surface-container-lowest shadow-sm flex items-start justify-between gap-3 active:bg-surface-container transition-colors cursor-pointer" onclick="toggleTask(this)">
<div class="flex items-start gap-3">
<div class="mt-0.5 w-8 h-8 rounded-xl bg-surface-container-highest text-transparent flex items-center justify-center shrink-0 transition-colors check-icon-box">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-primary font-bold">20:00</span>
<h3 class="font-label-lg text-label-lg text-on-surface font-bold task-title">Devolução aos pais / Passar bastão</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">Relatório do dia preenchido e recados alinhados.</p>
</div>
</div>
<span class="material-symbols-outlined text-[22px] text-primary">assignment_turned_in</span>
</article>
</section>
<!-- Delightful Celebration / Milestone Banner -->
<div class="mt-space-sm p-4 rounded-2xl bg-secondary-fixed/50 flex items-center gap-3 relative overflow-hidden shadow-sm">
<span class="flex items-center justify-center w-12 h-12 rounded-2xl bg-secondary-container text-on-secondary-container shrink-0">
<span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">military_tech</span>
</span>
<div class="flex flex-col">
<div class="flex items-center gap-1 font-label-md text-label-md font-bold text-on-secondary-container">
<span>Plantão Perfeito</span>
<span class="material-symbols-outlined text-[16px] text-secondary">star</span>
</div>
<p class="font-body-sm text-body-sm text-on-secondary-container leading-tight">Complete todos os cuidados para desbloquear o selo dourado no relatório enviado aos pais!</p>
</div>
</div>
</div>
<!-- Safety Double-Confirmation Modal (Medical Alert) -->
<div aria-modal="true" class="fixed inset-0 z-50 bg-[#185e5e]/40 backdrop-blur-sm flex items-end sm:items-center justify-center p-margin transition-opacity duration-200 hidden opacity-0" id="med-modal" role="dialog">
<div class="w-full max-w-sm rounded-3xl bg-surface-container-lowest p-space-lg shadow-2xl flex flex-col gap-space-md animate-in slide-in-from-bottom duration-300">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-10 h-10 rounded-2xl bg-error text-on-error flex items-center justify-center">
<span class="material-symbols-outlined text-[24px]">verified_user</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-error uppercase font-extrabold tracking-wider">Confirmação Dupla</span>
<h4 class="font-headline-sm text-headline-sm text-on-surface font-extrabold">Amoxicilina 5ml</h4>
</div>
</div>
<button aria-label="Fechar janela" class="w-9 h-9 rounded-full bg-surface-container flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high" id="btn-close-med-modal">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<div class="p-3 rounded-2xl bg-surface-container-low text-on-surface font-body-sm text-body-sm flex flex-col gap-2">
<div class="flex items-center gap-2 text-on-surface font-semibold">
<span class="material-symbols-outlined text-[18px] text-primary">child_care</span>
<span>Pedro • 2 anos • 14:00</span>
</div>
<p class="text-on-surface-variant">Por favor, certifique-se de que a dose de 5ml foi completamente ingerida e engolida antes de registrar.</p>
</div>
<!-- Action Buttons Optimized for 1-Hand Reach -->
<div class="flex flex-col gap-2 pt-1">
<button class="w-full min-h-[50px] rounded-2xl bg-[#3fae6a] text-white font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-md active:scale-95 transition-transform" id="btn-confirm-med-dosage">
<span class="material-symbols-outlined text-[22px]">check_circle</span>
<span>Sim, administrei agora (14:00)</span>
</button>
<button class="w-full min-h-[46px] rounded-2xl bg-transparent text-on-surface-variant font-label-md text-label-md hover:bg-surface-container transition-colors" id="btn-cancel-med">
          Cancelar e dosar mais tarde
        </button>
</div>
</div>
</div>
</div>
<!-- Client-side Interactions -->
<script>
  // Simple Filter Switching
  const filterChips = document.querySelectorAll('.filter-chip');
  filterChips.forEach(chip => {
    chip.addEventListener('click', () => {
      filterChips.forEach(c => {
        c.classList.remove('bg-primary', 'text-on-primary');
        c.classList.add('bg-surface-container', 'text-on-surface');
      });
      chip.classList.add('bg-primary', 'text-on-primary');
      chip.classList.remove('bg-surface-container', 'text-on-surface');
    });
  });

  // Toggle Standard Task Items
  function toggleTask(card) {
    const checkIconBox = card.querySelector('.check-icon-box');
    const title = card.querySelector('.task-title');
    const isChecked = checkIconBox.classList.contains('bg-[#3fae6a]');

    if (!isChecked) {
      checkIconBox.classList.remove('bg-surface-container-highest', 'text-transparent');
      checkIconBox.classList.add('bg-[#3fae6a]', 'text-white');
      title.classList.add('line-through', 'text-on-surface-variant');
      card.classList.add('opacity-75');
    } else {
      checkIconBox.classList.add('bg-surface-container-highest', 'text-transparent');
      checkIconBox.classList.remove('bg-[#3fae6a]', 'text-white');
      title.classList.remove('line-through', 'text-on-surface-variant');
      card.classList.remove('opacity-75');
    }
  }

  // Medication Modal Interactivity
  const openModalBtn = document.getElementById('btn-open-med-modal');
  const closeModalBtn = document.getElementById('btn-close-med-modal');
  const cancelModalBtn = document.getElementById('btn-cancel-med');
  const confirmMedBtn = document.getElementById('btn-confirm-med-dosage');
  const medModal = document.getElementById('med-modal');
  const medCard = document.getElementById('med-card');

  function openMedModal() {
    medModal.classList.remove('hidden');
    setTimeout(() => {
      medModal.classList.remove('opacity-0');
    }, 10);
  }

  function closeMedModal() {
    medModal.classList.add('opacity-0');
    setTimeout(() => {
      medModal.classList.add('hidden');
    }, 200);
  }

  if (openModalBtn) openModalBtn.addEventListener('click', openMedModal);
  if (closeModalBtn) closeModalBtn.addEventListener('click', closeMedModal);
  if (cancelModalBtn) cancelModalBtn.addEventListener('click', closeMedModal);

  // Confirm Medication
  if (confirmMedBtn) {
    confirmMedBtn.addEventListener('click', () => {
      closeMedModal();
      setTimeout(() => {
        medCard.innerHTML = `
          <div class="flex items-center justify-between p-2">
            <div class="flex items-center gap-3">
              <span class="flex items-center justify-center w-8 h-8 rounded-xl bg-[#3fae6a] text-white">
                <span class="material-symbols-outlined text-[20px]">check</span>
              </span>
              <div>
                <span class="font-label-sm text-label-sm text-on-surface-variant line-through font-semibold">14:00 • Pedro</span>
                <h3 class="font-label-lg text-label-lg text-on-surface-variant line-through font-bold">Amoxicilina 5ml Administrada</h3>
                <p class="font-body-sm text-body-sm text-primary font-bold">Confirmado às 14:02 pela cuidadora</p>
              </div>
            </div>
            <span class="material-symbols-outlined text-primary text-[24px]">verified</span>
          </div>
        `;
        medCard.className = "p-4 rounded-2xl bg-surface-container-low shadow-sm flex flex-col opacity-90 transition-all";
        
        // Update progress indication
        const pLabel = document.getElementById('progress-percentage-label');
        if (pLabel) pLabel.innerText = "50%";
      }, 250);
    });
  }
</script></main><nav class="fixed bottom-0 inset-x-0 z-50 pb-safe bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_-4px_16px_rgba(89,77,66,0.06)]" data-active-classes="text-primary-container font-label-lg"><div class="flex justify-around items-center h-16 px-space-xs max-w-md mx-auto"><a class="flex flex-col items-center justify-center flex-1 h-full min-w-[44px] min-h-[44px] text-on-surface-variant hover:text-on-surface transition-colors" data-path="home" href="index.php"><span class="material-symbols-outlined text-[24px]">home</span><span class="font-label-sm text-label-sm mt-0.5">Início</span></a><a class="flex flex-col items-center justify-center flex-1 h-full min-w-[44px] min-h-[44px] text-on-surface-variant hover:text-on-surface transition-colors" data-path="criancas" href="lista-criancas-mobile.php"><span class="material-symbols-outlined text-[24px]">child_care</span><span class="font-label-sm text-label-sm mt-0.5">Crianças</span></a><a class="flex flex-col items-center justify-center flex-1 h-full min-w-[44px] min-h-[44px] text-on-surface-variant hover:text-on-surface transition-colors" data-path="rotina" href="rotina-diaria-mobile.php"><span class="material-symbols-outlined text-[24px]">schedule</span><span class="font-label-sm text-label-sm mt-0.5">Rotina</span></a><a class="flex flex-col items-center justify-center flex-1 h-full min-w-[44px] min-h-[44px] text-on-surface-variant hover:text-on-surface transition-colors" data-path="agenda" href="agenda-semanal-mobile.php"><span class="material-symbols-outlined text-[24px]">calendar_month</span><span class="font-label-sm text-label-sm mt-0.5">Agenda</span></a></div></nav>
<?php include __DIR__ . '/includes/footer.php'; ?>
