<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-body-md text-on-surface antialiased flex flex-col min-h-screen"';
ob_start(); ?>
<meta content="mobile_stack" name="shell-type"/>


<style>@layer base{html,body{width:100%;margin:0;padding:0;}body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "tertiary-fixed": "#ffdad5", "surface-container-highest": "#f1dfd1", "primary": "#006a6a", "surface-variant": "#f1dfd1", "background": "#fff8f4", "surface-tint": "#006a6a", "on-primary-fixed-variant": "#004f50", "primary-fixed": "#87f4f3", "error-container": "#ffdad6", "on-error": "#ffffff", "secondary-container": "#fdc656", "on-tertiary-fixed": "#410000", "inverse-surface": "#392f25", "inverse-primary": "#69d7d7", "outline-variant": "#bcc9c8", "outline": "#6d7979", "error": "#ba1a1a", "primary-container": "#2ba5a5", "on-surface": "#231a11", "tertiary-container": "#e47566", "surface-bright": "#fff8f4", "on-tertiary-container": "#5d100a", "on-secondary-fixed-variant": "#5d4200", "secondary-fixed": "#ffdea4", "on-background": "#231a11", "on-primary-container": "#003434", "secondary-fixed-dim": "#f4be4e", "on-primary-fixed": "#002020", "on-primary": "#ffffff", "inverse-on-surface": "#ffeee0", "primary-fixed-dim": "#69d7d7", "on-surface-variant": "#3d4949", "surface-container-high": "#f7e5d6", "surface-container": "#fdebdc", "on-tertiary": "#ffffff", "on-tertiary-fixed-variant": "#7f2920", "tertiary-fixed-dim": "#ffb4a9", "secondary": "#7b5800", "surface-dim": "#e9d7c8", "surface": "#fff8f4", "on-secondary-fixed": "#261900", "on-secondary": "#ffffff", "surface-container-lowest": "#ffffff", "tertiary": "#9f4035", "surface-container-low": "#fff1e7", "on-error-container": "#93000a", "on-secondary-container": "#735200" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "space-xs": "0.25rem", "margin": "1rem", "margin-lg": "2.5rem", "margin-md": "1.5rem", "space-xl": "2rem", "space-sm": "0.5rem", "gutter": "1rem", "space-md": "1rem", "space-lg": "1.5rem", "gutter-lg": "2rem", "gutter-md": "1.5rem" }, fontFamily: { "body-sm": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "headline-sm": ["Nunito Sans"], "body-md": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "headline-md": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, fontSize: { "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }], "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }], "label-md": ["14px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }], "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "700" }], "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "700" }], "label-lg": ["16px", { "lineHeight": "20px", "fontWeight": "700" }], "headline-xl-mobile": ["26px", { "lineHeight": "34px", "fontWeight": "800" }], "headline-lg": ["28px", { "lineHeight": "36px", "fontWeight": "700" }], "headline-xl": ["32px", { "lineHeight": "40px", "fontWeight": "800" }] } } } };</script>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 inset-x-0 z-50 bg-surface-container-lowest/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(89,77,66,0.05)] pt-safe"><div class="h-16 px-margin flex items-center justify-between gap-space-sm"><div class="flex items-center gap-space-sm"><button aria-label="Voltar" class="w-11 h-11 flex items-center justify-center rounded-full text-on-surface hover:bg-surface-container transition-colors" onclick="history.back()" type="button"><span class="material-symbols-outlined text-[24px]">arrow_back_ios_new</span></button><img alt="Cuidar+ Logo" class="h-7 w-auto object-contain hidden xs:block" src="https://lh3.googleusercontent.com/aida/ALJJyrAdC4ZBWD-ziFNnygmmMDp0M_gast184nqvuqKYR2aDw-GqFUuhCGheMbRH9nBQNCxdC-l36P5Irnt_nb5SdtQHIPNB8enP0h_C7bxX1oeG3nM9KwejMEDIcDvPhX-wYbNegjNQs0QExBFwFk1Q2OwvsNExBibWqxlSTgj0nr-SLWXEEUEbKhBMKHZk6F35QfwmH4uv0BP8DeNiljQjfvLybarHZeibJu2BD6PH7Hw"/><h1 class="font-headline-sm text-headline-sm text-on-surface truncate">Perfil Crianca</h1></div><div class="flex items-center gap-space-xs"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvVTjSUNd8A4fdWIeJyC6YsrkYMCROTveKeo99vHmF_BPSUuNZgxNH6YRDOnMkyM4qsQM3cHz_KXjQzcN-8xj3QCHvxiok6qhHBthP4pS-09t3SqpUw27EBZOYsn0UM_s2auViD-TSE1nYsIAbRW3zQhtsuyA-q6HnxgyKVrXUQyuMbkyQo5w90B8LtxbbbYHF1YSkn7koPNqbveVv4CWl1LnuORIofU4AOgif_NA"/></div></div></header><main class="flex flex-col relative w-full pt-16 bg-surface min-h-screen"><div class="flex flex-col w-full pb-32">
<!-- Stepper Tracker Container -->
<section class="px-margin pt-space-md pb-space-sm bg-surface-container-low shadow-sm">
<div class="flex items-center justify-between gap-space-xs mb-space-sm">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-wider">Etapa 1 de 4</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface">Dados Básicos da Criança</h2>
</div>
<div class="flex items-center gap-1 bg-surface-container-highest px-3 py-1 rounded-full">
<span class="material-symbols-outlined text-primary text-[18px]" style="font-variation-settings: 'FILL' 1;">arrow_back_ios_new</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">25% concluído</span>
</div>
</div>
<!-- Stepper Bar -->
<div class="grid grid-cols-4 gap-2 mb-space-xs">
<div class="h-2 rounded-full bg-primary-container relative overflow-hidden">
<div class="absolute inset-0 bg-primary rounded-full"></div>
</div>
<div class="h-2 rounded-full bg-surface-container-highest"></div>
<div class="h-2 rounded-full bg-surface-container-highest"></div>
<div class="h-2 rounded-full bg-surface-container-highest"></div>
</div>
<!-- Steps labels -->
<div class="grid grid-cols-4 text-center">
<span class="font-label-sm text-label-sm font-bold text-primary">1. Dados</span>
<span class="font-label-sm text-label-sm text-outline">2. Rotina</span>
<span class="font-label-sm text-label-sm text-outline">3. Saúde</span>
<span class="font-label-sm text-label-sm text-outline">4. Apoio</span>
</div>
</section>
<!-- Welcome / Empathy Prompt Card -->
<div class="px-margin mt-space-md">
<div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm flex items-start gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-primary-fixed/40 flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[24px]">child_care</span>
</div>
<div class="flex flex-col">
<p class="font-headline-sm text-headline-sm text-on-surface leading-tight">Boas-vindas ao Cuidar+</p>
<p class="font-body-md text-body-md text-on-surface-variant mt-0.5">
          Vamos construir com todo o carinho o diário da criança para que babás e familiares acompanhem cada momento em segurança.
        </p>
