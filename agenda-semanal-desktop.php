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
<!-- Top Section: Breadcrumb & Main Header Controls -->
<div class="flex flex-col gap-space-md mb-space-lg">
<!-- Breadcrumb -->
<nav class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="#">
<span class="material-symbols-outlined text-[16px]">home</span>
        Início
      </a>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
<span class="hover:text-primary transition-colors cursor-pointer">Agenda</span>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
<span class="text-on-surface font-bold">Agenda Semanal</span>
</nav>
<!-- Header Action Bar -->
<div class="flex flex-col xl:flex-row xl:items-center justify-between gap-space-md">
<div>
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Agenda Semanal</h1>
<span class="bg-secondary-fixed text-on-secondary-fixed px-2.5 py-0.5 rounded-full font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-secondary"></span>
            Semana 43
          </span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-0.5">
          Compromissos, consultas pediátricas, vacinas e rotinas escolares integradas.
        </p>
</div>
<!-- Quick Action Buttons -->
<div class="flex items-center gap-space-sm flex-wrap">
<button class="h-12 px-space-md bg-surface-container-lowest hover:bg-surface-container text-primary font-label-md text-label-md rounded-xl flex items-center gap-space-xs shadow-sm transition-all active:scale-[0.98]" type="button">
<span class="material-symbols-outlined text-[20px]">file_download</span>
          Exportar Agenda
        </button>
<button class="h-12 px-space-lg bg-primary hover:bg-[#238A8A] text-on-primary font-label-md text-label-md rounded-xl flex items-center gap-space-xs shadow-md transition-all active:scale-[0.98]" id="btnNovoCompromisso" type="button" onclick="window.location.href='novo-compromisso-desktop.php'">
<span class="material-symbols-outlined text-[20px]">add</span>
          Novo Compromisso
        </button>
</div>
</div>
<!-- Navigation, View Switcher & Children Filters Bar -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<!-- Date Navigation & View Toggle -->
<div class="flex items-center gap-space-md flex-wrap">
<!-- Date Navigator -->
<div class="flex items-center bg-surface-container-low rounded-xl p-1">
<button class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface hover:bg-surface-container-highest transition-colors" title="Semana anterior" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_left</span>
</button>
<div class="px-space-md flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">calendar_month</span>
<span class="font-label-md text-label-md text-on-surface font-bold">24 a 30 de Outubro de 2024</span>
</div>
<button class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface hover:bg-surface-container-highest transition-colors" title="Próxima semana" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</button>
</div>
<button class="h-10 px-space-md rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-colors" type="button">
          Hoje
        </button>
<!-- View Mode Segmented Controls -->
<div class="flex items-center bg-surface-container-low p-1 rounded-xl">
<button class="px-space-md py-1.5 rounded-lg font-label-sm text-label-sm font-bold bg-primary text-on-primary shadow-sm transition-all" type="button">
            Semana
          </button>
<button class="px-space-md py-1.5 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:text-on-surface transition-all" type="button">
            Mês
          </button>
<button class="px-space-md py-1.5 rounded-lg font-label-sm text-label-sm text-on-surface-variant hover:text-on-surface transition-all" type="button">
            Dia
          </button>
</div>
</div>
<!-- Child Selector Chips -->
<div class="flex items-center gap-space-xs flex-wrap">
<span class="font-label-sm text-label-sm text-on-surface-variant mr-1">Filtrar Criança:</span>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm font-bold bg-primary-container text-on-primary-container shadow-sm flex items-center gap-1.5 transition-all" type="button">
<span class="material-symbols-outlined text-[16px]">groups</span>
          Todas as Crianças (2)
        </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm font-bold bg-surface-container-high hover:bg-surface-container-highest text-on-surface transition-all flex items-center gap-2" type="button">
<span class="w-2.5 h-2.5 rounded-full bg-[#8B5CF6]"></span>
          Sofia Helena (4a)
        </button>
