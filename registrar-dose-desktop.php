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
<!-- Fundo da Tela de Gestão Vacinal / Carteirinha (Simulação em Segundo Plano com Efeito Suave) -->
<div aria-hidden="true" class="w-full flex flex-col gap-space-lg select-none opacity-40 pointer-events-none filter blur-[2px] transition-all">
<div class="flex items-center justify-between">
<div class="flex flex-col gap-space-xs">
<span class="font-headline-lg text-headline-lg text-on-surface">Gestão Vacinal &amp; Imunização</span>
<span class="font-body-md text-body-md text-on-surface-variant">Acompanhamento pediátrico e calendário oficial de vacinação</span>
</div>
<div class="flex items-center gap-space-md">
<div class="h-11 px-space-lg rounded-xl bg-surface-container-high flex items-center gap-space-sm text-on-surface font-label-md text-label-md">
<span class="material-symbols-outlined text-[20px]">filter_alt</span>
          Filtrar Turma
        </div>
<div class="h-11 px-space-lg rounded-xl bg-primary text-on-primary flex items-center gap-space-sm font-label-md text-label-md">
<span class="material-symbols-outlined text-[20px]">add</span>
          Nova Dose
        </div>
</div>
</div>
<!-- Cards de Resumo da Carteira em Segundo Plano -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block">Em Dia</span>
<span class="font-headline-xl text-headline-xl text-primary font-bold">18 Crianças</span>
</div>
<div class="w-12 h-12 rounded-xl bg-primary-container/20 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[28px]">verified</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider block">Próximos 15 dias</span>
<span class="font-headline-xl text-headline-xl text-secondary font-bold">4 Doses</span>
</div>
<div class="w-12 h-12 rounded-xl bg-secondary-fixed/50 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[28px]">pending_actions</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex items-center justify-between">
<div>
<span class="font-label-sm text-label-sm text-tertiary uppercase tracking-wider block">Atrasadas / Pendentes</span>
<span class="font-headline-xl text-headline-xl text-tertiary font-bold">1 Registro</span>
</div>
<div class="w-12 h-12 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined text-[28px]">notification_important</span>
</div>
</div>
</div>
<!-- Tabela de Segundo Plano Mockada -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="h-6 w-48 bg-surface-container-high rounded-full"></div>
<div class="h-16 w-full bg-surface-container-low rounded-xl"></div>
<div class="h-16 w-full bg-surface-container-low rounded-xl"></div>
<div class="h-16 w-full bg-surface-container-low rounded-xl"></div>
</div>
</div>
<!-- OVERLAY / BACKDROP MODAL -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-space-md sm:p-gutter-lg bg-on-surface/40 backdrop-blur-md overflow-y-auto" id="vacina-modal-container">
<!-- MODAL CARD PRINCIPAL -->
<div class="relative w-full max-w-4xl bg-surface-container-lowest rounded-3xl shadow-2xl overflow-hidden my-auto flex flex-col max-h-[92vh]">
<!-- Linha Decorativa Superior em Gradiente Turquesa -->
<div class="h-1.5 w-full bg-gradient-to-r from-primary via-primary-container to-secondary-container"></div>
<!-- CABEÇALHO DO MODAL -->
<div class="px-gutter-md sm:px-gutter-lg pt-space-lg pb-space-md bg-surface-container-low/60 flex items-start justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[28px] sm:text-[32px]">vaccines</span>
</div>
<div class="flex flex-col gap-0.5">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="font-headline-md text-headline-md text-on-surface font-extrabold tracking-tight">Registrar Dose Aplicada</span>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">shield_with_heart</span>
                Atualização da Carteirinha
              </span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xl">
              Registre a administração da vacina, dados do lote e anexe o comprovante físico ou digital para validação pediátrica.
            </p>
</div>
</div>
<!-- Botão de Fechar Modal -->
<button aria-label="Fechar janela" class="w-10 h-10 rounded-full bg-surface-container-high/60 hover:bg-surface-container-highest text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-all flex-shrink-0" onclick="document.getElementById('vacina-modal-container').classList.add('hidden')" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- CORPO COM SCROLL INTERNO -->
<form class="p-gutter-md sm:p-gutter-lg flex flex-col gap-space-xl overflow-y-auto" onsubmit="event.preventDefault();">
<!-- SEÇÃO 1: SELEÇÃO DA CRIANÇA -->
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between">
<label class="font-label-md text-label-md text-on-surface flex items-center gap-space-xs font-bold">
<span class="material-symbols-outlined text-primary text-[18px]">face</span>
              Criança Beneficiada *
            </label>