</div>
</div>
</div>
<!-- Form Body -->
<form class="flex flex-col px-margin gap-space-md mt-space-md" id="child-register-form" onsubmit="event.preventDefault();">
<!-- Avatar Upload Zone -->
<div class="flex flex-col items-center justify-center py-space-sm">
<div class="relative group">
<div class="w-28 h-28 rounded-full bg-surface-container overflow-hidden shadow-md ring-4 ring-primary-container/20 flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="Tender portrait photo of a cheerful smiling 4-year-old child Sofia Helena with soft curls and glowing natural warm window sunlight, domestic warm pastel aesthetic" id="avatar-preview" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-vRYDS2-Y9MDvPmJFvyPikDxUKsqfIaw8DWwWCzk9ffUFRaIwzUsw94bN58ZGfXRof3ZK5TGswtDuFFt5j0aR9WHD7XafKg2D4hkPoCY9M9HPK4U9ucCUkeNGGzoaxzWIkm8tZmrtVm4dbnJ2HzCow8oWM_BNh057Ez43SOk7XA1TnTGXgwcVTrZUo0CLllrN3E4wyEpOSSZNRSl6aRZk7wpTT69wFYoZL-u1CNk"/>
</div>
<button aria-label="Alterar foto da criança" class="absolute bottom-0 right-0 w-11 h-11 bg-primary text-on-primary rounded-full shadow-lg flex items-center justify-center active:scale-95 transition-transform" onclick="document.getElementById('photo-input').click();" type="button">
<span class="material-symbols-outlined text-[20px]">photo_camera</span>
</button>
<input accept="image/*" class="hidden" id="photo-input" type="file"/>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-space-xs font-semibold">Foto do Perfil</span>
<span class="font-body-sm text-body-sm text-outline">Toque para trocar ou tirar uma foto</span>
</div>
<!-- Inputs Group: Nomes -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest p-space-md rounded-2xl shadow-sm">
<!-- Full Name -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface" for="child-fullname">Nome Completo da Criança</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 rounded-xl bg-surface-container-low text-on-surface font-body-lg text-body-lg placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container transition-all" id="child-fullname" placeholder="Ex: Pedro Henrique Silva" required="" type="text" value="Sofia Helena Mendes"/>
<span class="material-symbols-outlined absolute right-3 text-primary-container text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
</div>
<!-- Preferred Nickname -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface flex items-center justify-between" for="child-nickname">
<span>Como gosta de ser chamada? (Apelido)</span>
<span class="font-body-sm text-body-sm text-outline">Carinhoso</span>
</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3.5 text-outline text-[20px]">favorite</span>
<input class="w-full h-12 pl-11 pr-4 rounded-xl bg-surface-container-low text-on-surface font-body-lg text-body-lg placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container transition-all" id="child-nickname" placeholder="Ex: Sofi, Didi, Pepê" type="text" value="Sofi"/>
</div>
</div>
</div>
<!-- Inputs Group: Data de Nascimento & Idade Dinâmica -->
<div class="flex flex-col gap-space-sm bg-surface-container-lowest p-space-md rounded-2xl shadow-sm">
<div class="grid grid-cols-2 gap-space-sm items-start">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface" for="child-dob">Nascimento</label>
<input class="w-full h-12 px-3 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary-container transition-all" id="child-dob" type="date" value="2020-04-18"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface">Idade Calculada</label>
<div class="h-12 px-4 rounded-xl bg-surface-container-high flex items-center justify-between">
<span class="font-label-lg text-label-lg text-primary font-bold">4 anos</span>
<span class="material-symbols-outlined text-primary text-[20px]">cake</span>
</div>
</div>
</div>
<!-- Identity / Badge Tone Customization -->
<div class="flex flex-col gap-2 pt-space-xs">
<label class="font-label-md text-label-md text-on-surface">Etiqueta &amp; Cor de Identificação</label>
<p class="font-body-sm text-body-sm text-on-surface-variant">Usada nos cards diários, remédios e no mural de recados:</p>
<div class="flex items-center gap-2 pt-1">
<button class="flex-1 py-2 px-3 rounded-full bg-secondary-fixed/50 text-on-secondary-fixed-variant font-label-sm text-label-sm flex items-center justify-center gap-1.5 ring-2 ring-secondary-container" type="button">
<span class="w-3 h-3 rounded-full bg-secondary-container"></span>
            Lavanda / Mel
          </button>