<button class="px-3.5 py-1.5 rounded-full font-label-sm text-label-sm font-bold bg-surface-container-high hover:bg-surface-container-highest text-on-surface transition-all flex items-center gap-2" type="button">
<span class="w-2.5 h-2.5 rounded-full bg-[#0EA5E9]"></span>
          Pedro Henrique (1a)
        </button>
</div>
</div>
<!-- Secondary Filter & Search Row -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-xs overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold pr-2 flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">tune</span> Categorias:
        </span>
<button class="px-3 py-1 rounded-full text-label-sm font-label-sm bg-primary/10 text-primary font-bold transition-colors" type="button">
          Todos (8)
        </button>
<button class="px-3 py-1 rounded-full text-label-sm font-label-sm bg-surface-container hover:bg-surface-container-high text-on-surface-variant transition-colors flex items-center gap-1" type="button">
<span class="w-2 h-2 rounded-full bg-primary"></span> Consultas (2)
        </button>
<button class="px-3 py-1 rounded-full text-label-sm font-label-sm bg-surface-container hover:bg-surface-container-high text-on-surface-variant transition-colors flex items-center gap-1" type="button">
<span class="w-2 h-2 rounded-full bg-tertiary"></span> Vacinas (2)
        </button>
<button class="px-3 py-1 rounded-full text-label-sm font-label-sm bg-surface-container hover:bg-surface-container-high text-on-surface-variant transition-colors flex items-center gap-1" type="button">
<span class="w-2 h-2 rounded-full bg-secondary"></span> Escola (2)
        </button>
<button class="px-3 py-1 rounded-full text-label-sm font-label-sm bg-surface-container hover:bg-surface-container-high text-on-surface-variant transition-colors flex items-center gap-1" type="button">
<span class="w-2 h-2 rounded-full bg-[#8B5CF6]"></span> Eventos (2)
        </button>