<span class="font-label-sm text-label-sm text-on-surface-variant">Selecione o prontuário</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<!-- Sofia Helena (Selecionada) -->
<label class="relative flex items-center gap-space-md p-space-md rounded-2xl bg-primary-container/10 cursor-pointer shadow-sm transition-all hover:bg-primary-container/15">
<input checked="" class="sr-only peer" name="child_id" type="radio" value="sofia"/>
<div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0 bg-primary/20 flex items-center justify-center relative">
<img class="w-full h-full object-cover" data-alt="Retrato acolhedor de Sofia, uma menina de 4 anos sorridente, com cabelos cacheados castanhos e uma presilha delicada, luz natural suave e calorosa, estética infantil moderna e humana." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWEbjmW44cnDY3z7ZQYGVM5iszeJNXlIDRvRoz-iyVuRL9lCNIQ6Th50E050KzhTPk-4F_q4qg7J3HT4Y2iOfHN0R__mfcGQpHNnx68Ff2_vLGATKNQjUABGHeVu-vGHrmND07b96ePAx8IyCowrOThH12Gbu8ON9w3IAitDEjZTBUmaAWphpn826TUDXaZus5AL621MCm-jVeCLEJvsnWFi7mqcLqFGSdI3w7VU8"/>
</div>
<div class="flex flex-col flex-1 min-w-0">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface truncate">Sofia Helena</span>
<span class="material-symbols-outlined text-primary text-[18px]">verified</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">4 anos • Turma Girassol</span>
</div>
<div class="w-6 h-6 rounded-full bg-primary text-on-primary flex items-center justify-center flex-shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[16px]">check</span>
</div>
</label>
<!-- Pedro Henrique (Opção Secundária) -->
<label class="relative flex items-center gap-space-md p-space-md rounded-2xl bg-surface-container-low/70 cursor-pointer hover:bg-surface-container transition-all">
<input class="sr-only peer" name="child_id" type="radio" value="pedro"/>
<div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0 bg-secondary/20 flex items-center justify-center relative">
<img class="w-full h-full object-cover" data-alt="Retrato fotográfico de um bebê menino de 1 ano com olhos curiosos e bochechas coradas, vestindo macaquinho amarelo claro, fundo de quarto infantil aconchegante com iluminação dourada." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCS5AoexOcrj0CVsuQ_JMPScVDA4GlirPhm0kwzl9SiXuMT-RDwvaxZvYtG9wc7u4TFLJrPBi1wBwoCGceRNHU8T9hQyj-j37fkgToN3kRuakY8tv5AuMG0mR2vt5hFAWmWOwH53SIuehNc9yHMkNkAI8CxNmIHalBkkuDcOB52gpzOsfNyGb3AR0uO0Dw_wIEuik4Y-UkVqPEYdT-oYgk4SU2rowoASnq6dKE-ik8"/>
</div>
<div class="flex flex-col flex-1 min-w-0">
<span class="font-label-lg text-label-lg text-on-surface truncate">Pedro Henrique</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">1 ano e 2 meses • Berçário II</span>
</div>
<div class="w-6 h-6 rounded-full bg-surface-container-high flex items-center justify-center flex-shrink-0 text-transparent">
<span class="material-symbols-outlined text-[16px]">check</span>
</div>
</label>
</div>
</div>
<!-- SEÇÃO 2: DADOS DA VACINA & DOSE -->
<div class="flex flex-col gap-space-md bg-surface-container-low/40 p-space-lg rounded-2xl">
<div class="flex items-center justify-between border-b border-surface-container-high pb-space-sm">
<span class="font-label-md text-label-md text-on-surface font-bold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px]">medication</span>
              Dados da Imunização
            </span>
