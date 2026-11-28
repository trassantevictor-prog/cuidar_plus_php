<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface antialiased"';
ob_start(); ?>
<meta content="web_dashboard" name="shell-type"/>
<style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "error-container": "#ffdad6", "on-secondary-fixed-variant": "#5d4200", "surface-variant": "#f1dfd1", "on-primary": "#ffffff", "outline": "#6d7979", "on-tertiary-fixed": "#410000", "surface": "#fff8f4", "tertiary-container": "#e47566", "error": "#ba1a1a", "secondary-container": "#fdc656", "surface-dim": "#e9d7c8", "surface-container-high": "#f7e5d6", "on-tertiary-fixed-variant": "#7f2920", "on-surface": "#231a11", "surface-tint": "#006a6a", "tertiary-fixed-dim": "#ffb4a9", "primary-container": "#2ba5a5", "on-surface-variant": "#3d4949", "on-secondary": "#ffffff", "primary-fixed": "#87f4f3", "surface-bright": "#fff8f4", "on-tertiary-container": "#5d100a", "primary": "#006a6a", "on-secondary-fixed": "#261900", "surface-container-low": "#fff1e7", "on-secondary-container": "#735200", "surface-container-lowest": "#ffffff", "on-error": "#ffffff", "secondary-fixed": "#ffdea4", "surface-container-highest": "#f1dfd1", "on-tertiary": "#ffffff", "on-primary-container": "#003434", "on-primary-fixed-variant": "#004f50", "tertiary-fixed": "#ffdad5", "outline-variant": "#bcc9c8", "tertiary": "#9f4035", "on-primary-fixed": "#002020", "inverse-surface": "#392f25", "background": "#fff8f4", "surface-container": "#fdebdc", "on-error-container": "#93000a", "inverse-on-surface": "#ffeee0", "inverse-primary": "#69d7d7", "secondary-fixed-dim": "#f4be4e", "primary-fixed-dim": "#69d7d7", "on-background": "#231a11", "secondary": "#7b5800" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-xl": "2rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "gutter-md": "1.5rem", "margin-md": "1.5rem", "gutter": "1rem", "space-md": "1rem", "margin-lg": "2.5rem", "margin": "1rem", "gutter-lg": "2rem", "space-lg": "1.5rem" }, "fontFamily": { "label-lg": [ "Nunito Sans" ], "headline-xl-mobile": [ "Nunito Sans" ], "headline-lg-mobile": [ "Nunito Sans" ], "headline-lg": [ "Nunito Sans" ], "body-sm": [ "Nunito Sans" ], "body-lg": [ "Nunito Sans" ], "label-md": [ "Nunito Sans" ], "headline-xl": [ "Nunito Sans" ], "headline-sm": [ "Nunito Sans" ], "headline-md": [ "Nunito Sans" ], "body-md": [ "Nunito Sans" ], "label-sm": [ "Nunito Sans" ] }, "fontSize": { "label-lg": [ "16px", { "lineHeight": "20px", "fontWeight": "700" } ], "headline-xl-mobile": [ "26px", { "lineHeight": "34px", "fontWeight": "800" } ], "headline-lg-mobile": [ "24px", { "lineHeight": "32px", "fontWeight": "700" } ], "headline-lg": [ "28px", { "lineHeight": "36px", "fontWeight": "700" } ], "body-sm": [ "12px", { "lineHeight": "16px", "fontWeight": "400" } ], "body-lg": [ "16px", { "lineHeight": "24px", "fontWeight": "400" } ], "label-md": [ "14px", { "lineHeight": "18px", "fontWeight": "600" } ], "headline-xl": [ "32px", { "lineHeight": "40px", "fontWeight": "800" } ], "headline-sm": [ "18px", { "lineHeight": "24px", "fontWeight": "600" } ], "headline-md": [ "22px", { "lineHeight": "28px", "fontWeight": "700" } ], "body-md": [ "14px", { "lineHeight": "20px", "fontWeight": "400" } ], "label-sm": [ "12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" } ] } } } };</script>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-low z-50 flex flex-col justify-between py-space-lg shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col gap-space-lg"><div class="px-space-lg flex items-center gap-space-sm"><div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm"><span class="material-symbols-outlined text-[24px]">search_off</span></div><div><span class="font-headline-sm text-headline-sm text-primary tracking-tight font-bold block">Cuidar+</span><span class="font-label-sm text-label-sm text-on-surface-variant block">Gestão Infantil</span></div></div><nav class="flex flex-col gap-space-xs px-space-md" data-active-classes="bg-primary-container text-on-primary-container font-bold"><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="painel" href="painel-inicio-mobile.php"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-label-md text-label-md">Painel</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="criancas" href="lista-criancas-mobile.php"><span class="material-symbols-outlined text-[20px]">child_care</span><span class="font-label-md text-label-md">Crianças</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="rotina-diaria" href="rotina-diaria-mobile.php"><span class="material-symbols-outlined text-[20px]">schedule</span><span class="font-label-md text-label-md">Rotina Diária</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="agenda" href="agenda-semanal-mobile.php"><span class="material-symbols-outlined text-[20px]">event_available</span><span class="font-label-md text-label-md">Agenda</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="relatorios" href="painel-inicio-mobile.php"><span class="material-symbols-outlined text-[20px]">bar_chart</span><span class="font-label-md text-label-md">Relatórios</span></a></nav></div><div class="px-space-md flex flex-col gap-space-sm"><div class="bg-surface-container rounded-xl p-space-md flex flex-col gap-space-xs"><div class="flex items-center gap-space-xs text-secondary"><span class="material-symbols-outlined text-[18px]">info</span><span class="font-label-sm text-label-sm font-bold">Turno Atual</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">07:30 - 16:30 • Turma Girassol</p></div><div class="flex items-center justify-between px-space-sm pt-space-xs"><span class="font-label-sm text-label-sm text-on-surface-variant">v2.4 CareCloud</span><button aria-label="Configurações" class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[18px]">settings</span></button></div></div></aside><div class="pl-72"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 px-gutter-lg flex items-center justify-between"><div class="flex items-center gap-space-md"><div class="relative flex items-center"><span class="material-symbols-outlined absolute left-space-md text-outline pointer-events-none text-[20px]">search</span><input class="w-80 h-10 pl-10 pr-space-md bg-surface-container-lowest rounded-full font-body-sm text-body-sm text-on-surface placeholder:text-outline outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Buscar criança, turma ou atividade..." type="text"/></div></div><div class="flex items-center gap-space-lg"><nav class="hidden xl:flex items-center gap-space-sm" data-active-classes="bg-primary-container text-on-primary-container font-bold rounded-full"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="painel" href="painel-inicio-mobile.php">Painel</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="criancas" href="lista-criancas-mobile.php">Crianças</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="rotina-diaria" href="rotina-diaria-mobile.php">Rotina Diária</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="agenda" href="agenda-semanal-mobile.php">Agenda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="relatorios" href="painel-inicio-mobile.php">Relatórios</a></nav><div class="h-6 w-[1px] bg-outline-variant hidden xl:block"></div><div class="flex items-center gap-space-sm"><button aria-label="Notificações" class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors relative" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-tertiary"></span></button><button aria-label="Mensagens de responsáveis" class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">chat_bubble</span></button></div><div class="flex items-center gap-space-md pl-space-xs"><div class="text-right hidden sm:block"><span class="font-label-md text-label-md text-on-surface font-bold block leading-none">Tia Camila</span><span class="font-label-sm text-label-sm text-primary block mt-0.5">Cuidadora Líder</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 w-full min-h-screen bg-surface px-margin-lg py-gutter-lg"><div class="flex flex-col w-full">
<!-- Top Command & Breadcrumb Strip -->
<div class="flex flex-col xl:flex-row xl:items-center justify-between gap-space-md mb-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="hover:text-primary transition-colors cursor-pointer">Crianças</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="hover:text-primary transition-colors cursor-pointer">Nova Criança</span>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
<span class="font-bold text-on-surface">Cadastro Completo</span>
</div>
<div class="flex flex-wrap items-center gap-space-sm mt-1">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-black tracking-tight">Cadastro da Criança</h1>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm shadow-sm">
<span class="material-symbols-outlined text-[16px]">visibility</span>
          Visão Panorâmica (4 Etapas)
        </span>
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm">
<span class="relative flex h-2 w-2">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
<span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
</span>
          Preenchimento em Tempo Real • 75% Completo
        </div>