<button class="flex-1 py-2 px-3 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center justify-center gap-1.5 active:scale-95 transition-transform" type="button">
<span class="w-3 h-3 rounded-full bg-primary-container"></span>
            Turquesa
          </button>
<button class="flex-1 py-2 px-3 rounded-full bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm flex items-center justify-center gap-1.5 active:scale-95 transition-transform" type="button">
<span class="w-3 h-3 rounded-full bg-tertiary-container"></span>
            Pêssego
          </button>
</div>
</div>
</div>
<!-- Alert / Highlight Card: Visual Preview of Urgent Needs (Allergies) -->
<div class="bg-error-container p-space-md rounded-2xl shadow-sm flex flex-col gap-2 relative overflow-hidden">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-error text-on-error flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">warning</span>
</div>
<div class="flex flex-col">
<h3 class="font-headline-sm text-headline-sm text-on-error-container leading-tight">Atenção Prioritária</h3>
<span class="font-label-sm text-label-sm text-error font-bold">Configuração obrigatória na Etapa 3</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-error-container mt-1">
        Sua cuidadora terá acesso imediato aos alertas de choque e restrições graves na barra de emergência instantânea.
      </p>
<div class="flex flex-wrap gap-2 mt-1">
<span class="bg-surface-container-lowest text-error px-3 py-1 rounded-full font-label-sm text-label-sm flex items-center gap-1 font-bold shadow-xs">
<span class="material-symbols-outlined text-[16px]">no_meals</span>
          Alergia Severa: Amendoim &amp; Castanhas
        </span>
