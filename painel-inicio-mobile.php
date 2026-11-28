<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface antialiased flex flex-col min-h-screen"';
ob_start(); ?>
<meta content="mobile_tab" name="shell-type">

<style>@layer base{html,body{width:100%;margin:0;padding:0;}body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "tertiary-fixed": "#ffdad5", "surface-container-highest": "#f1dfd1", "primary": "#006a6a", "surface-variant": "#f1dfd1", "background": "#fff8f4", "surface-tint": "#006a6a", "on-primary-fixed-variant": "#004f50", "primary-fixed": "#87f4f3", "error-container": "#ffdad6", "on-error": "#ffffff", "secondary-container": "#fdc656", "on-tertiary-fixed": "#410000", "inverse-surface": "#392f25", "inverse-primary": "#69d7d7", "outline-variant": "#bcc9c8", "outline": "#6d7979", "error": "#ba1a1a", "primary-container": "#2ba5a5", "on-surface": "#231a11", "tertiary-container": "#e47566", "surface-bright": "#fff8f4", "on-tertiary-container": "#5d100a", "on-secondary-fixed-variant": "#5d4200", "secondary-fixed": "#ffdea4", "on-background": "#231a11", "on-primary-container": "#003434", "secondary-fixed-dim": "#f4be4e", "on-primary-fixed": "#002020", "on-primary": "#ffffff", "inverse-on-surface": "#ffeee0", "primary-fixed-dim": "#69d7d7", "on-surface-variant": "#3d4949", "surface-container-high": "#f7e5d6", "surface-container": "#fdebdc", "on-tertiary": "#ffffff", "on-tertiary-fixed-variant": "#7f2920", "tertiary-fixed-dim": "#ffb4a9", "secondary": "#7b5800", "surface-dim": "#e9d7c8", "surface": "#fff8f4", "on-secondary-fixed": "#261900", "on-secondary": "#ffffff", "surface-container-lowest": "#ffffff", "tertiary": "#9f4035", "surface-container-low": "#fff1e7", "on-error-container": "#93000a", "on-secondary-container": "#735200" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "space-xs": "0.25rem", "margin": "1rem", "margin-lg": "2.5rem", "margin-md": "1.5rem", "space-xl": "2rem", "space-sm": "0.5rem", "gutter": "1rem", "space-md": "1rem", "space-lg": "1.5rem", "gutter-lg": "2rem", "gutter-md": "1.5rem" }, fontFamily: { "body-sm": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "headline-sm": ["Nunito Sans"], "body-md": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "headline-md": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, fontSize: { "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "label-md": ["14px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }], "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "700" }], "label-lg": ["16px", { "lineHeight": "20px", "fontWeight": "700" }], "headline-xl-mobile": ["26px", { "lineHeight": "34px", "fontWeight": "800" }], "headline-lg": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "headline-xl": ["32px", { "lineHeight": "40px", "fontWeight": "800" }] } } } };</script>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 inset-x-0 z-50 bg-surface-container-lowest/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(89,77,66,0.05)] pt-safe"><div class="h-16 px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><img alt="Cuidar+ Logo" class="h-8 w-auto object-contain" src="assets/logo-cuidar-mais.png"><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary tracking-tight leading-none">Cuidar+</span><div class="flex items-center gap-1 mt-0.5"><span class="w-1.5 h-1.5 rounded-full bg-primary-container animate-pulse"></span><span class="font-label-sm text-label-sm text-on-surface-variant">Cuidado Ativo</span></div></div></div><div class="flex items-center gap-space-sm"><span class="hidden sm:inline font-headline-md text-headline-md text-on-surface">Home</span><a aria-label="Configurações e Perfil da Babá" class="relative flex items-center justify-center p-0.5 rounded-full hover:bg-surface-container transition-colors min-w-[44px] min-h-[44px]" data-path="configuracoes" href="index.php"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvVTjSUNd8A4fdWIeJyC6YsrkYMCROTveKeo99vHmF_BPSUuNZgxNH6YRDOnMkyM4qsQM3cHz_KXjQzcN-8xj3QCHvxiok6qhHBthP4pS-09t3SqpUw27EBZOYsn0UM_s2auViD-TSE1nYsIAbRW3zQhtsuyA-q6HnxgyKVrXUQyuMbkyQo5w90B8LtxbbbYHF1YSkn7koPNqbveVv4CWl1LnuORIofU4AOgif_NA"><span class="absolute bottom-1 right-1 w-2.5 h-2.5 rounded-full bg-secondary-container border border-surface-container-lowest"></span></a></div></div></header><main class="flex flex-col relative w-full pt-16 pb-20 bg-surface min-h-screen"><div class="flex flex-col w-full pb-8">
<!-- Saudação e Data (5 segundos glanceable) -->
<section class="px-margin pt-space-md pb-space-sm flex items-center justify-between">
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-headline-xl-mobile text-headline-xl-mobile text-on-surface tracking-tight">Bom dia, Cláudia!</span>
<span class="text-xl animate-bounce">☀️</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[16px] text-primary">calendar_today</span>
        Segunda-feira, 24 de Outubro
      </p>