<span class="font-label-sm text-label-sm text-primary font-bold">PNI / SBIm Oficial</span>
</div>
<!-- Campo Vacina Administrada -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold">Vacina Administrada *</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-space-md text-primary text-[20px] pointer-events-none">syringe</span>
<input class="w-full h-12 pl-12 pr-space-md rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none focus:bg-surface-container-lowest" required="" type="text" value="Gripe (Influenza Tetravalente) - Campanha Anual"/>
</div>
<!-- Tags de Seleção Rápida -->
<div class="flex items-center gap-space-xs flex-wrap pt-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">Sugestões rápidas:</span>
<button class="px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-primary/10 hover:text-primary text-on-surface font-label-sm text-label-sm transition-colors" type="button" onclick="window.location.href='afericao-temperatura.php'">Febre Amarela</button>
<button class="px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-primary/10 hover:text-primary text-on-surface font-label-sm text-label-sm transition-colors" type="button">DTPa Infantil</button>
<button class="px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-primary/10 hover:text-primary text-on-surface font-label-sm text-label-sm transition-colors" type="button">Varicela</button>
<button class="px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-primary/10 hover:text-primary text-on-surface font-label-sm text-label-sm transition-colors" type="button">Meningocócica ACWY</button>
</div>
</div>
<!-- Tipo de Dose -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold">Tipo de Dose *</label>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm">
<label class="flex items-center justify-center py-2.5 px-space-md rounded-xl bg-primary text-on-primary font-label-md text-label-md font-bold cursor-pointer shadow-sm text-center">
<input checked="" class="sr-only" name="dose_type" type="radio" value="anual"/>
                Dose Anual (2024)
              </label>
<label class="flex items-center justify-center py-2.5 px-space-md rounded-xl bg-surface-container-lowest hover:bg-surface-container-high text-on-surface font-label-md text-label-md cursor-pointer transition-colors text-center">
<input class="sr-only" name="dose_type" type="radio" value="1"/>
                1ª Dose
              </label>
<label class="flex items-center justify-center py-2.5 px-space-md rounded-xl bg-surface-container-lowest hover:bg-surface-container-high text-on-surface font-label-md text-label-md cursor-pointer transition-colors text-center">
<input class="sr-only" name="dose_type" type="radio" value="2"/>
                2ª Dose
              </label>
<label class="flex items-center justify-center py-2.5 px-space-md rounded-xl bg-surface-container-lowest hover:bg-surface-container-high text-on-surface font-label-md text-label-md cursor-pointer transition-colors text-center">
<input class="sr-only" name="dose_type" type="radio" value="reforco"/>
                Reforço
              </label>
</div>
</div>
<!-- Grade de Informações de Aplicação -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-md pt-space-xs">
<!-- Data da Aplicação -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold">Data da Aplicação *</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-space-md text-outline text-[18px]">calendar_today</span>
<input class="w-full h-11 pl-10 pr-space-md rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none" required="" type="text" value="24/10/2024"/>
</div>
</div>
<!-- Horário -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold">Horário *</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-space-md text-outline text-[18px]">schedule</span>
<input class="w-full h-11 pl-10 pr-space-md rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none" required="" type="text" value="10:15"/>
</div>
</div>
<!-- Número do Lote -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold flex items-center justify-between">
<span>Número do Lote *</span>
<span class="inline-flex items-center gap-0.5 text-primary text-[11px] font-bold">
<span class="material-symbols-outlined text-[13px]">verified</span> Validado
                </span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-space-md text-primary text-[18px]">qr_code_2</span>
<input class="w-full h-11 pl-10 pr-space-md rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md font-semibold shadow-sm outline-none" required="" type="text" value="Lote #INF-8842-BR"/>
</div>
</div>
<!-- Laboratório / Fabricante -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold">Laboratório / Fabricante</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-space-md text-outline text-[18px]">biotech</span>
<input class="w-full h-11 pl-10 pr-space-md rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none" type="text" value="Instituto Butantan / Sanofi Pasteur"/>
</div>
</div>
<!-- Local / UBS / Clínica -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold">Local / UBS / Clínica</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-space-md text-outline text-[18px]">location_on</span>
<input class="w-full h-11 pl-10 pr-space-md rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none" type="text" value="UBS Vila Mariana - Sala de Vacinas 02"/>
</div>
</div>
<!-- Profissional / Vacinador(a) -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold">Profissional / Vacinador(a)</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-space-md text-outline text-[18px]">badge</span>
<input class="w-full h-11 pl-10 pr-space-md rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none" type="text" value="Enfª Rosana M. Silva (COREN 214.890)"/>
</div>
</div>
</div>
</div>
<!-- SEÇÃO 3: ÁREA DE UPLOAD E PRÉVIA DO COMPROVANTE (DESTAQUE CENTRAL) -->
<div class="flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface font-bold">Comprovante &amp; Selo da Caderneta Física</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">Obrigatório</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Foto nítida da etiqueta do lote, carimbo e assinatura da enfermagem</span>
</div>
<span class="text-primary font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">security</span>
              Armazenamento Seguro HIPAA / LGPD
            </span>
