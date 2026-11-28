<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface antialiased"';
ob_start(); ?>
<meta content="web_dashboard" name="shell-type"/>


<style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "error-container": "#ffdad6", "on-secondary-fixed-variant": "#5d4200", "surface-variant": "#f1dfd1", "on-primary": "#ffffff", "outline": "#6d7979", "on-tertiary-fixed": "#410000", "surface": "#fff8f4", "tertiary-container": "#e47566", "error": "#ba1a1a", "secondary-container": "#fdc656", "surface-dim": "#e9d7c8", "surface-container-high": "#f7e5d6", "on-tertiary-fixed-variant": "#7f2920", "on-surface": "#231a11", "surface-tint": "#006a6a", "tertiary-fixed-dim": "#ffb4a9", "primary-container": "#2ba5a5", "on-surface-variant": "#3d4949", "on-secondary": "#ffffff", "primary-fixed": "#87f4f3", "surface-bright": "#fff8f4", "on-tertiary-container": "#5d100a", "primary": "#006a6a", "on-secondary-fixed": "#261900", "surface-container-low": "#fff1e7", "on-secondary-container": "#735200", "surface-container-lowest": "#ffffff", "on-error": "#ffffff", "secondary-fixed": "#ffdea4", "surface-container-highest": "#f1dfd1", "on-tertiary": "#ffffff", "on-primary-container": "#003434", "on-primary-fixed-variant": "#004f50", "tertiary-fixed": "#ffdad5", "outline-variant": "#bcc9c8", "tertiary": "#9f4035", "on-primary-fixed": "#002020", "inverse-surface": "#392f25", "background": "#fff8f4", "surface-container": "#fdebdc", "on-error-container": "#93000a", "inverse-on-surface": "#ffeee0", "inverse-primary": "#69d7d7", "secondary-fixed-dim": "#f4be4e", "primary-fixed-dim": "#69d7d7", "on-background": "#231a11", "secondary": "#7b5800" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "space-xl": "2rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "gutter-md": "1.5rem", "margin-md": "1.5rem", "gutter": "1rem", "space-md": "1rem", "margin-lg": "2.5rem", "margin": "1rem", "gutter-lg": "2rem", "space-lg": "1.5rem" }, "fontFamily": { "label-lg": [ "Nunito Sans" ], "headline-xl-mobile": [ "Nunito Sans" ], "headline-lg-mobile": [ "Nunito Sans" ], "headline-lg": [ "Nunito Sans" ], "body-sm": [ "Nunito Sans" ], "body-lg": [ "Nunito Sans" ], "label-md": [ "Nunito Sans" ], "headline-xl": [ "Nunito Sans" ], "headline-sm": [ "Nunito Sans" ], "headline-md": [ "Nunito Sans" ], "body-md": [ "Nunito Sans" ], "label-sm": [ "Nunito Sans" ] }, "fontSize": { "label-lg": [ "16px", { "lineHeight": "20px", "fontWeight": "700" } ], "headline-xl-mobile": [ "26px", { "lineHeight": "34px", "fontWeight": "800" } ], "headline-lg-mobile": [ "24px", { "lineHeight": "32px", "fontWeight": "700" } ], "headline-lg": [ "28px", { "lineHeight": "36px", "fontWeight": "700" } ], "body-sm": [ "12px", { "lineHeight": "16px", "fontWeight": "400" } ], "body-lg": [ "16px", { "lineHeight": "24px", "fontWeight": "400" } ], "label-md": [ "14px", { "lineHeight": "18px", "fontWeight": "600" } ], "headline-xl": [ "32px", { "lineHeight": "40px", "fontWeight": "800" } ], "headline-sm": [ "18px", { "lineHeight": "24px", "fontWeight": "600" } ], "headline-md": [ "22px", { "lineHeight": "28px", "fontWeight": "700" } ], "body-md": [ "14px", { "lineHeight": "20px", "fontWeight": "400" } ], "label-sm": [ "12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" } ] } } } };</script>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-low z-50 flex flex-col justify-between py-space-lg shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col gap-space-lg"><div class="px-space-lg flex items-center gap-space-sm"><div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm"><span class="material-symbols-outlined text-[24px]">search_off</span></div><div><span class="font-headline-sm text-headline-sm text-primary tracking-tight font-bold block">Cuidar+</span><span class="font-label-sm text-label-sm text-on-surface-variant block">Gestão Infantil</span></div></div><nav class="flex flex-col gap-space-xs px-space-md" data-active-classes="bg-primary-container text-on-primary-container font-bold"><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="painel" href="painel-inicio-mobile.php"><span class="material-symbols-outlined text-[20px]">grid_view</span><span class="font-label-md text-label-md">Painel</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="criancas" href="lista-criancas-mobile.php"><span class="material-symbols-outlined text-[20px]">child_care</span><span class="font-label-md text-label-md">Crianças</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="rotina-diaria" href="rotina-diaria-mobile.php"><span class="material-symbols-outlined text-[20px]">schedule</span><span class="font-label-md text-label-md">Rotina Diária</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="agenda" href="agenda-semanal-mobile.php"><span class="material-symbols-outlined text-[20px]">event_available</span><span class="font-label-md text-label-md">Agenda</span></a><a class="flex items-center gap-space-md px-space-md py-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all" data-path="relatorios" href="painel-inicio-mobile.php"><span class="material-symbols-outlined text-[20px]">bar_chart</span><span class="font-label-md text-label-md">Relatórios</span></a></nav></div><div class="px-space-md flex flex-col gap-space-sm"><div class="bg-surface-container rounded-xl p-space-md flex flex-col gap-space-xs"><div class="flex items-center gap-space-xs text-secondary"><span class="material-symbols-outlined text-[18px]">info</span><span class="font-label-sm text-label-sm font-bold">Turno Atual</span></div><p class="font-body-sm text-body-sm text-on-surface-variant">07:30 - 16:30 • Turma Girassol</p></div><div class="flex items-center justify-between px-space-sm pt-space-xs"><span class="font-label-sm text-label-sm text-on-surface-variant">v2.4 CareCloud</span><button aria-label="Configurações" class="w-8 h-8 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[18px]">settings</span></button></div></div></aside><div class="pl-72"><header class="fixed top-0 left-72 right-0 h-16 bg-surface/85 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 px-gutter-lg flex items-center justify-between"><div class="flex items-center gap-space-md"><div class="relative flex items-center"><span class="material-symbols-outlined absolute left-space-md text-outline pointer-events-none text-[20px]">search</span><input class="w-80 h-10 pl-10 pr-space-md bg-surface-container-lowest rounded-full font-body-sm text-body-sm text-on-surface placeholder:text-outline outline-none focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Buscar criança, turma ou atividade..." type="text"/></div></div><div class="flex items-center gap-space-lg"><nav class="hidden xl:flex items-center gap-space-sm" data-active-classes="bg-primary-container text-on-primary-container font-bold rounded-full"><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="painel" href="painel-inicio-mobile.php">Painel</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="criancas" href="lista-criancas-mobile.php">Crianças</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="rotina-diaria" href="rotina-diaria-mobile.php">Rotina Diária</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="agenda" href="agenda-semanal-mobile.php">Agenda</a><a class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors" data-path="relatorios" href="painel-inicio-mobile.php">Relatórios</a></nav><div class="h-6 w-[1px] bg-outline-variant hidden xl:block"></div><div class="flex items-center gap-space-sm"><button aria-label="Notificações" class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors relative" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-tertiary"></span></button><button aria-label="Mensagens de responsáveis" class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[22px]">chat_bubble</span></button></div><div class="flex items-center gap-space-md pl-space-xs"><div class="text-right hidden sm:block"><span class="font-label-md text-label-md text-on-surface font-bold block leading-none">Tia Camila</span><span class="font-label-sm text-label-sm text-primary block mt-0.5">Cuidadora Líder</span></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="relative pt-16 w-full min-h-screen bg-surface px-margin-lg py-gutter-lg"><div class="flex flex-col w-full relative">
<!-- Agenda Semanal em Background (Sob Blur e Máscara Térmica Suave) -->
<div class="w-full pointer-events-none select-none opacity-40 blur-[2px] transition-all">
<!-- Topo da Agenda -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md mb-space-lg">
<div class="flex items-center gap-space-md">
<div class="p-space-sm bg-surface-container rounded-xl text-primary">
<span class="material-symbols-outlined text-[28px]">calendar_month</span>
</div>
<div>
<span class="font-headline-md text-headline-md text-on-surface block">Agenda Semanal da Turma</span>
<span class="font-body-md text-body-md text-on-surface-variant block">Semana de 28 Out a 03 Nov • Acompanhamento Integrado</span>
</div>
</div>
<div class="flex items-center gap-space-sm">
<span class="px-space-md py-space-xs rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md">Visualização: Semana</span>
<span class="px-space-md py-space-xs rounded-full bg-primary text-on-primary font-label-md text-label-md shadow-sm">+ Novo Evento</span>
</div>
</div>
<!-- Simulação do Grid Semanal Desfocado -->
<div class="grid grid-cols-5 gap-space-md">
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col gap-space-sm shadow-sm min-h-[360px]">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold">Segunda, 28/10</span>
<span class="w-2 h-2 rounded-full bg-primary"></span>
</div>
<div class="p-space-sm rounded-lg bg-surface-container text-on-surface-variant text-body-sm font-body-sm">
<p class="font-bold text-primary">09:00 - Fisioterapia Motora</p>
<p>Pedro Henrique</p>
</div>
<div class="p-space-sm rounded-lg bg-secondary-container/20 text-on-secondary-container text-body-sm font-body-sm">
<p class="font-bold">14:30 - Hora do Conto</p>
<p>Todas as Crianças</p>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col gap-space-sm shadow-sm min-h-[360px]">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold">Terça, 29/10</span>
</div>
<div class="p-space-sm rounded-lg bg-tertiary-container/20 text-on-tertiary-container text-body-sm font-body-sm">
<p class="font-bold text-tertiary">10:30 - Vacina Febre Amarela</p>
<p>Sofia Helena</p>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col gap-space-sm shadow-sm min-h-[360px]">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold">Quarta, 30/10</span>
</div>
<div class="p-space-sm rounded-lg bg-surface-container text-on-surface-variant text-body-sm font-body-sm">
<p class="font-bold">15:00 - Psicomotricidade</p>
<p>Turma Girassol</p>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col gap-space-sm shadow-sm min-h-[360px]">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold">Quinta, 31/10</span>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-high text-on-surface-variant text-body-sm font-body-sm">
<p class="font-bold">11:00 - Oficina Sensorial</p>
<p>Pedro Henrique</p>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md flex flex-col gap-space-sm shadow-sm min-h-[360px]">
<div class="flex items-center justify-between pb-space-xs">
<span class="font-label-md text-label-md text-on-surface font-bold">Sexta, 01/11</span>
</div>
<div class="p-space-sm rounded-lg bg-primary-container/20 text-on-primary-container text-body-sm font-body-sm">
<p class="font-bold text-primary">16:00 - Entrega de Relatório Semanal</p>
</div>
</div>
</div>
</div>
<!-- Camada de Overlay / Backdrop -->
<div class="fixed inset-0 z-50 bg-[#185e5e]/35 backdrop-blur-md flex items-center justify-center p-space-md sm:p-gutter-lg overflow-y-auto" id="modal-backdrop">
<!-- Janela Modal Centralizada -->
<div class="relative w-full max-w-[700px] bg-surface-container-lowest rounded-2xl shadow-[0_20px_45px_-10px_rgba(35,26,17,0.18),0_10px_20px_-5px_rgba(0,106,106,0.12)] overflow-hidden my-auto animate-in fade-in zoom-in-95 duration-200" id="modal-container">
<!-- Linha Decorativa Superior com Gradiente Acolhedor -->
<div class="h-2 w-full bg-gradient-to-r from-primary via-primary-container to-secondary-container"></div>
<!-- Cabeçalho do Modal -->
<div class="px-space-xl pt-space-lg pb-space-md flex items-start justify-between bg-surface-container-lowest">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary-container/20 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">vaccines</span>
</div>
<div>
<div class="flex items-center gap-space-xs">
<h2 class="font-headline-md text-headline-md text-on-surface font-bold">Novo Compromisso ou Vacina</h2>
<span class="px-space-xs py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-primary/10 text-primary">Agenda Ativa</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mt-0.5">Agende consultas pediátricas, imunizações, terapias ou eventos diários</p>
</div>
</div>
<button aria-label="Fechar janela" class="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors" id="close-modal-btn">
<span class="material-symbols-outlined text-[22px]">close</span>
</button>
</div>
<!-- Formulário Completo -->
<form class="px-space-xl pb-space-xl flex flex-col gap-space-lg text-on-surface" id="appointment-form" onsubmit="event.preventDefault();">
<!-- 1. Seleção da Criança -->
<div class="flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<label class="font-label-md text-label-md font-bold text-on-surface flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">face</span>
              Para qual criança?
            </label>