</div>
<div class="bg-surface-container-high px-space-sm py-1 rounded-full flex items-center gap-1.5 shadow-sm">
<span class="w-2.5 h-2.5 rounded-full bg-primary-container animate-pulse"></span>
<span class="font-label-sm text-label-sm text-on-primary-fixed-variant">Plantão Ativo</span>
</div>
</section>
<!-- BLOCO DE ALERTAS IMPORTANTES (Alergias e Remédios Imediatos) -->
<section class="px-margin my-space-xs">
<div class="bg-error-container/40 rounded-xl p-space-md shadow-sm overflow-hidden relative">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-error"></div>
<div class="flex items-center justify-between mb-space-xs">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-error text-[20px]" style="font-variation-settings: 'FILL' 1;">crisis_alert</span>
<span class="font-label-md text-label-md text-on-error-container uppercase tracking-wide">Atenção Crítica de Hoje</span>
</div>
<span class="font-label-sm text-label-sm bg-error text-on-error px-2 py-0.5 rounded-full">2 avisos</span>
</div>
<div class="space-y-space-xs mt-2">
<!-- Alerta 1: Medicamento Pedro -->
<div class="bg-surface-container-lowest/90 rounded-lg p-space-sm flex items-start gap-space-sm shadow-sm">
<div class="w-8 h-8 rounded-full bg-error-container flex items-center justify-center shrink-0 text-error mt-0.5">
<span class="material-symbols-outlined text-[18px]">medication</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between gap-1">
<span class="font-label-md text-label-md text-on-surface font-bold truncate">Pedro (2 anos)</span>
<span class="font-label-sm text-label-sm px-1.5 py-0.5 rounded bg-error text-on-error shrink-0">14:00</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Amoxicilina 5ml pós-almoço <span class="text-error font-semibold">(Agitado antes de dar)</span>
</p>
</div>
</div>
<!-- Alerta 2: Alergia Sofia -->
<div class="bg-surface-container-lowest/90 rounded-lg p-space-sm flex items-start gap-space-sm shadow-sm">
<div class="w-8 h-8 rounded-full bg-error-container flex items-center justify-center shrink-0 text-error mt-0.5">
<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">warning</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between gap-1">
<span class="font-label-md text-label-md text-on-surface font-bold truncate">Sofia (4 anos)</span>
<span class="font-label-sm text-label-sm px-1.5 py-0.5 rounded bg-error-container text-on-error-container font-semibold">Severa</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Alergia severa a Amendoim e Castanhas. Não compartilhar lanches!
            </p>