</div>
</div>
<!-- Global CTA Buttons -->
<div class="flex flex-wrap items-center gap-space-sm">
<button class="h-12 px-space-md rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container-high font-label-md text-label-md flex items-center gap-2 transition-all shadow-sm active:scale-95" type="button">
<span class="material-symbols-outlined text-[20px] text-outline">save</span>
        Salvar Rascunho
      </button>
<button class="h-12 px-space-md rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container-high font-label-md text-label-md flex items-center gap-2 transition-all shadow-sm active:scale-95" type="button" onclick="window.print()">
<span class="material-symbols-outlined text-[20px] text-secondary">picture_as_pdf</span>
        Exportar Ficha em PDF
      </button>
<button class="h-12 px-space-lg rounded-xl bg-primary-container text-on-primary font-label-md text-label-md flex items-center gap-2 hover:bg-primary shadow-md hover:shadow-lg transition-all active:scale-95" type="button">
<span class="material-symbols-outlined text-[20px]">verified</span>
        Concluir &amp; Publicar Perfil
      </button>
</div>
</div>
<!-- Interactive Stepper Track -->
<div class="w-full bg-surface-container-lowest rounded-2xl p-space-md mb-space-lg shadow-sm">
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-space-md relative">
<!-- Step 1 -->
<div class="flex items-center gap-space-md p-space-sm rounded-xl bg-primary/5">
<div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm flex-shrink-0">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm text-primary font-bold">ETAPA 01</span>
<span class="text-[10px] bg-primary-fixed text-on-primary-fixed px-1.5 py-0.5 rounded-full font-bold">CONCLUÍDO</span>
</div>
<p class="font-label-md text-label-md text-on-surface truncate">Dados Básicos &amp; Perfil</p>
</div>
</div>
<!-- Step 2 -->
<div class="flex items-center gap-space-md p-space-sm rounded-xl bg-primary/5">
<div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm flex-shrink-0">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm text-primary font-bold">ETAPA 02</span>
<span class="text-[10px] bg-primary-fixed text-on-primary-fixed px-1.5 py-0.5 rounded-full font-bold">CONCLUÍDO</span>
</div>
<p class="font-label-md text-label-md text-on-surface truncate">Rotina, Sono &amp; Dieta</p>
</div>
</div>
<!-- Step 3 -->
<div class="flex items-center gap-space-md p-space-sm rounded-xl bg-tertiary-fixed/40">
<div class="w-10 h-10 rounded-xl bg-tertiary flex items-center justify-center text-on-tertiary shadow-sm flex-shrink-0 animate-pulse">
<span class="material-symbols-outlined text-[20px]">emergency_home</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm text-tertiary font-bold">ETAPA 03</span>
<span class="text-[10px] bg-tertiary-container text-on-tertiary-container px-1.5 py-0.5 rounded-full font-bold">EM EDIÇÃO</span>
</div>
<p class="font-label-md text-label-md text-on-surface truncate">Saúde &amp; Alergias Críticas</p>
</div>
</div>
<!-- Step 4 -->
<div class="flex items-center gap-space-md p-space-sm rounded-xl bg-surface-container-high/40">
<div class="w-10 h-10 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface-variant flex-shrink-0">
<span class="material-symbols-outlined text-[20px]">contact_phone</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">ETAPA 04</span>
<span class="text-[10px] bg-surface-variant text-on-surface-variant px-1.5 py-0.5 rounded-full font-bold">REVISÃO</span>
</div>
<p class="font-label-md text-label-md text-on-surface truncate">Rede de Apoio &amp; Guardiões</p>
</div>
</div>
</div>
</div>
<!-- 4-Column Stepper Board Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 2xl:grid-cols-4 gap-space-md items-start">
<!-- ================= COLUMN 1: DADOS BÁSICOS ================= -->
<div class="flex flex-col gap-space-md bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm">
<div class="flex items-center justify-between pb-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">1</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Identificação</h2>
</div>
<span class="material-symbols-outlined text-primary text-[22px]">check_circle</span>
</div>
<!-- Avatar Preview with upload badge -->
<div class="flex flex-col items-center justify-center p-space-md bg-surface-container-low rounded-xl relative group">
<div class="relative w-24 h-24 rounded-full overflow-hidden shadow-md">
<img class="w-full h-full object-cover" data-alt="Close up tender portrait of a sweet 4-year-old girl named Sofia with curly light brown hair, smiling gently wearing a cozy mint green cardigan in a warm naturally lit playroom with soft boho wooden toys in the background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDN_FfMoCDLjEdqfNDsH2HM7bi5UgoYGc0IzAVNrZ_AeEc9cE1B_qwGUiBFDB-RDdcbVt217hhTD28368GPzPzmJb1MrtJ5ujtuY0YRs8bPypX32DBnuAxCmC9tOODdm0y-lTdXTCyV3A6agH2Bb-49_C11F6JTt-kkmK1URPQJlJ5H4YP-kAioqXlYbKEfr5fbKUk4mxDHnOeTIISm0Bg-O998bGHqTMr5-15hTyk"/>
<button aria-label="Alterar foto da criança" class="absolute inset-0 bg-on-surface/50 opacity-0 group-hover:opacity-100 flex items-center justify-center text-on-primary transition-opacity backdrop-blur-xs" type="button">
<span class="material-symbols-outlined text-[24px]">photo_camera</span>
</button>
</div>
<div class="mt-space-sm text-center">
<span class="font-label-md text-label-md text-on-surface font-bold block">Sofia Helena Mendes</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">4 anos • Turma Girassol</span>
</div>
<button class="mt-2 text-primary font-label-sm text-label-sm hover:underline flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">edit</span>
          Trocar Foto Oficial
        </button>