<span class="font-body-sm text-body-sm text-on-surface-variant">Selecione o perfil do registro</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm pt-space-xs">
<!-- Sofia Helena (Lilás / Lavanda Suave) -->
<label class="relative flex items-center gap-space-sm p-space-sm rounded-xl cursor-pointer bg-surface-container-low hover:bg-surface-container transition-all has-[:checked]:bg-[#f3e8ff] has-[:checked]:shadow-sm">
<input checked="" class="sr-only" id="child-sofia" name="child-choice" type="radio" value="sofia"/>
<div class="w-10 h-10 rounded-full bg-[#8B5CF6]/20 text-[#6B21A8] flex items-center justify-center font-bold text-[14px] shrink-0">
                SH
              </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-bold text-on-surface truncate">Sofia Helena</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">4 anos • Girassol</span>
</div>
<span class="material-symbols-outlined text-[20px] text-[#8B5CF6] ml-auto shrink-0 check-indicator">check_circle</span>
</label>
<!-- Pedro Henrique (Turquesa / Primary) -->
<label class="relative flex items-center gap-space-sm p-space-sm rounded-xl cursor-pointer bg-surface-container-low hover:bg-surface-container transition-all has-[:checked]:bg-[#e0f7f6] has-[:checked]:shadow-sm">
<input class="sr-only" id="child-pedro" name="child-choice" type="radio" value="pedro"/>
<div class="w-10 h-10 rounded-full bg-primary-container/30 text-primary flex items-center justify-center font-bold text-[14px] shrink-0">
                PH
              </div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-bold text-on-surface truncate">Pedro Henrique</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 ano • Berçário II</span>