</div>
<!-- Card de Prévia de Alta Fidelidade + Dropzone Integrada -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-space-md bg-surface-container-lowest p-space-md rounded-2xl shadow-sm">
<!-- Prévia do Documento Digitalizado -->
<div class="md:col-span-7 flex flex-col gap-space-sm">
<div class="relative w-full h-52 sm:h-56 rounded-xl overflow-hidden bg-surface-container-high group shadow-inner">
<img class="w-full h-full object-cover" data-alt="Fotografia de alta definição de uma página de carteirinha de vacinação infantil brasileira, exibindo carimbo médico oficial da UBS, assinatura nítida de enfermeira e selo adesivo adesivado da vacina Influenza Tetravalente com código de barras e lote legíveis, luz clara e foco macro perfeito." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkDsqZMbT6Tm7DbzT0qM-GA233V4Xi5BgDRwiJLzw0fsapZjin5G8a4hHWKUUSJPd_ojHyzsVv3SlpPG-ISNZbe-E5Z2i9wwJjd83wi-JvmLHFLY5kSBUUaFAvpDJy9nj3_IIJNM2LmOWZFoUfDKq-OB4yrh61PcY0lw4RcKUisC4t8_RR09bmUgcVCExBwFP66KFUYNHP-AVQx9Z_laED1d5-02PE0VR-jj9IEr0"/>
<!-- Overlay de Hover / Ações Rápidas -->
<div class="absolute inset-0 bg-on-surface/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-space-sm backdrop-blur-xs">
<button class="h-10 px-space-md rounded-xl bg-surface text-on-surface font-label-md text-label-md flex items-center gap-space-xs shadow-md hover:bg-surface-bright transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">zoom_in</span>
                    Ver Detalhes
                  </button>
<button class="h-10 px-space-md rounded-xl bg-surface text-on-surface font-label-md text-label-md flex items-center gap-space-xs shadow-md hover:bg-surface-bright transition-all" type="button">
<span class="material-symbols-outlined text-[18px]">photo_camera</span>
                    Substituir
                  </button>
</div>
<!-- Badge Flutuante no Topo da Imagem -->
<div class="absolute top-space-sm left-space-sm flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-on-surface shadow-sm">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
<span class="font-label-sm text-label-sm font-bold">Comprovante Digitalizado</span>
</div>
</div>
<!-- Informações do Arquivo e Ações -->
<div class="flex items-center justify-between px-space-xs">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-container/20 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">description</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface font-bold">comprovante_influenza_sofia_2024.pdf</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">2.4 MB • 24 Out 2024, 10:22</span>
</div>
</div>
<div class="flex items-center gap-space-xs">
<button aria-label="Visualizar em tela cheia" class="w-8 h-8 rounded-lg hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[18px]">fullscreen</span>
</button>
<button aria-label="Remover comprovante" class="w-8 h-8 rounded-lg hover:bg-error-container text-error flex items-center justify-center transition-colors" type="button" onclick="window.location.href='comprovante-dose.php'">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
</div>
<!-- Dropzone para Foto Adicional (Frasco / Carimbo) -->
<div class="md:col-span-5 flex flex-col justify-between p-space-md rounded-xl bg-surface-container-low/60 hover:bg-surface-container-low transition-colors cursor-pointer">
<div class="flex flex-col items-center justify-center text-center py-4 my-auto gap-space-xs">
<div class="w-12 h-12 rounded-2xl bg-surface-container-highest flex items-center justify-center text-primary mb-1 shadow-sm">
<span class="material-symbols-outlined text-[24px]">add_a_photo</span>
</div>
<span class="font-label-md text-label-md text-on-surface font-bold">Anexar Foto do Frasco</span>
<span class="font-body-sm text-body-sm text-on-surface-variant max-w-[200px]">
                  Arraste ou clique para adicionar o rótulo do frasco ou carimbo extra
                </span>