</div>
<!-- Form Inputs -->
<div class="flex flex-col gap-space-sm">
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Nome Completo</label>
<div class="relative">
<input class="w-full h-11 px-space-md bg-surface-container-low rounded-xl font-body-md text-body-md text-on-surface outline-none focus:ring-2 focus:ring-primary/20" type="text" value="Sofia Helena Mendes"/>
<span class="material-symbols-outlined absolute right-3 top-2.5 text-primary text-[18px]">verified_user</span>
</div>
</div>
<div class="grid grid-cols-2 gap-space-sm">
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Apelido Preferido</label>
<div class="relative">
<input class="w-full h-11 px-space-md bg-surface-container-low rounded-xl font-body-md text-body-md text-on-surface outline-none focus:ring-2 focus:ring-primary/20" type="text" value="Sofi"/>
</div>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Tratamento</label>
<div class="h-11 px-space-md bg-surface-container-low rounded-xl flex items-center text-secondary font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[16px] mr-1">favorite</span> Carinhoso
            </div>
</div>
</div>
<div class="grid grid-cols-2 gap-space-sm">
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Data de Nasc.</label>
<input class="w-full h-11 px-space-md bg-surface-container-low rounded-xl font-body-md text-body-md text-on-surface outline-none" type="text" value="18/04/2020"/>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Gênero</label>
<input class="w-full h-11 px-space-md bg-surface-container-low rounded-xl font-body-md text-body-md text-on-surface outline-none" readonly="" type="text" value="Feminino"/>
</div>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Paleta de Identificação na Turma</label>
<div class="flex items-center gap-2">
<button class="flex-1 py-1.5 px-2 rounded-lg bg-surface-container-highest text-on-surface flex items-center justify-center gap-1.5 text-[11px] font-bold shadow-xs" type="button">
<span class="w-3.5 h-3.5 rounded-full bg-secondary"></span>
              Lavanda/Mel
            </button>