</div>
<div class="relative w-full sm:w-72">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-[18px]">search</span>
<input class="w-full h-10 pl-9 pr-3 rounded-xl bg-surface-container-lowest font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" placeholder="Buscar médico, vacina ou atividade..." type="text"/>
</div>
</div>
</div>
<!-- Main Content Grid: 7-Day Weekly Planner + Right Side Intelligence Panel -->
<div class="grid grid-cols-1 2xl:grid-cols-12 gap-gutter-lg items-start">
<!-- Left: 7-Day Calendar Grid (9 columns on 2xl) -->
<div class="2xl:col-span-9 flex flex-col gap-space-md">
<!-- Day Columns Mosaic -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-3">
<!-- Day 1: Segunda-Feira 24 (Hoje) -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest/80 p-space-sm rounded-xl shadow-sm ring-2 ring-primary/25">
<!-- Day Header -->
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container px-1">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wide text-primary font-bold">Hoje</span>
<span class="font-headline-md text-headline-md font-bold text-on-surface leading-tight">Seg 24</span>
</div>
<span class="w-6 h-6 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold flex items-center justify-center">2</span>
</div>
<!-- Cards Stack -->
<div class="flex flex-col gap-space-sm">
<!-- Event Card 1: Consulta Pedro -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#0EA5E9]"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-primary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 15:30
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#0EA5E9]/15 text-[#0369A1]">
                  Pedro (1a)
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-primary transition-colors">
                Consulta Pediátrica
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[14px] text-primary">stethoscope</span>
<span class="truncate">Dr. Marcelo Ramos</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-[11px]">
<span class="material-symbols-outlined text-[14px] text-outline">location_on</span>
<span class="truncate">Clínica Bem Estar</span>
</div>
<div class="mt-1 bg-surface-container-high/60 p-1.5 rounded-md text-[11px] font-body-sm text-on-surface-variant flex items-start gap-1">
<span class="material-symbols-outlined text-[14px] text-secondary shrink-0">assignment</span>
<span class="leading-snug">Receita de Amoxicilina + Caderneta</span>
</div>
</div>
<!-- Event Card 2: Aniversário Clara (Sofia) com Alerta Alergia -->
<div class="bg-[#FDE8E8]/70 p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-tertiary"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 17:30
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#8B5CF6]/15 text-[#6D28D9]">
                  Sofia (4a)
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-tertiary transition-colors">
                Aniversário da Clara
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[14px] text-[#8B5CF6]">celebration</span>
<span class="truncate">Buffet Alecrim</span>
</div>
<!-- Severe Allergy Banner Warning -->
<div class="mt-1 bg-tertiary/15 text-tertiary p-1.5 rounded-md text-[11px] font-bold flex items-center gap-1.5 leading-snug">
<span class="material-symbols-outlined text-[16px] text-error shrink-0">warning</span>
<span>Alergia Severa: Levar lanche sem amendoim</span>
</div>
</div>
</div>
</div>
<!-- Day 2: Terça-Feira 25 -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest/80 p-space-sm rounded-xl shadow-sm">
<!-- Day Header -->
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container px-1">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wide text-on-surface-variant font-bold">Terça</span>
<span class="font-headline-md text-headline-md font-bold text-on-surface leading-tight">Ter 25</span>
</div>
<span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-bold flex items-center justify-center">2</span>
</div>
<!-- Cards Stack -->
<div class="flex flex-col gap-space-sm">
<!-- Vacina Card Pedro -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-tertiary-container"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 09:00
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#0EA5E9]/15 text-[#0369A1]">
                  Pedro (1a)
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-primary transition-colors">
                Vacina Pentavalente
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-[11px]">
<span class="material-symbols-outlined text-[14px] text-tertiary">vaccines</span>
<span>Dose de Reforço (UBS Vila Mariana)</span>
</div>
<div class="mt-1 bg-surface-container-high/60 p-1.5 rounded-md text-[11px] font-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-primary shrink-0">badge</span>
<span>Carteirinha de vacinação</span>
</div>
</div>
<!-- Escola Card Sofia -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#8B5CF6]"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 14:00
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#8B5CF6]/15 text-[#6D28D9]">
                  Sofia (4a)
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-primary transition-colors">
                Oficina de Música
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-[11px]">
<span class="material-symbols-outlined text-[14px] text-secondary">music_note</span>
<span>Escola Jardim Encantado</span>
</div>
</div>
</div>
</div>
<!-- Day 3: Quarta-Feira 26 -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest/80 p-space-sm rounded-xl shadow-sm">
<!-- Day Header -->
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container px-1">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wide text-on-surface-variant font-bold">Quarta</span>
<span class="font-headline-md text-headline-md font-bold text-on-surface leading-tight">Qua 26</span>
</div>
<span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-bold flex items-center justify-center">1</span>
</div>
<!-- Cards Stack -->
<div class="flex flex-col gap-space-sm">
<!-- Teleconsulta Sofia -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-primary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">videocam</span> 11:00
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#8B5CF6]/15 text-[#6D28D9]">
                  Sofia (4a)
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-primary transition-colors">
                Teleconsulta Fonoaudiologia
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[14px] text-primary">record_voice_over</span>
<span class="truncate">Dra. Beatriz Santos</span>
</div>
<div class="mt-1 bg-primary/10 text-primary p-1.5 rounded-md text-[11px] font-bold flex items-center justify-between">
<span>Link Google Meet</span>
<span class="material-symbols-outlined text-[14px]">open_in_new</span>
</div>
</div>
</div>
</div>
<!-- Day 4: Quinta-Feira 27 -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest/80 p-space-sm rounded-xl shadow-sm">
<!-- Day Header -->
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container px-1">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wide text-on-surface-variant font-bold">Quinta</span>
<span class="font-headline-md text-headline-md font-bold text-on-surface leading-tight">Qui 27</span>
</div>
<span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-bold flex items-center justify-center">1</span>
</div>
<!-- Cards Stack -->
<div class="flex flex-col gap-space-sm">
<!-- Reunião Pedagógica -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-secondary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 18:00
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-secondary-fixed text-on-secondary-fixed">
                  Sofia &amp; Pedro
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-secondary transition-colors">
                Reunião de Pais
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-[11px]">
<span class="material-symbols-outlined text-[14px] text-secondary">school</span>
<span>Escola Jardim Encantado</span>
</div>
<p class="font-body-sm text-[11px] text-on-surface-variant line-clamp-2">
                Apresentação do relatório semestral de desenvolvimento e adaptação.
              </p>
</div>
</div>
</div>
<!-- Day 5: Sexta-Feira 28 -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest/80 p-space-sm rounded-xl shadow-sm">
<!-- Day Header -->
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container px-1">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wide text-on-surface-variant font-bold">Sexta</span>
<span class="font-headline-md text-headline-md font-bold text-on-surface leading-tight">Sex 28</span>
</div>
<span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-bold flex items-center justify-center">2</span>
</div>
<!-- Cards Stack -->
<div class="flex flex-col gap-space-sm">
<!-- Vacina Sofia -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-tertiary"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 10:30
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#8B5CF6]/15 text-[#6D28D9]">
                  Sofia (4a)
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-primary transition-colors">
                Vacina da Gripe
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-[11px]">
<span class="material-symbols-outlined text-[14px] text-tertiary">vaccines</span>
<span>Dose Anual • Imunize</span>
</div>
</div>
<!-- Natação Pedro -->
<div class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#0EA5E9]"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 16:00
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#0EA5E9]/15 text-[#0369A1]">
                  Pedro (1a)
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-primary transition-colors">
                Natação Infantil
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-[11px]">
<span class="material-symbols-outlined text-[14px] text-[#0EA5E9]">pool</span>
<span>Academia Peixinhos</span>
</div>
</div>
</div>
</div>
<!-- Day 6: Sábado 29 -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest/80 p-space-sm rounded-xl shadow-sm">
<!-- Day Header -->
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container px-1">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wide text-on-surface-variant font-bold">Sábado</span>
<span class="font-headline-md text-headline-md font-bold text-on-surface leading-tight">Sáb 29</span>
</div>
<span class="w-6 h-6 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm font-bold flex items-center justify-center">1</span>
</div>
<!-- Cards Stack -->
<div class="flex flex-col gap-space-sm">
<div class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm hover:shadow-md transition-all cursor-pointer flex flex-col gap-1.5 relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1.5 bg-primary-container"></div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-primary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> 10:00
                </span>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-surface-container-high text-on-surface">
                  Família
                </span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold leading-tight group-hover:text-primary transition-colors">
                Piquenique no Parque
              </h4>
<div class="flex items-center gap-1 text-on-surface-variant font-body-sm text-[11px]">
<span class="material-symbols-outlined text-[14px] text-primary">nature_people</span>
<span>Parque Ibirapuera • Portão 7</span>
</div>
<div class="mt-1 bg-surface-container-high/60 p-1.5 rounded-md text-[11px] font-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px] text-secondary shrink-0">checkroom</span>
<span>Protetor solar e toalha</span>
</div>
</div>
</div>
</div>
<!-- Day 7: Domingo 30 -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest/80 p-space-sm rounded-xl shadow-sm">
<!-- Day Header -->
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container px-1">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm uppercase tracking-wide text-on-surface-variant font-bold">Domingo</span>
<span class="font-headline-md text-headline-md font-bold text-on-surface leading-tight">Dom 30</span>
</div>
<span class="w-6 h-6 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-bold flex items-center justify-center">0</span>
</div>
<!-- Cards Stack (Empty state / Rest) -->
<div class="h-44 rounded-lg bg-surface-container-low/40 border border-dashed border-outline-variant flex flex-col items-center justify-center p-space-sm text-center">
<span class="material-symbols-outlined text-[28px] text-outline-variant mb-1">wb_sunny</span>
<span class="font-label-md text-label-md text-on-surface font-bold">Dia Livre</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
              Sem consultas ou rotinas marcadas.
            </p>
</div>
</div>
</div>
<!-- Quick Interactive Daily Summary Bar -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">notifications_active</span>
</div>
<div>
<span class="font-label-md text-label-md font-bold text-on-surface block">Lembretes automáticos ativados para responsáveis</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Notificações enviadas 2h antes de cada consulta e vacina por WhatsApp e Push.</span>
</div>
</div>
<div class="flex items-center gap-space-sm">
<span class="font-label-sm text-label-sm text-primary font-bold">Status de Sincronização:</span>
<span class="flex items-center gap-1 font-body-sm text-body-sm text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Atualizado agora
          </span>
</div>
</div>
</div>
<!-- Right: Sidebar Widget Panel (3 columns on 2xl) -->
<div class="2xl:col-span-3 flex flex-col gap-space-md">
<!-- Card 1: Próximos Alertas & Cuidados Prioritários -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-tertiary">
<span class="material-symbols-outlined text-[20px]">notification_important</span>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Cuidados Prioritários</h3>
</div>
<span class="text-xs font-bold px-2 py-0.5 rounded-full bg-error-container text-on-error-container">2 Alertas</span>
</div>
<!-- Alert Item 1: Vacina Amanhã -->
<div class="bg-[#FFF1E7] p-space-sm rounded-lg flex flex-col gap-1.5 border-l-4 border-tertiary">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-tertiary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">event</span> Amanhã (Terça, 09:00)
            </span>
<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#0EA5E9]/15 text-[#0369A1]">Pedro</span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold">Vacina Pentavalente - 2º Reforço</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            UBS Vila Mariana. Não esquecer a caderneta física e documento com foto da criança.
          </p>
</div>
<!-- Alert Item 2: Protocolo Alergia Sofia -->
<div class="bg-[#FDE8E8] p-space-sm rounded-lg flex flex-col gap-1.5 border-l-4 border-error">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-error font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">emergency</span> Hoje, 17:30
            </span>
<span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#8B5CF6]/15 text-[#6D28D9]">Sofia</span>
</div>
<h4 class="font-label-md text-label-md text-on-surface font-bold">Protocolo de Alergia Severa (Amendoim)</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
            Buffet Infantil: Epipen deve permanecer na bolsa térmica com a Tia Camila. Avisar monitores da mesa de doces.
          </p>
<div class="mt-1 flex items-center justify-between pt-1 border-t border-error/20">
<span class="text-[11px] font-bold text-error">Contato Anafilaxia: Dra. Valéria</span>
<button class="text-[11px] text-error font-bold underline hover:opacity-80" type="button">Ver Ficha</button>
</div>
</div>
</div>
<!-- Card 2: Calendário Vacinal em Aberto -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-primary">
<span class="material-symbols-outlined text-[20px]">vaccines</span>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Calendário Vacinal</h3>
</div>
<a class="font-label-sm text-label-sm text-primary font-bold hover:underline" href="#">Ver Histórico</a>
</div>
<!-- Sofia Status -->
<div class="flex flex-col gap-1.5">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<div class="flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-full bg-[#8B5CF6]"></span>
<span class="font-bold text-on-surface">Sofia Helena (4 anos)</span>
</div>
<span class="text-primary font-bold">95% em dia</span>
</div>
<div class="w-full bg-surface-container-high h-2.5 rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 95%;"></div>
</div>
<span class="font-body-sm text-[11px] text-on-surface-variant">Próxima dose: Gripe (Sexta, 28/10)</span>
</div>
<!-- Pedro Status -->
<div class="flex flex-col gap-1.5 pt-space-xs">
<div class="flex items-center justify-between font-label-sm text-label-sm">
<div class="flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-full bg-[#0EA5E9]"></span>
<span class="font-bold text-on-surface">Pedro Henrique (1 ano)</span>
</div>
<span class="text-tertiary font-bold">1 dose pendente</span>
</div>
<div class="w-full bg-surface-container-high h-2.5 rounded-full overflow-hidden">
<div class="bg-tertiary h-full rounded-full" style="width: 80%;"></div>
</div>
<span class="font-body-sm text-[11px] text-on-surface-variant">Pendente: Pentavalente (Amanhã, 25/10)</span>
</div>
<!-- Inline Visual Card: Vacinas da Temporada -->
<div class="bg-surface-container p-space-sm rounded-lg flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm">
<span class="material-symbols-outlined text-[20px]">health_and_safety</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm font-bold text-on-surface">Campanha de Multivacinação</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">Posto aberto até 17h aos sábados</span>
</div>
</div>
</div>
<!-- Card 3: Contatos Médicos de Emergência -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-secondary">
<span class="material-symbols-outlined text-[20px]">contact_phone</span>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">Contatos de Emergência</h3>
</div>
<span class="material-symbols-outlined text-outline text-[18px]">verified</span>
</div>
<!-- Contact 1: Dr. Marcelo -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-primary/20 text-primary flex items-center justify-center font-bold font-headline-sm text-headline-sm">
              M
            </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Dr. Marcelo Ramos</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">Pediatra Titular • CRM 142.890</span>
</div>
</div>
<div class="flex items-center gap-1">
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest hover:bg-primary hover:text-on-primary text-primary flex items-center justify-center transition-colors" title="Ligar" type="button">
<span class="material-symbols-outlined text-[18px]">call</span>
</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest hover:bg-emerald-600 hover:text-white text-emerald-600 flex items-center justify-center transition-colors" title="WhatsApp" type="button">
<span class="material-symbols-outlined text-[18px]">chat</span>
</button>
</div>
</div>
<!-- Contact 2: Dra. Valéria -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-tertiary/20 text-tertiary flex items-center justify-center font-bold font-headline-sm text-headline-sm">
              V
            </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold text-on-surface">Dra. Valéria Soares</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">Alergologista Pediátrica</span>
</div>
</div>
<div class="flex items-center gap-1">
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest hover:bg-tertiary hover:text-on-tertiary text-tertiary flex items-center justify-center transition-colors" title="Ligar" type="button">
<span class="material-symbols-outlined text-[18px]">call</span>
</button>
<button class="w-8 h-8 rounded-lg bg-surface-container-lowest hover:bg-emerald-600 hover:text-white text-emerald-600 flex items-center justify-center transition-colors" title="WhatsApp" type="button">
<span class="material-symbols-outlined text-[18px]">chat</span>
</button>
</div>
</div>
<!-- Emergency Protocol Quick Button -->
<button class="w-full h-11 bg-tertiary hover:bg-[#8A342A] text-on-tertiary rounded-xl font-label-md text-label-md font-bold flex items-center justify-center gap-2 shadow-sm transition-all active:scale-[0.98]" type="button">
<span class="material-symbols-outlined text-[18px]">e911_emergency</span>
          Acionar SOS Cuidador
        </button>
</div>
</div>
</div>
<!-- Modal Interativo: Novo Compromisso -->
<div class="hidden fixed inset-0 z-50 bg-[#185E5E]/30 backdrop-blur-sm flex items-center justify-center p-4" id="modalCompromisso">
<div class="bg-surface-container-lowest rounded-2xl p-space-lg w-full max-w-xl shadow-2xl flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs border-b border-surface-container">
<div class="flex items-center gap-space-xs text-primary">
<span class="material-symbols-outlined text-[24px]">calendar_add_on</span>
<h3 class="font-headline-md text-headline-md font-bold text-on-surface">Novo Compromisso</h3>
</div>
<button class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high transition-colors" id="btnFecharModal" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<form class="flex flex-col gap-space-sm" onsubmit="event.preventDefault(); document.getElementById('modalCompromisso').classList.add('hidden');">
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Criança</label>
<select class="w-full h-11 px-3 rounded-xl bg-surface-container-lowest border border-outline-variant text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20">
<option>Sofia Helena (4 anos)</option>
<option>Pedro Henrique (1 ano)</option>
<option>Ambos (Sofia e Pedro)</option>
</select>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Título do Evento</label>
<input class="w-full h-11 px-3 rounded-xl bg-surface-container-lowest border border-outline-variant text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Ex: Consulta com Oftalmologista" type="text"/>
</div>
<div class="grid grid-cols-2 gap-space-sm">
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Data</label>
<input class="w-full h-11 px-3 rounded-xl bg-surface-container-lowest border border-outline-variant text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20" type="date" value="2024-10-24"/>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Horário</label>
<input class="w-full h-11 px-3 rounded-xl bg-surface-container-lowest border border-outline-variant text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20" type="time" value="14:00"/>
</div>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Categoria</label>
<div class="grid grid-cols-4 gap-2">
<label class="cursor-pointer">
<input checked="" class="peer hidden" name="cat" type="radio"/>
<div class="p-2 text-center rounded-xl bg-surface-container peer-checked:bg-primary peer-checked:text-on-primary font-label-sm text-label-sm font-bold transition-colors">
                Consulta
              </div>
</label>
<label class="cursor-pointer">
<input class="peer hidden" name="cat" type="radio"/>
<div class="p-2 text-center rounded-xl bg-surface-container peer-checked:bg-tertiary peer-checked:text-on-tertiary font-label-sm text-label-sm font-bold transition-colors">
                Vacina
              </div>
</label>
<label class="cursor-pointer">
<input class="peer hidden" name="cat" type="radio"/>
<div class="p-2 text-center rounded-xl bg-surface-container peer-checked:bg-secondary peer-checked:text-on-secondary font-label-sm text-label-sm font-bold transition-colors">
                Escola
              </div>
</label>
<label class="cursor-pointer">
<input class="peer hidden" name="cat" type="radio"/>
<div class="p-2 text-center rounded-xl bg-surface-container peer-checked:bg-[#8B5CF6] peer-checked:text-white font-label-sm text-label-sm font-bold transition-colors">
                Evento
              </div>
</label>
</div>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Local / Profissional</label>
<input class="w-full h-11 px-3 rounded-xl bg-surface-container-lowest border border-outline-variant text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Ex: Clínica Pediátrica Bambino" type="text"/>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface font-bold mb-1">Lembretes &amp; Notas Especiais</label>
<textarea class="w-full p-2.5 rounded-xl bg-surface-container-lowest border border-outline-variant text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Ex: Jejum de 2 horas, levar receita e carteirinha..." rows="2"></textarea>
</div>
<div class="flex items-center justify-end gap-space-sm pt-space-xs mt-space-xs">
<button class="h-11 px- space-md rounded-xl text-on-surface-variant font-label-md text-label-md hover:bg-surface-container transition-colors" id="btnCancelarModal" type="button">
            Cancelar
          </button>
<button class="h-11 px-space-lg bg-primary hover:bg-[#238A8A] text-on-primary font-label-md text-label-md font-bold rounded-xl shadow-md transition-all" type="submit">
            Salvar Compromisso
          </button>
</div>
</form>
</div>
</div>
<script>
    // Micro-interactions for Modal & Interactive state
    const btnNovo = document.getElementById('btnNovoCompromisso');
    const modal = document.getElementById('modalCompromisso');
    const btnFechar = document.getElementById('btnFecharModal');
    const btnCancelar = document.getElementById('btnCancelarModal');

    if (btnNovo && modal) {
      btnNovo.addEventListener('click', () => {
        modal.classList.remove('hidden');
      });
      btnFechar.addEventListener('click', () => {
        modal.classList.add('hidden');
      });
      btnCancelar.addEventListener('click', () => {
        modal.classList.add('hidden');
      });
      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
          modal.classList.add('hidden');
        }
      });
    }
  </script>
</div></main></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