<span class="bg-surface-container-lowest text-on-surface px-3 py-1 rounded-full font-label-sm text-label-sm flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">medical_services</span>
          Epipen na Mochila
        </span>
</div>
</div>
<!-- Accordion Overview of Next Steps -->
<div class="flex flex-col gap-2 mt-space-xs">
<div class="flex items-center justify-between">
<h3 class="font-label-lg text-label-lg text-on-surface">Próximos passos do cadastro</h3>
<span class="font-body-sm text-body-sm text-primary font-semibold">Tudo editável</span>
</div>
<!-- Step 2 Preview Item -->
<div class="bg-surface-container-lowest p-space-md rounded-2xl flex items-center justify-between shadow-xs">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[22px]">bedtime</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">2. Rotina, Sono &amp; Alimentação</span>
<span class="font-body-sm text-body-sm text-outline">Soneca da tarde (13:30h), prato favorito</span>
</div>
</div>
<span class="material-symbols-outlined text-outline text-[20px]">chevron_right</span>
</div>
<!-- Step 3 Preview Item -->
<div class="bg-surface-container-lowest p-space-md rounded-2xl flex items-center justify-between shadow-xs">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary">
<span class="material-symbols-outlined text-[22px]">vital_signs</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">3. Saúde, Alergias &amp; Remédios</span>
<span class="font-body-sm text-body-sm text-outline">Protocolo de febre e dosagem de antitérmico</span>
</div>
</div>
<span class="material-symbols-outlined text-outline text-[20px]">chevron_right</span>
</div>
<!-- Step 4 Preview Item -->
<div class="bg-surface-container-lowest p-space-md rounded-2xl flex items-center justify-between shadow-xs">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-surface-container-high flex items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined text-[22px]">contact_phone</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface">4. Contatos de Emergência &amp; Médicos</span>
<span class="font-body-sm text-body-sm text-outline">Mãe, Pai e Dra. Valéria (Pediatra)</span>
</div>
</div>
<span class="material-symbols-outlined text-outline text-[20px]">chevron_right</span>
</div>
</div>
<!-- Quick Help & Privacy Assurance -->
<div class="bg-surface-container-low p-space-md rounded-2xl flex items-center gap-3">
<span class="material-symbols-outlined text-primary text-[24px]">verified_user</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
        As informações da Sofi estão criptografadas e protegidas. Apenas cuidadores autorizados por convite visualizam a rotina.
      </p>
</div>
</form>
<!-- Sticky Bottom Navigation Footer -->
<div class="fixed bottom-0 inset-x-0 bg-surface-container-lowest/95 backdrop-blur-xl shadow-[0_-4px_16px_rgba(89,77,66,0.08)] px-margin py-3 pb-safe z-40">
<div class="max-w-md mx-auto flex items-center gap-3">
<!-- Secondary Action: Save Draft / Back -->
<button class="h-12 px-4 rounded-2xl bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center gap-1 active:scale-95 transition-all shrink-0 hover:bg-surface-container-high min-w-[100px]" onclick="history.back()" type="button">
<span class="material-symbols-outlined text-[18px]">bookmark_border</span>
        Rascunho
      </button>
<!-- Primary Action: Next Step Button -->
<button class="h-12 flex-1 rounded-2xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md flex items-center justify-center gap-2 active:scale-98 transition-all hover:bg-primary" id="btn-next-step" type="button">
<span>Avançar para Rotina (2/4)</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</div>
</div>
</div>
<script>
  (function initChildRegistration() {
    const photoInput = document.getElementById('photo-input');
    const avatarPreview = document.getElementById('avatar-preview');
    const nextBtn = document.getElementById('btn-next-step');

    if (photoInput && avatarPreview) {
      photoInput.addEventListener('change', function(e) {
        const file = e.target.files && e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(evt) {
            avatarPreview.src = evt.target.result;
          };
          reader.readAsDataURL(file);
        }
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function() {
        const nameField = document.getElementById('child-fullname');
        if (!nameField.value.trim()) {
          nameField.focus();
          nameField.classList.add('ring-2', 'ring-error');
          return;
        }
        // Micro-feedback confirmation
        nextBtn.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">progress_activity</span> Gravando...';
        setTimeout(() => {
          nextBtn.innerHTML = '<span>Indo para Etapa 2...</span>';
        }, 600);
      });
    }
  })();
</script></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