<button class="py-1.5 px-2 rounded-lg bg-surface-container-low text-on-surface-variant flex items-center gap-1 text-[11px]" type="button">
<span class="w-3.5 h-3.5 rounded-full bg-primary-container"></span>
              Turquesa
            </button>
<button class="py-1.5 px-2 rounded-lg bg-surface-container-low text-on-surface-variant flex items-center gap-1 text-[11px]" type="button">
<span class="w-3.5 h-3.5 rounded-full bg-tertiary-container"></span>
              Pêssego
            </button>
</div>
</div>
<div class="p-space-sm bg-surface-container-low rounded-xl flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">badge</span>
<div>
<p class="font-label-sm text-label-sm text-on-surface font-bold leading-none">Certidão / CPF</p>
<p class="font-body-sm text-[11px] text-on-surface-variant">542.***.***-09</p>
</div>
</div>
<span class="font-label-sm text-[11px] text-primary bg-primary/10 px-2 py-0.5 rounded-full font-bold">Validado</span>
</div>
</div>
</div>
<!-- ================= COLUMN 2: ROTINA & HÁBITOS ================= -->
<div class="flex flex-col gap-space-md bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm">
<div class="flex items-center justify-between pb-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">2</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Rotina &amp; Sono</h2>
</div>
<span class="material-symbols-outlined text-primary text-[22px]">check_circle</span>
</div>
<!-- Schedule Block Visualizer -->
<div class="flex flex-col gap-space-sm">
<!-- Morning -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="flex items-center gap-1 font-label-sm text-label-sm text-secondary font-bold">
<span class="material-symbols-outlined text-[16px]">wb_sunny</span>
              Chegada &amp; Café da Manhã
            </span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">07:30</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Despertar tranquilo, café nutritivo com mamão, banana e pãozinho integral com queijo branco.</p>