</div>
</div>
</div>
</div>
</section>
<!-- Cartão de Resumo do Dia -->
<section class="px-margin my-space-xs">
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[22px]">family_restroom</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block">Cuidado Ativo</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">2 crianças (Sofia e Pedro)</span>
</div>
</div>
<span class="font-headline-sm text-headline-sm font-extrabold text-primary">42%</span>
</div>
<!-- Barra de Progresso Visual Dupla Suave -->
<div class="mt-space-md">
<div class="flex justify-between items-center mb-1">
<span class="font-body-sm text-body-sm text-on-surface-variant">Rotina diária</span>
<span class="font-label-sm text-label-sm text-primary font-bold">5 de 12 tarefas concluídas</span>
</div>
<div class="w-full h-3 bg-surface-container-highest rounded-full overflow-hidden flex">
<div class="h-full bg-primary-container rounded-l-full" style="width: 32%"></div>
<div class="h-full bg-secondary-container" style="width: 10%"></div>
<div class="h-full bg-surface-container-highest flex-1"></div>
</div>
<div class="flex items-center gap-space-md mt-2">
<div class="flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
<span class="font-body-sm text-body-sm text-on-surface-variant">4 Concluídas</span>
</div>
<div class="flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-full bg-secondary-container"></span>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 Em andamento</span>
</div>
<div class="flex items-center gap-1.5 ml-auto">
<span class="w-2.5 h-2.5 rounded-full bg-surface-variant"></span>
<span class="font-body-sm text-body-sm text-on-surface-variant">7 Restantes</span>
</div>
</div>
</div>
</div>
</section>
<!-- Carrossel de Crianças sob Cuidado -->
<section class="mt-space-md">
<div class="px-margin flex items-center justify-between mb-space-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Crianças no Turno</h2>
<a class="font-label-sm text-label-sm text-primary font-bold hover:underline" href="lista-criancas-mobile.php">Ver fichas completas</a>
</div>
<div class="flex gap-space-sm overflow-x-auto px-margin pt-1 pb-2 scroll-smooth">
<!-- Criança 1: Sofia -->
<div class="shrink-0 w-64 bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden flex flex-col justify-between">
<div class="flex items-start gap-space-sm">
<div class="relative">
<img class="w-12 h-12 rounded-full object-cover" data-alt="Portrait of an adorable 4-year-old Brazilian girl with curly dark hair and a cheerful gentle smile, wearing a comfortable soft lavender cotton shirt, in a brightly lit warm domestic playroom, soft bokeh background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuD3sDyFwx-lTh-iandz2UmA7Hj-BPVYBP1ClRnS-_0J0oRXTgwuiL9vm2SJmEW2Dyn-__dUycvlpGUZjPTIi-SMQjH1x_EG0Aa0l6DToTtjPzs4-xc2r3Ht-u4L4DG-0id1jD_mt4Sqs2EJfgCQV1YNJJoymAqKP-m6sVo6PKNM7-7ncOP74q4rDUPWICWQ-zSoQzaevRIqbzPZj4A-lRQhrLkfd8tEJjb3n2cHuuQ">
<span class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-surface-container-lowest flex items-center justify-center">
<span class="w-3.5 h-3.5 rounded-full bg-[#8B5CF6]"></span>
</span>
</div>
<div class="min-w-0 flex-1">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Sofia Silva</h3>
<span class="font-body-sm text-body-sm text-on-surface-variant">4 anos • Jardim I</span>
</div>
</div>
<div class="mt-space-md flex flex-wrap gap-1.5">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">report</span> Alergia
          </span>
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface-variant">
            Almoço 12:30
          </span>
</div>
</div>
<!-- Criança 2: Pedro -->
<div class="shrink-0 w-64 bg-surface-container-lowest rounded-xl p-space-md shadow-sm relative overflow-hidden flex flex-col justify-between">
<div class="flex items-start gap-space-sm">
<div class="relative">
<img class="w-12 h-12 rounded-full object-cover" data-alt="Portrait of an energetic 2-year-old toddler boy with light brown hair and curious sparkling eyes, wearing a cheerful sky blue polo shirt, sitting happily in an organized sunlit room, gentle morning sunbeams." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDiZ_3IK_f5gKNJy-QpNdbKNFQLBgduKLjoqpwpzmZgl9b9IHCtWQo9rsKOMeJdQ_4rD9n8MxUKssK49TUykbaYiIDCdSqXsgpNSWs9HxrULfIRe46_zKavI4Dckofq0oZ_nfydoAFCLMVS8sV8cTuFVAz6r7GupeG2vKcOeC7R10x83iGKUoIPXFHMxDp48_Ynq0W1K7K30224KN0cZTVldQIT5q8M3k5XtmX62W4">
<span class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-surface-container-lowest flex items-center justify-center">
<span class="w-3.5 h-3.5 rounded-full bg-[#0EA5E9]"></span>
</span>
</div>
<div class="min-w-0 flex-1">
<h3 class="font-label-lg text-label-lg text-on-surface truncate">Pedro Silva</h3>
<span class="font-body-sm text-body-sm text-on-surface-variant">2 anos • Berçário II</span>
</div>
</div>
<div class="mt-space-md flex flex-wrap gap-1.5">
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">alarm</span> Remédio 14h
          </span>
<span class="font-label-sm text-label-sm px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface-variant">
            Soneca 13:30
          </span>