</div>
<span class="material-symbols-outlined text-[20px] text-primary ml-auto shrink-0 check-indicator opacity-0">check_circle</span>
</label>
<!-- Ambos (Evento Conjunto) -->
<label class="relative flex items-center gap-space-sm p-space-sm rounded-xl cursor-pointer bg-surface-container-low hover:bg-surface-container transition-all has-[:checked]:bg-secondary-container/20 has-[:checked]:shadow-sm">
<input class="sr-only" id="child-ambos" name="child-choice" type="radio" value="ambos"/>
<div class="w-10 h-10 rounded-full bg-secondary-container/50 text-on-secondary-container flex items-center justify-center font-bold text-[14px] shrink-0">
<span class="material-symbols-outlined text-[20px]">groups</span>
</div>
<div class="flex flex-col min-w-0">
<span class="font-label-md text-label-md font-bold text-on-surface truncate">Ambas</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Evento Conjunto</span>
</div>
<span class="material-symbols-outlined text-[20px] text-secondary ml-auto shrink-0 check-indicator opacity-0">check_circle</span>
</label>
</div>
</div>
<!-- 2. Tipo de Agendamento (Segmented Control com Ícones) -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-bold text-on-surface flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-primary">category</span>
            Tipo de Agendamento
          </label>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-xs p-1 bg-surface-container-low rounded-xl">