</div>
<!-- Nap time -->
<div class="p-space-sm rounded-xl bg-primary-fixed/20 flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<span class="flex items-center gap-1 font-label-sm text-label-sm text-primary font-bold">
<span class="material-symbols-outlined text-[16px]">bedtime</span>
              Soneca Obrigatória
            </span>
<span class="font-label-sm text-label-sm text-primary font-bold">13:00 - 14:30</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface">Necessita de quarto escuro, ar condicionado a 24°C e máquina de som suave (ruído branco).</p>
<div class="flex items-center gap-1.5 mt-1 text-[11px] font-bold text-primary bg-surface-container-lowest/80 px-2.5 py-1 rounded-lg w-max">
<span class="material-symbols-outlined text-[14px]">toys</span>
            Naninha de Coelhinho azul no berço
          </div>
</div>
<!-- Meals & Palate -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-2">
<span class="flex items-center gap-1 font-label-sm text-label-sm text-on-surface font-bold">
<span class="material-symbols-outlined text-[16px] text-tertiary">restaurant</span>
            Alimentação &amp; Paladar
          </span>
<div class="flex flex-col gap-1 text-body-sm text-on-surface-variant">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-primary">thumb_up</span>
<span><strong>Favorito:</strong> Purê de batata com franguinho desfiado e cenourinha cozida.</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-error">thumb_down</span>
<span><strong>Recusa:</strong> Não aceita beterraba crua e molhos apimentados.</span>
</div>
</div>
</div>
<!-- Hygiene & Care -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-1.5">
<span class="flex items-center gap-1 font-label-sm text-label-sm text-on-surface font-bold">
<span class="material-symbols-outlined text-[16px] text-primary">clean_hands</span>
            Higiene &amp; Cuidados Físicos
          </span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Desfraldada diurna há 6 meses. Lembrar de ir ao banheiro a cada 2 horas. Escovação com pasta com flúor infantil após almoço.</p>
</div>
<!-- Visual routine chart widget -->
<div class="p-space-sm rounded-xl bg-surface-container-high/50 flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">equalizer</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">Score de Adaptação</span>
</div>
<span class="font-label-sm text-label-sm text-primary font-bold">Excelente (94%)</span>
</div>
</div>
</div>
<!-- ================= COLUMN 3: SAÚDE & ALERGIAS (ALERTA VISUAL) ================= -->
<div class="flex flex-col gap-space-md bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm relative overflow-hidden">
<!-- Glow background tint for urgency -->
<div class="absolute -top-12 -right-12 w-32 h-32 rounded-full bg-error/10 blur-xl pointer-events-none"></div>
<div class="flex items-center justify-between pb-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-tertiary-container flex items-center justify-center text-on-tertiary font-bold text-label-md">3</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Saúde &amp; Alergias</h2>
</div>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-[11px] font-bold">
<span class="material-symbols-outlined text-[14px]">priority_high</span>
          Alerta Máximo
        </span>
