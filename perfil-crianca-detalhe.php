<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface antialiased flex flex-col min-h-screen"';
ob_start(); ?>
<meta content="mobile_stack" name="shell-type">

<style>@layer base{html,body{width:100%;margin:0;padding:0;}body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "tertiary-fixed": "#ffdad5", "surface-container-highest": "#f1dfd1", "primary": "#006a6a", "surface-variant": "#f1dfd1", "background": "#fff8f4", "surface-tint": "#006a6a", "on-primary-fixed-variant": "#004f50", "primary-fixed": "#87f4f3", "error-container": "#ffdad6", "on-error": "#ffffff", "secondary-container": "#fdc656", "on-tertiary-fixed": "#410000", "inverse-surface": "#392f25", "inverse-primary": "#69d7d7", "outline-variant": "#bcc9c8", "outline": "#6d7979", "error": "#ba1a1a", "primary-container": "#2ba5a5", "on-surface": "#231a11", "tertiary-container": "#e47566", "surface-bright": "#fff8f4", "on-tertiary-container": "#5d100a", "on-secondary-fixed-variant": "#5d4200", "secondary-fixed": "#ffdea4", "on-background": "#231a11", "on-primary-container": "#003434", "secondary-fixed-dim": "#f4be4e", "on-primary-fixed": "#002020", "on-primary": "#ffffff", "inverse-on-surface": "#ffeee0", "primary-fixed-dim": "#69d7d7", "on-surface-variant": "#3d4949", "surface-container-high": "#f7e5d6", "surface-container": "#fdebdc", "on-tertiary": "#ffffff", "on-tertiary-fixed-variant": "#7f2920", "tertiary-fixed-dim": "#ffb4a9", "secondary": "#7b5800", "surface-dim": "#e9d7c8", "surface": "#fff8f4", "on-secondary-fixed": "#261900", "on-secondary": "#ffffff", "surface-container-lowest": "#ffffff", "tertiary": "#9f4035", "surface-container-low": "#fff1e7", "on-error-container": "#93000a", "on-secondary-container": "#735200" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "space-xs": "0.25rem", "margin": "1rem", "margin-lg": "2.5rem", "margin-md": "1.5rem", "space-xl": "2rem", "space-sm": "0.5rem", "gutter": "1rem", "space-md": "1rem", "space-lg": "1.5rem", "gutter-lg": "2rem", "gutter-md": "1.5rem" }, fontFamily: { "body-sm": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "headline-sm": ["Nunito Sans"], "body-md": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "headline-md": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, fontSize: { "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "label-md": ["14px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }], "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "700" }], "label-lg": ["16px", { "lineHeight": "20px", "fontWeight": "700" }], "headline-xl-mobile": ["26px", { "lineHeight": "34px", "fontWeight": "800" }], "headline-lg": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "headline-xl": ["32px", { "lineHeight": "40px", "fontWeight": "800" }] } } } };</script>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 inset-x-0 z-50 bg-surface-container-lowest/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(89,77,66,0.05)] pt-safe"><div class="h-16 px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><button aria-label="Voltar" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface hover:bg-surface-container transition-colors" onclick="history.back()" type="button"><span class="material-symbols-outlined text-[24px]">arrow_back_ios_new</span></button><img alt="Cuidar+ Logo" class="h-7 w-auto object-contain hidden xs:block" src="https://lh3.googleusercontent.com/aida/ALJJyrAdC4ZBWD-ziFNnygmmMDp0M_gast184nqvuqKYR2aDw-GqFUuhCGheMbRH9nBQNCxdC-l36P5Irnt_nb5SdtQHIPNB8enP0h_C7bxX1oeG3nM9KwejMEDIcDvPhX-wYbNegjNQs0QExBFwFk1Q2OwvsNExBibWqxlSTgj0nr-SLWXEEUEbKhBMKHZk6F35QfwmH4uv0BP8DeNiljQjfvLybarHZeibJu2BD6PH7Hw"><h1 class="font-headline-sm text-headline-sm text-on-surface truncate">Perfil Crianca</h1></div><div class="flex items-center gap-space-xs"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvVTjSUNd8A4fdWIeJyC6YsrkYMCROTveKeo99vHmF_BPSUuNZgxNH6YRDOnMkyM4qsQM3cHz_KXjQzcN-8xj3QCHvxiok6qhHBthP4pS-09t3SqpUw27EBZOYsn0UM_s2auViD-TSE1nYsIAbRW3zQhtsuyA-q6HnxgyKVrXUQyuMbkyQo5w90B8LtxbbbYHF1YSkn7koPNqbveVv4CWl1LnuORIofU4AOgif_NA"></div></div></header><main class="flex flex-col relative w-full pt-16 bg-surface min-h-screen"><div class="flex flex-col w-full pb-safe">
<!-- Sub-Header / Navegação e Edição de Perfil -->
<div class="px-margin pt-space-sm pb-space-sm flex items-center justify-between gap-space-sm">
<button class="h-11 px-space-md flex items-center gap-space-xs rounded-full bg-surface-container text-on-surface hover:bg-surface-container-high transition-transform active:scale-95 text-label-md font-label-md" onclick="history.back()" type="button">
<span class="material-symbols-outlined text-[20px]">arrow_back</span>
<span>Voltar para Lista</span>
</button>
<button class="h-11 px-space-md flex items-center gap-space-xs rounded-full bg-surface-container-high text-primary hover:bg-surface-container-highest transition-transform active:scale-95 text-label-md font-label-md" type="button" onclick="location.href='perfil-crianca.php'">
<span class="material-symbols-outlined text-[18px]">edit</span>
<span>Editar Cadastro</span>
</button>
</div>
<!-- Cabeçalho da Criança -->
<section class="px-margin pt-space-xs pb-space-md">
<div class="bg-surface-container-lowest rounded-3xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="relative shrink-0">
<div class="w-20 h-20 rounded-full p-[3px] bg-[#8B5CF6]/30 flex items-center justify-center">
<img class="w-full h-full rounded-full object-cover" data-alt="Close-up joyful 4 year old girl with curly brown hair and bright warm smile, natural daylight, soft lavender tones in background, warm domestic photography, high resolution" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBCUbeflmD0WMn3ZdJbL76phFOOyRpVp6H_VcamWsFS5Lku664jCviwPUZPWqlx8-2rdLX2cJMlE9egcFX8BhHb5sQyDPhw7t1fSHec0CkMmBe5KR2t5EJm2OGkpsnwxB0ek2iyg5CYX9qlFX81-th0q1BDdetu4wZkd6hiZu0PjCKJTO8uCBC00C09ke2znRV18d6myu0YFroPv4q2QmXsWVS-qdQDxu_CqfHgH7A">
</div>
<div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-[#8B5CF6] text-white flex items-center justify-center shadow-md">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-space-xs flex-wrap">
<h2 class="font-headline-md text-headline-md text-on-surface truncate">Sofia Ribeiro</h2>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-[#8B5CF6]/15 text-[#6D28D9] font-label-sm text-label-sm">
            Lavanda
          </span>
</div>
<p class="text-body-md font-body-md text-on-surface-variant flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[16px] text-primary">cake</span>
          4 anos e 2 meses
        </p>
</div>
</div>
</section>
<!-- BLOCO CRÍTICO DE ALERTAS DE SAÚDE (Topo imediato, sem rolagem) -->
<section class="px-margin pb-space-md">
<div class="rounded-2xl p-space-md bg-error-container/60 shadow-md">
<div class="flex items-start gap-space-sm">
<div class="w-11 h-11 rounded-xl bg-error text-on-error flex items-center justify-center shrink-0 shadow-sm animate-pulse">
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">warning</span>
</div>
<div class="flex flex-col flex-1">
<span class="font-label-sm text-label-sm text-error uppercase tracking-wider font-bold">ALERTA MÉDICO SEVERO</span>
<h3 class="font-headline-sm text-headline-sm text-on-error-container mt-0.5 leading-snug">
            ALERGIA GRAVE A AMENDOIM E CASTANHAS
          </h3>
</div>
</div>
<div class="mt-space-sm p-space-sm rounded-xl bg-surface-container-lowest/90">
<div class="flex items-start gap-space-xs">
<span class="material-symbols-outlined text-error text-[20px] shrink-0 mt-0.5" style="font-variation-settings: 'FILL' 1;">medical_services</span>
<p class="font-label-md text-label-md text-on-error-container">
<span class="font-bold underline">Em caso de ingestão:</span> Aplicar Epipen imediatamente na coxa e ligar para o SAMU 192 e para a mãe Mariana.
          </p>
</div>
</div>
</div>
</section>
<!-- AÇÕES RÁPIDAS DE EMERGÊNCIA (Acesso em 1 toque) -->
<section class="px-margin pb-space-md">
<div class="flex flex-col gap-space-sm">
<a class="w-full min-h-[54px] px-space-md py-space-sm rounded-2xl bg-error text-on-error flex items-center justify-between shadow-md active:scale-[0.98] transition-all" href="tel:192">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">emergency</span>
</div>
<div class="flex flex-col text-left">
<span class="font-label-lg text-label-lg leading-tight">LIGAR EMERGÊNCIA SAMU</span>
<span class="font-body-sm text-body-sm opacity-90">Central de Urgência Médica 24h</span>
</div>
</div>
<div class="px-3 py-1.5 rounded-full bg-white text-error font-headline-sm text-headline-sm font-bold">
          192
        </div>
</a>
<a class="w-full min-h-[54px] px-space-md py-space-sm rounded-2xl bg-primary text-on-primary flex items-center justify-between shadow-md active:scale-[0.98] transition-all" href="tel:11987654321">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">phone_in_talk</span>
</div>
<div class="flex flex-col text-left">
<span class="font-label-lg text-label-lg leading-tight">LIGAR PARA MÃE (Mariana)</span>
<span class="font-body-sm text-body-sm opacity-90">(11) 98765-4321</span>
</div>
</div>
<div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">call</span>
</div>
</a>
</div>
</section>
<!-- ABAS DE NAVEGAÇÃO TIPO PÍLULA -->
<section class="px-margin pb-space-sm overflow-x-auto no-scrollbar">
<div class="flex items-center gap-space-xs min-w-max pb-1" role="tablist">
<button aria-selected="true" class="h-10 px-space-md rounded-full bg-primary text-on-primary font-label-md text-label-md flex items-center gap-1.5 shadow-sm" role="tab" type="button">
<span class="material-symbols-outlined text-[18px]">badge</span>
<span>Resumo</span>
</button>
<button aria-selected="false" class="h-10 px-space-md rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md flex items-center gap-1.5 hover:bg-surface-container-highest transition-colors" role="tab" type="button">
<span class="material-symbols-outlined text-[18px]">prescriptions</span>
<span>Saúde &amp; Remédios</span>
</button>
<button aria-selected="false" class="h-10 px-space-md rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md flex items-center gap-1.5 hover:bg-surface-container-highest transition-colors" role="tab" type="button">
<span class="material-symbols-outlined text-[18px]">contacts</span>
<span>Contatos</span>
</button>
<button aria-selected="false" class="h-10 px-space-md rounded-full bg-surface-container-high text-on-surface-variant font-label-md text-label-md flex items-center gap-1.5 hover:bg-surface-container-highest transition-colors" role="tab" type="button">
<span class="material-symbols-outlined text-[18px]">schedule</span>
<span>Rotina</span>
</button>
</div>
</section>
<!-- CONTEÚDO DA ABA RESUMO -->
<section class="px-margin flex flex-col gap-space-md pb-space-xl">
<!-- Grid Vital: Tipo Sanguíneo e Condição -->
<div class="grid grid-cols-2 gap-space-sm">
<div class="p-space-md bg-surface-container-lowest rounded-2xl shadow-sm flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">bloodtype</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Tipo Sanguíneo</span>
<span class="font-headline-lg-mobile text-headline-lg-mobile text-tertiary font-bold">O+</span>
</div>
</div>
<div class="p-space-md bg-surface-container-lowest rounded-2xl shadow-sm flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">medication</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Epipen Coxa</span>
<span class="font-label-lg text-label-lg text-secondary font-bold">Na Mochila</span>
</div>
</div>
</div>
<!-- Condições Médicas Gerais -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm">
<div class="flex items-center gap-space-xs mb-space-xs text-primary">
<span class="material-symbols-outlined text-[22px]">info</span>
<h4 class="font-label-lg text-label-lg text-on-surface">Condições Médicas &amp; Orientações</h4>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
        Sem outras condições crônicas. Em caso de febre, paracetamol gotas sob orientação pediátrica prévia.
      </p>
</div>
<!-- Pediatra & Convênio -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex flex-col gap-space-md">
<!-- Pediatra -->
<div class="flex items-start justify-between gap-space-sm">
<div class="flex items-start gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-surface-container-high text-primary flex items-center justify-center shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[22px]">stethoscope</span>
</div>
<div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">Pediatra da Família</span>
<span class="font-label-lg text-label-lg text-on-surface block">Dr. Carlos Mendes</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Tel: (11) 99123-4567</span>
</div>
</div>
<a aria-label="Ligar para o Pediatra Dr. Carlos Mendes" class="w-11 h-11 rounded-full bg-surface-container flex items-center justify-center text-primary hover:bg-surface-container-high transition-transform active:scale-95" href="tel:11991234567">
<span class="material-symbols-outlined text-[20px]">call</span>
</a>
</div>
<!-- Linha de divisão sutil através de espaçamento e container -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">health_and_safety</span>
<div>
<span class="font-label-md text-label-md text-on-surface block">SulAmérica Saúde</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">Carteirinha: 98234-01</span>
</div>
</div>
<span class="font-label-sm text-label-sm px-space-xs py-0.5 rounded-full bg-surface-container-highest text-on-surface-variant">
          Apartamento
        </span>
</div>
</div>
<!-- Lista Completa de Contatos de Emergência -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm">
<div class="flex items-center justify-between mb-space-sm">
<h4 class="font-headline-sm text-headline-sm text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]">contacts</span>
          Contatos dos Responsáveis
        </h4>
<span class="font-label-sm text-label-sm text-on-surface-variant">Prioridade</span>
</div>
<div class="flex flex-col gap-space-sm">
<!-- Mãe -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-label-md shrink-0">
              M
            </div>
<div class="min-w-0">
<div class="flex items-center gap-1">
<span class="font-label-lg text-label-lg text-on-surface truncate">Mãe Mariana</span>
<span class="text-[10px] px-1.5 py-0.2 rounded-full bg-primary/10 text-primary font-bold">1º Contato</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">(11) 98765-4321</span>
</div>
</div>
<a aria-label="Ligar para Mariana" class="w-11 h-11 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-sm active:scale-95 transition-transform" href="tel:11987654321">
<span class="material-symbols-outlined text-[20px]">phone</span>
</a>
</div>
<!-- Pai -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-label-md shrink-0">
              P
            </div>
<div class="min-w-0">
<div class="flex items-center gap-1">
<span class="font-label-lg text-label-lg text-on-surface truncate">Pai Rodrigo</span>
<span class="text-[10px] px-1.5 py-0.2 rounded-full bg-secondary-fixed-dim/40 text-on-secondary-fixed-variant font-bold">2º Contato</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant block">(11) 97654-3210</span>
</div>
</div>
<a aria-label="Ligar para Rodrigo" class="w-11 h-11 rounded-full bg-surface-container text-on-surface flex items-center justify-center shrink-0 hover:bg-surface-container-high active:scale-95 transition-transform" href="tel:11976543210">
<span class="material-symbols-outlined text-[20px]">phone</span>
</a>
</div>
<!-- Avó -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-space-sm min-w-0">
<div class="w-10 h-10 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center font-bold text-label-md shrink-0">
              A
            </div>
<div class="min-w-0">
<span class="font-label-lg text-label-lg text-on-surface truncate block">Avó Lúcia</span>
<span class="font-body-sm text-body-sm text-on-surface-variant block">(11) 96543-2109</span>
</div>
</div>
<a aria-label="Ligar para Lúcia" class="w-11 h-11 rounded-full bg-surface-container text-on-surface flex items-center justify-center shrink-0 hover:bg-surface-container-high active:scale-95 transition-transform" href="tel:11965432109">
<span class="material-symbols-outlined text-[20px]">phone</span>
</a>
</div>
</div>
</div>
</section>
</div></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