<!-- Vacina -->
<label class="flex items-center justify-center gap-space-xs py-space-sm px-space-xs rounded-lg cursor-pointer transition-all has-[:checked]:bg-surface-container-lowest has-[:checked]:text-primary has-[:checked]:shadow-sm text-on-surface-variant">
<input checked="" class="sr-only" name="event-type" type="radio" value="vacina"/>
<span class="material-symbols-outlined text-[18px]">vaccines</span>
<span class="font-label-md text-label-md font-bold">Vacina</span>
</label>
<!-- Consulta Médica -->
<label class="flex items-center justify-center gap-space-xs py-space-sm px-space-xs rounded-lg cursor-pointer transition-all has-[:checked]:bg-surface-container-lowest has-[:checked]:text-primary has-[:checked]:shadow-sm text-on-surface-variant">
<input class="sr-only" name="event-type" type="radio" value="consulta"/>
<span class="material-symbols-outlined text-[18px]">stethoscope</span>
<span class="font-label-md text-label-md font-bold">Consulta</span>
</label>
<!-- Escola / Aulas -->
<label class="flex items-center justify-center gap-space-xs py-space-sm px-space-xs rounded-lg cursor-pointer transition-all has-[:checked]:bg-surface-container-lowest has-[:checked]:text-primary has-[:checked]:shadow-sm text-on-surface-variant">
<input class="sr-only" name="event-type" type="radio" value="escola"/>
<span class="material-symbols-outlined text-[18px]">backpack</span>
<span class="font-label-md text-label-md font-bold">Escola</span>
</label>
<!-- Outro Evento -->
<label class="flex items-center justify-center gap-space-xs py-space-sm px-space-xs rounded-lg cursor-pointer transition-all has-[:checked]:bg-surface-container-lowest has-[:checked]:text-primary has-[:checked]:shadow-sm text-on-surface-variant">
<input class="sr-only" name="event-type" type="radio" value="outro"/>
<span class="material-symbols-outlined text-[18px]">celebration</span>
<span class="font-label-md text-label-md font-bold">Outro</span>
</label>
</div>
</div>
<!-- 3. Detalhes: Título e Sugestões Rápidas -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-bold text-on-surface flex items-center justify-between" for="event-title">
<span>Título do Compromisso ou Vacina</span>
<span class="text-tertiary font-normal text-body-sm">* Obrigatório</span>
</label>
<div class="relative">
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl text-on-surface placeholder:text-outline font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 outline-none transition-all shadow-inner" id="event-title" type="text" value="Vacina Febre Amarela (Dose de Reforço)"/>
<button class="absolute right-3 top-2.5 text-on-surface-variant hover:text-on-surface text-body-sm" onclick="document.getElementById('event-title').value=''" title="Limpar campo" type="button">
<span class="material-symbols-outlined text-[18px]">backspace</span>
</button>
</div>
<!-- Tags de Sugestão Rápida -->
<div class="flex items-center gap-space-xs flex-wrap pt-1">
<span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">bolt</span> Sugestões:
            </span>