</div>
<!-- Critical Allergy Callout Banner -->
<div class="p-space-md rounded-xl bg-error-container text-on-error-container flex flex-col gap-space-xs shadow-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-error text-[24px]">warning</span>
<span class="font-label-lg text-label-lg font-black tracking-tight text-error">ALERTA SEVERO: CHOQUE</span>
</div>
<p class="font-body-sm text-body-sm font-bold text-on-surface">
          Alergia Gravíssima a Amendoim, Nozes, Castanhas e traços de oleaginosas.
        </p>
<p class="font-body-sm text-[12px] opacity-90">
          Risco de anafilaxia por contato ou inalação cruzada. Não permitir consumo de bolos industriais sem laudo.
        </p>
</div>
<!-- Emergency Medical Protocol & Kit -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-2">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-tertiary">medical_services</span>
            Kit de Urgência Anafilática
          </span>
<span class="text-[10px] bg-tertiary-fixed text-on-tertiary-fixed px-2 py-0.5 rounded-full font-bold">MOCHILA</span>
</div>
<div class="p-2.5 rounded-lg bg-surface-container-lowest flex items-start gap-2 shadow-xs">
<span class="material-symbols-outlined text-tertiary text-[20px] mt-0.5">vaccines</span>
<div>
<p class="font-label-sm text-label-sm font-bold text-on-surface">Epipen Infantil 0.15mg</p>
<p class="font-body-sm text-[11px] text-on-surface-variant">Bolso lateral direito da mochila com trava térmica. Validade: 11/2025.</p>
</div>
</div>
<button class="w-full h-10 rounded-xl bg-tertiary text-on-tertiary font-label-sm text-label-sm font-bold flex items-center justify-center gap-1.5 hover:bg-tertiary/90 transition-all shadow-sm" type="button" onclick="window.location.href='prescricao-conduta.php'">
<span class="material-symbols-outlined text-[18px]">e911_emergency</span>
          Ver Protocolo de Choque
        </button>
</div>
<!-- Current Medications -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-2">
<span class="font-label-sm text-label-sm text-on-surface font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">medication</span>
          Medicação em Curso
        </span>
<div class="p-2.5 rounded-lg bg-surface-container-lowest flex items-center justify-between shadow-xs">
<div>
<p class="font-label-sm text-label-sm font-bold text-on-surface">Amoxicilina 250mg/5ml</p>
<p class="font-body-sm text-[11px] text-on-surface-variant">5ml de 8 em 8h (Término em 3 dias)</p>
</div>
<span class="font-label-sm text-[11px] text-secondary font-bold bg-secondary-container/40 px-2 py-1 rounded-md">
            Próx: 14:00
          </span>