</div>
</div>
<!-- Botão Rápido + Cadastrar -->
<button class="shrink-0 w-36 bg-surface-container-low hover:bg-surface-container-high transition-colors rounded-xl p-space-md flex flex-col items-center justify-center text-center gap-2 group min-h-[44px]" type="button" onclick="window.location.href='cadastro-crianca-desktop.php'">
<div class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center group-hover:scale-105 transition-transform">
<span class="material-symbols-outlined text-[24px]">add</span>
</div>
<span class="font-label-md text-label-md text-primary font-bold leading-tight">+ Cadastrar Criança</span>
</button>
</div>
</section>
<!-- Atalhos Rápidos com Grandes Alvos de Toque -->
<section class="px-margin mt-space-md">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs">Ações Rápidas</h2>
<div class="grid grid-cols-3 gap-space-sm">
<!-- Atalho 1: Checklist de Hoje -->
<button class="bg-surface-container-lowest hover:bg-surface-container-low transition-colors rounded-xl p-space-sm flex flex-col items-center text-center justify-center min-h-[84px] shadow-sm relative active:scale-95" type="button" onclick="window.location.href='rotina-diaria-mobile.php'">
<span class="absolute top-2 right-2 w-5 h-5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-[11px] flex items-center justify-center font-bold">7</span>
<div class="w-10 h-10 rounded-full bg-primary-fixed/30 text-primary flex items-center justify-center mb-1">
<span class="material-symbols-outlined text-[22px]">checklist</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface font-bold leading-tight">Checklist de Hoje</span>
</button>
<!-- Atalho 2: Adicionar Criança -->
<button class="bg-surface-container-lowest hover:bg-surface-container-low transition-colors rounded-xl p-space-sm flex flex-col items-center text-center justify-center min-h-[84px] shadow-sm active:scale-95" type="button" onclick="window.location.href='cadastro-crianca-desktop.php'">
<div class="w-10 h-10 rounded-full bg-secondary-fixed/50 text-secondary flex items-center justify-center mb-1">
<span class="material-symbols-outlined text-[22px]">person_add</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface font-bold leading-tight">Adicionar Criança</span>
</button>
<!-- Atalho 3: Nova Atividade -->
<button class="bg-primary text-on-primary hover:bg-on-primary-fixed-variant transition-colors rounded-xl p-space-sm flex flex-col items-center text-center justify-center min-h-[84px] shadow-sm active:scale-95" type="button" onclick="window.location.href='rotina-diaria-mobile.php'">
<div class="w-10 h-10 rounded-full bg-on-primary/20 text-on-primary flex items-center justify-center mb-1">
<span class="material-symbols-outlined text-[22px]">add_circle</span>
</div>
<span class="font-label-sm text-label-sm text-on-primary font-bold leading-tight">Nova Atividade</span>
</button>
</div>
</section>
<!-- Próximas Atividades (Timeline 24h) -->
<section class="px-margin mt-space-lg">
<div class="flex items-center justify-between mb-space-sm">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[20px]">upcoming</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Próximas Atividades</h2>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant font-semibold">Hoje</span>
</div>
<div class="space-y-space-xs">
<!-- Atividade 1: Alimentação 12:30 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md hover:bg-surface-container-low transition-colors">
<div class="flex flex-col items-center justify-center shrink-0 w-12 text-center">
<span class="font-headline-sm text-headline-sm text-on-surface font-extrabold leading-none">12:30</span>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">Almoço</span>
</div>
<div class="w-10 h-10 rounded-xl bg-secondary-fixed/40 text-on-secondary-fixed-variant flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">restaurant</span>
</div>
<div class="flex-1 min-w-0">
<h4 class="font-label-md text-label-md text-on-surface truncate font-bold">Almoço nutritivo</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">Sofia e Pedro • Legumes e franguinho</p>
</div>
<button aria-label="Marcar como concluído" class="w-11 h-11 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface-variant hover:bg-primary-container hover:text-on-primary transition-colors shrink-0" type="button">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
</div>
<!-- Atividade 2: Soneca 13:30 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md hover:bg-surface-container-low transition-colors">
<div class="flex flex-col items-center justify-center shrink-0 w-12 text-center">
<span class="font-headline-sm text-headline-sm text-on-surface font-extrabold leading-none">13:30</span>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">Descanso</span>
</div>
<div class="w-10 h-10 rounded-xl bg-primary-fixed/40 text-on-primary-fixed-variant flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">bedtime</span>
</div>
<div class="flex-1 min-w-0">
<h4 class="font-label-md text-label-md text-on-surface truncate font-bold">Soneca da tarde</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">Pedro • Quarto silencioso e naninha</p>
</div>
<button aria-label="Marcar como concluído" class="w-11 h-11 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface-variant hover:bg-primary-container hover:text-on-primary transition-colors shrink-0" type="button">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
</div>
<!-- Atividade 3: Medicamento 14:00 (Destaque Alerta Vermelho) -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md bg-error-container/20 relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-error"></div>
<div class="flex flex-col items-center justify-center shrink-0 w-12 text-center">
<span class="font-headline-sm text-headline-sm text-error font-extrabold leading-none">14:00</span>
<span class="font-label-sm text-label-sm text-error font-bold mt-0.5">Crítico</span>
</div>
<div class="w-10 h-10 rounded-xl bg-error text-on-error flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">medication</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center gap-1.5">
<h4 class="font-label-md text-label-md text-on-surface truncate font-bold">Amoxicilina (5ml)</h4>
<span class="font-label-sm text-label-sm px-1.5 py-0.2 rounded bg-error text-on-error font-bold text-[10px]">OBRIGATÓRIO</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">Pedro • Com auxílio de seringa dosadora</p>
</div>
<button aria-label="Confirmar administração de medicamento" class="w-11 h-11 rounded-full bg-error text-on-error flex items-center justify-center hover:opacity-90 transition-opacity shrink-0 shadow-sm" type="button">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
</div>
<!-- Atividade 4: Recreação 15:30 -->
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center gap-space-md hover:bg-surface-container-low transition-colors">
<div class="flex flex-col items-center justify-center shrink-0 w-12 text-center">
<span class="font-headline-sm text-headline-sm text-on-surface font-extrabold leading-none">15:30</span>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">Lazer</span>
</div>
<div class="w-10 h-10 rounded-xl bg-tertiary-fixed text-on-tertiary-fixed-variant flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">palette</span>
</div>
<div class="flex-1 min-w-0">
<h4 class="font-label-md text-label-md text-on-surface truncate font-bold">Desenho e Massinha</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">Sofia e Pedro • Mesa do parquinho externo</p>
</div>
<button aria-label="Marcar como concluído" class="w-11 h-11 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface-variant hover:bg-primary-container hover:text-on-primary transition-colors shrink-0" type="button">
<span class="material-symbols-outlined text-[20px]">check</span>
</button>
</div>
</div>
</section>
<!-- Dica de Cuidado Rápido (Momento de Acolhimento) -->
<section class="px-margin mt-space-md">
<div class="bg-surface-container-low rounded-xl p-space-md flex items-center gap-space-md shadow-sm">
<div class="w-9 h-9 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">lightbulb</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant flex-1 leading-snug">
        Lembrete carinhoso: hidratação a cada 40 minutos em dias quentes como hoje. Água fresca já na garrafinha térmica!
      </p>