<button class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-primary/10 hover:text-primary transition-colors" onclick="setQuickTitle('Pentavalente (3ª Dose)')" type="button">
              Pentavalente
            </button>
<button class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-primary/10 hover:text-primary transition-colors" onclick="setQuickTitle('Gripe Tetravalente (Anual)')" type="button">
              Gripe Tetravalente
            </button>
<button class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-primary/10 hover:text-primary transition-colors" onclick="setQuickTitle('Consulta Pediátrica de Rotina')" type="button">
              Consulta Pediátrica Mensal
            </button>
<button class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm hover:bg-primary/10 hover:text-primary transition-colors" onclick="setQuickTitle('Sessão de Fonoaudiologia')" type="button">
              Fonoaudiologia
            </button>
</div>
</div>
<!-- 4. Data e Horário -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-bold text-on-surface flex items-center gap-1" for="event-date">
<span class="material-symbols-outlined text-[16px] text-primary">calendar_today</span>
              Data do Agendamento
            </label>
<div class="relative flex items-center">
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 outline-none transition-all shadow-inner" id="event-date" type="date" value="2024-10-28"/>
</div>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-bold text-on-surface flex items-center gap-1" for="event-time">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
              Horário Previsto
            </label>
<div class="relative flex items-center">
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 outline-none transition-all shadow-inner" id="event-time" type="time" value="10:30"/>
</div>
</div>
</div>
<!-- 5. Local e Profissional -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-bold text-on-surface flex items-center gap-1" for="event-location">
<span class="material-symbols-outlined text-[16px] text-primary">pin_drop</span>
              Local ou Clínica
            </label>
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl text-on-surface placeholder:text-outline font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 outline-none transition-all shadow-inner" id="event-location" placeholder="Ex: UBS Vila Mariana ou Clínica Bem Estar" type="text" value="UBS Vila Mariana - Posto de Vacinação"/>
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-bold text-on-surface flex items-center justify-between" for="event-professional">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-primary">person_check</span>
                Profissional / Aplicador
              </span>