</div>
<div class="pt-space-sm flex items-center justify-center">
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-primary font-bold">
<span class="material-symbols-outlined text-[16px]">file_upload</span>
                  Selecionar do Dispositivo
                </span>
</div>
</div>
</div>
</div>
<!-- SEÇÃO 4: PROTOCOLO PÓS-VACINAL E OBSERVAÇÕES -->
<div class="flex flex-col gap-space-md">
<!-- Alerta de Segurança Pediátrica Específico da Sofia -->
<div class="p-space-md rounded-2xl bg-tertiary-fixed/30 flex items-start gap-space-md">
<div class="w-9 h-9 rounded-xl bg-tertiary text-on-tertiary flex items-center justify-center flex-shrink-0 shadow-sm mt-0.5">
<span class="material-symbols-outlined text-[20px]">medical_information</span>
</div>
<div class="flex flex-col gap-0.5">
<span class="font-label-md text-label-md text-on-tertiary-fixed-variant font-bold">Protocolo de Alergia Registrado</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                Sofia possui registro de sensibilidade alimentar. A equipe da UBS realizou observação de 30 minutos na unidade. Nenhuma reação alérgica imediata foi constatada.
              </p>
</div>
</div>
<!-- Campo de Observações da Cuidadora / Babá -->
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface font-bold flex items-center justify-between">
<span>Reações Imediatas &amp; Observações da Aplicação</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Relatório para os Pais</span>
</label>
<textarea class="w-full p-space-md rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md shadow-sm outline-none resize-none" rows="3">Sofia tomou com muita coragem e sem choro prolongado. Foi colocada compressa fria no local da picada (braço esquerdo). Termômetro digital e Paracetamol gotas separados na mochila conforme prescrição médica para caso de pico febril à noite.</textarea>
</div>
<!-- Switches / Checkboxes de Automação do Cuidar+ -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md pt-space-xs">
<!-- Checkbox 1: Agendamento Automático -->
<label class="flex items-start gap-space-md p-space-md rounded-xl bg-surface-container-low/70 cursor-pointer hover:bg-surface-container transition-colors">
<input checked="" class="w-5 h-5 rounded-md accent-primary mt-0.5" type="checkbox"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">Agendar próximo reforço</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Criar lembrete automático no calendário para Outubro/2025</span>
</div>
</label>
<!-- Checkbox 2: Notificação WhatsApp -->
<label class="flex items-start gap-space-md p-space-md rounded-xl bg-surface-container-low/70 cursor-pointer hover:bg-surface-container transition-colors">
<input checked="" class="w-5 h-5 rounded-md accent-primary mt-0.5" type="checkbox"/>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">Notificar Família &amp; Cuidadoras</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Disparar boletim instantâneo via WhatsApp para os pais</span>
</div>
</label>
</div>
</div>
</form>
<!-- RODAPÉ DO MODAL (AÇÕES) -->
<div class="px-gutter-md sm:px-gutter-lg py-space-md bg-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm text-on-surface-variant">
<span class="material-symbols-outlined text-primary text-[18px]">verified_user</span>
<span class="font-label-sm text-label-sm">Certificado de Autenticidade Digital Cuidar+</span>
</div>
<div class="flex items-center gap-space-md w-full sm:w-auto justify-end">
<button class="h-12 px-space-lg rounded-2xl bg-surface hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shadow-sm w-full sm:w-auto text-center" onclick="document.getElementById('vacina-modal-container').classList.add('hidden')" type="button">
            Cancelar / Rascunho
          </button>
<button class="h-12 px-space-xl rounded-2xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-space-sm shadow-md transition-all active:scale-[0.98] w-full sm:w-auto" onclick="salvarDose()" type="button">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
            Confirmar e Atualizar Carteirinha
          </button>
</div>
</div>
</div>
</div>
</div>
<script>
  function salvarDose() {
    const modal = document.getElementById('vacina-modal-container');
    if (modal) {
      modal.classList.add('opacity-0', 'transition-opacity', 'duration-300');
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 300);
    }
  }
</script></main></div>
<?php include __DIR__ . '/includes/footer.php'; ?>