</div>
</div>
<!-- Pediatrician Information -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<div class="w-9 h-9 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
<span class="material-symbols-outlined text-[20px]">stethoscope</span>
</div>
<div>
<p class="font-label-sm text-label-sm font-bold text-on-surface">Dr. Marcelo Ramos</p>
<p class="font-body-sm text-[11px] text-on-surface-variant">Pediatra • CRM 142.890</p>
</div>
</div>
<a class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-on-surface hover:text-primary transition-colors" href="tel:11988887777">
<span class="material-symbols-outlined text-[18px]">phone</span>
</a>
</div>
</div>
<!-- ================= COLUMN 4: REDE DE APOIO & CONTATOS ================= -->
<div class="flex flex-col gap-space-md bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm">
<div class="flex items-center justify-between pb-space-sm">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-variant flex items-center justify-center text-on-surface-variant font-bold text-label-md">4</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">Rede de Apoio</h2>
</div>
<span class="font-label-sm text-[11px] bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-full font-bold">Revisão</span>
</div>
<!-- Contacts List -->
<div class="flex flex-col gap-space-sm">
<!-- Primary Contact: Mother -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-1.5 hover:bg-surface-container-high transition-colors">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="w-7 h-7 rounded-full bg-primary-container text-on-primary flex items-center justify-center text-[12px] font-bold">M</span>
<div>
<span class="font-label-sm text-label-sm text-on-surface font-bold block leading-tight">Mariana Mendes</span>
<span class="font-body-sm text-[11px] text-primary font-bold">Mãe • Guardiã Titular</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-[18px]" title="Autorizado Retirada">verified</span>
</div>
<div class="flex items-center justify-between pt-1">
<span class="font-body-sm text-[12px] text-on-surface-variant">(11) 98765-4321</span>
<span class="text-[10px] bg-surface-container-lowest px-2 py-0.5 rounded text-on-surface font-bold">Retirada Livre</span>
</div>
</div>
<!-- Secondary Contact: Father -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-1.5 hover:bg-surface-container-high transition-colors">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center text-[12px] font-bold">P</span>
<div>
<span class="font-label-sm text-label-sm text-on-surface font-bold block leading-tight">Carlos Eduardo Mendes</span>
<span class="font-body-sm text-[11px] text-secondary font-bold">Pai • Guardião</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-[18px]" title="Autorizado Retirada">verified</span>
</div>
<div class="flex items-center justify-between pt-1">
<span class="font-body-sm text-[12px] text-on-surface-variant">(11) 98123-4567</span>
<span class="text-[10px] bg-surface-container-lowest px-2 py-0.5 rounded text-on-surface font-bold">Retirada Livre</span>
</div>
</div>
<!-- Caregiver / Nanny -->
<div class="p-space-sm rounded-xl bg-primary-fixed/20 flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center text-[12px] font-bold">B</span>
<div>
<span class="font-label-sm text-label-sm text-on-surface font-bold block leading-tight">Ana Lúcia Ferreira</span>
<span class="font-body-sm text-[11px] text-primary font-bold">Babá Particular</span>
</div>
</div>
<span class="text-[10px] bg-primary text-on-primary px-1.5 py-0.5 rounded-full font-bold">Diário Ativo</span>
</div>
<p class="font-body-sm text-[11px] text-on-surface-variant">Acesso compartilhado para fotos, recados diários e registro de refeições.</p>
</div>
<!-- Additional Emergency Kin -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-outline text-[20px]">person_alert</span>
<div>
<p class="font-label-sm text-label-sm font-bold text-on-surface">Avó Helena</p>
<p class="font-body-sm text-[11px] text-on-surface-variant">Emergência: (11) 97777-8888</p>
</div>
</div>
<span class="text-[10px] bg-surface-container-highest px-2 py-0.5 rounded font-bold text-on-surface-variant">Suplente</span>
</div>
<!-- Security & Privacy Tag -->
<div class="p-space-sm rounded-xl bg-surface-container-high/60 flex items-start gap-2">
<span class="material-symbols-outlined text-primary text-[18px] mt-0.5">lock</span>
<p class="font-body-sm text-[11px] text-on-surface-variant leading-relaxed">
            Dados protegidos com criptografia. Acesso a relatórios restrito exclusivamente a pessoas com biometria ou PIN validados na recepção.
          </p>
</div>
</div>
</div>
</div>
<!-- Bottom Contextual Quick Bar -->
<div class="mt-space-lg w-full bg-surface-container-low rounded-2xl p-space-md flex flex-col md:flex-row items-center justify-between gap-space-md shadow-xs">
<div class="flex items-center gap-space-md">
<div class="w-10 h-10 rounded-xl bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[22px]">history_edu</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface font-bold">Histórico de Alterações</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Última edição salva há 2 minutos por Camila (Cuidadora Líder).</p>
</div>
</div>
<div class="flex items-center gap-space-sm w-full md:w-auto justify-end">
<button class="px-space-md py-2.5 rounded-xl bg-surface-container-lowest text-on-surface font-label-md text-label-md hover:bg-surface-container-high transition-colors" type="button" onclick="window.location.href='perfil-crianca.php'">
        Pré-visualizar Perfil Completo
      </button>
<button class="px-space-md py-2.5 rounded-xl bg-primary text-on-primary font-label-md text-label-md hover:bg-primary/90 shadow-sm flex items-center gap-1.5 transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">send_time_extension</span>
        Confirmar Dados &amp; Salvar
      </button>
</div>
</div>
</div></main></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