<span class="text-on-surface-variant font-normal text-body-sm">Opcional</span>
</label>
<input class="w-full h-12 px-space-md bg-surface-container-low rounded-xl text-on-surface placeholder:text-outline font-body-md text-body-md focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 outline-none transition-all shadow-inner" id="event-professional" placeholder="Ex: Dra. Mariana Lima / Enf. Responsável" type="text" value="Enf. Beatriz Santos"/>
</div>
</div>
<!-- 6. Bloco Especial de Cuidados e Lembretes Pediátricos -->
<div class="p-space-md bg-surface-container rounded-2xl flex flex-col gap-space-md shadow-sm">
<!-- Notificação Toggle -->
<div class="flex items-center justify-between gap-space-md pb-space-sm border-b border-outline-variant/30">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-secondary-container/40 flex items-center justify-center text-on-secondary-container shrink-0">
<span class="material-symbols-outlined text-[20px]">notifications_active</span>
</div>
<div>
<span class="font-label-md text-label-md font-bold text-on-surface block">Lembrete Automático para Família e Equipe</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Disparos no WhatsApp e Push 24h e 2h antes do compromisso</span>
</div>
</div>
<!-- Custom Styled Switch -->
<label class="relative inline-flex items-center cursor-pointer shrink-0">
<input checked="" class="sr-only peer" id="toggle-alert" type="checkbox"/>
<div class="w-12 h-7 bg-surface-container-high peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[3px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-primary shadow-sm"></div>
</label>
</div>
<!-- Alerta de Restrição Médica Preventiva (Vinculado dinamicamente a Sofia) -->
<div class="p-space-sm bg-tertiary-fixed/35 rounded-xl flex items-start gap-space-sm border-l-4 border-tertiary transition-all" id="allergy-warning-box">
<span class="material-symbols-outlined text-tertiary text-[22px] shrink-0">warning</span>
<div class="text-body-sm font-body-sm text-on-surface">
<span class="font-bold text-on-tertiary-fixed-variant block">Atenção Médica: Sofia Helena possui restrição severa</span>
<p class="text-on-surface-variant">Alergia alimentar diagnosticada a amendoim e derivados. Informar a equipe aplicadora antes de qualquer medicação associada.</p>
</div>
</div>
<!-- Instruções de Preparo e Cuidados Pós-Vacinais -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-md text-label-md font-bold text-on-surface flex items-center gap-1" for="event-notes">
<span class="material-symbols-outlined text-[16px] text-primary">clinical_notes</span>
              Instruções de Preparo &amp; Orientações
            </label>