</div>
</section>
</div></main><nav class="fixed bottom-0 inset-x-0 z-50 pb-safe bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_-4px_16px_rgba(89,77,66,0.06)]" data-active-classes="text-primary-container font-label-lg"><div class="flex justify-around items-center h-16 px-space-xs max-w-md mx-auto"><a aria-current="page" class="flex flex-col items-center justify-center flex-1 h-full min-w-[44px] min-h-[44px] transition-colors text-primary-container font-label-lg" data-path="home" href="index.php"><span class="material-symbols-outlined text-[24px]">home</span><span class="font-label-sm text-label-sm mt-0.5">Início</span></a><a class="flex flex-col items-center justify-center flex-1 h-full min-w-[44px] min-h-[44px] text-on-surface-variant hover:text-on-surface transition-colors" data-path="criancas" href="lista-criancas-mobile.php"><span class="material-symbols-outlined text-[24px]">child_care</span><span class="font-label-sm text-label-sm mt-0.5">Crianças</span></a><a class="flex flex-col items-center justify-center flex-1 h-full min-w-[44px] min-h-[44px] text-on-surface-variant hover:text-on-surface transition-colors" data-path="rotina" href="rotina-diaria-mobile.php"><span class="material-symbols-outlined text-[24px]">schedule</span><span class="font-label-sm text-label-sm mt-0.5">Rotina</span></a><a class="flex flex-col items-center justify-center flex-1 h-full min-w-[44px] min-h-[44px] text-on-surface-variant hover:text-on-surface transition-colors" data-path="agenda" href="agenda-semanal-mobile.php"><span class="material-symbols-outlined text-[24px]">calendar_month</span><span class="font-label-sm text-label-sm mt-0.5">Agenda</span></a></div></nav>
<?php include __DIR__ . '/includes/footer.php'; ?>