<textarea class="w-full p-space-md bg-surface-container-lowest rounded-xl text-on-surface placeholder:text-outline font-body-md text-body-md focus:ring-2 focus:ring-primary/20 outline-none resize-none transition-all shadow-inner" id="event-notes" placeholder="Ex: Levar carteirinha de vacinação física, receitas anteriores, jejum ou antitérmico prescrito pelo pediatra..." rows="2">Levar carteirinha de vacinação física oficial e cartão SUS. Deixar frasco de Paracetamol pediátrico dosado na bolsa em caso de febre pós-vacinal.</textarea>
</div>
</div>
<!-- 7. Rodapé de Ações do Modal -->
<div class="pt-space-sm flex flex-col-reverse sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-xs text-on-surface-variant">
<span class="material-symbols-outlined text-[18px] text-primary">verified_user</span>
<span class="font-body-sm text-body-sm">Sincronizado com o diário familiar em tempo real</span>
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto">
<button class="flex-1 sm:flex-initial h-12 px-space-lg rounded-xl bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md font-bold transition-all text-center" id="cancel-btn" type="button">
              Cancelar
            </button>
<button class="flex-1 sm:flex-initial h-12 px-space-xl rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md font-bold shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-space-xs active:scale-95" id="submit-btn" type="button" onclick="window.location.href='agenda-semanal-desktop.php'">
<span class="material-symbols-outlined text-[20px]">add_task</span>
              Salvar na Agenda
            </button>
</div>
</div>
</form>
</div>
</div>
</div>
<script>
  // Interações Rápidas do Modal
  function setQuickTitle(val) {
    const titleInput = document.getElementById('event-title');
    if (titleInput) {
      titleInput.value = val;
      titleInput.classList.add('ring-2', 'ring-primary/40');
      setTimeout(() => titleInput.classList.remove('ring-2', 'ring-primary/40'), 400);
    }
  }

  // Alternância das Crianças e Controle do Indicador de Alergia
  const childRadios = document.querySelectorAll('input[name="child-choice"]');
  const allergyWarning = document.getElementById('allergy-warning-box');

  childRadios.forEach(radio => {
    radio.addEventListener('change', (e) => {
      // Atualizar ícones de verificação visual
      document.querySelectorAll('.check-indicator').forEach(icon => {
        icon.classList.add('opacity-0');
      });
      const currentLabel = e.target.closest('label');
      const checkIcon = currentLabel ? currentLabel.querySelector('.check-indicator') : null;
      if (checkIcon) checkIcon.classList.remove('opacity-0');

      // Exibir alerta somente para Sofia Helena ou Ambas
      if (allergyWarning) {
        if (e.target.value === 'pedro') {
          allergyWarning.classList.add('hidden');
        } else {
          allergyWarning.classList.remove('hidden');
        }
      }
    });
  });

  // Ações de Fechamento e Confirmação Suave
  const closeModal = () => {
    const modalBackdrop = document.getElementById('modal-backdrop');
    if (modalBackdrop) {
      modalBackdrop.classList.add('opacity-0', 'transition-opacity', 'duration-200');
      setTimeout(() => {
        modalBackdrop.style.display = 'none';
      }, 200);
    }
  };

  const closeBtn = document.getElementById('close-modal-btn');
  const cancelBtn = document.getElementById('cancel-btn');
  const submitBtn = document.getElementById('submit-btn');

  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (cancelBtn) cancelBtn.addEventListener('click', closeModal);

  if (submitBtn) {
    submitBtn.addEventListener('click', () => {
      submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[20px]">progress_activity</span> Agendando...';
      submitBtn.disabled = true;
      setTimeout(() => {
        submitBtn.className = 'flex-1 sm:flex-initial h-12 px-space-xl rounded-xl bg-primary text-on-primary font-label-md text-label-md font-bold flex items-center justify-center gap-space-xs';
        submitBtn.innerHTML = '<span class="material-symbols-outlined text-[20px]">check</span> Agendado com Sucesso!';
        setTimeout(closeModal, 600);
      }, 700);
    });
  }
</script></main></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
