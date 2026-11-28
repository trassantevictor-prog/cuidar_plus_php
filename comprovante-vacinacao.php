<?php require __DIR__ . '/includes/auth.php'; exigir_login(); ?>
<?php
$pageTitle = 'Cuidar+';
$bodyAttrs = 'class="bg-surface font-body-md text-on-surface antialiased min-h-screen flex flex-col"';
ob_start(); ?>
<meta content="mobile_stack" name="shell-type"/>
<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { colors: { "on-error": "#ffffff", "on-secondary": "#ffffff", "tertiary": "#9f4035", "inverse-primary": "#69d7d7", "on-background": "#231a11", "primary-fixed": "#87f4f3", "inverse-on-surface": "#ffeee0", "surface-tint": "#006a6a", "on-tertiary-container": "#5d100a", "surface-dim": "#e9d7c8", "on-secondary-container": "#735200", "outline": "#6d7979", "primary-container": "#2ba5a5", "surface-bright": "#fff8f4", "error": "#ba1a1a", "inverse-surface": "#392f25", "surface-variant": "#f1dfd1", "secondary": "#7b5800", "tertiary-container": "#e47566", "tertiary-fixed-dim": "#ffb4a9", "on-secondary-fixed-variant": "#5d4200", "on-primary": "#ffffff", "secondary-fixed-dim": "#f4be4e", "surface": "#fff8f4", "on-tertiary-fixed": "#410000", "surface-container-lowest": "#ffffff", "surface-container-highest": "#f1dfd1", "error-container": "#ffdad6", "on-tertiary-fixed-variant": "#7f2920", "on-secondary-fixed": "#261900", "on-tertiary": "#ffffff", "on-error-container": "#93000a", "outline-variant": "#bcc9c8", "secondary-fixed": "#ffdea4", "on-primary-fixed-variant": "#004f50", "surface-container-high": "#f7e5d6", "surface-container-low": "#fff1e7", "on-primary-container": "#003434", "on-surface": "#231a11", "surface-container": "#fdebdc", "secondary-container": "#fdc656", "on-primary-fixed": "#002020", "background": "#fff8f4", "on-surface-variant": "#3d4949", "primary-fixed-dim": "#69d7d7", "tertiary-fixed": "#ffdad5", "primary": "#006a6a" }, borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, spacing: { "gutter-lg": "2rem", "margin-md": "1.5rem", "gutter": "1rem", "space-md": "1rem", "space-xl": "2rem", "gutter-md": "1.5rem", "space-lg": "1.5rem", "space-sm": "0.5rem", "space-xs": "0.25rem", "margin-lg": "2.5rem", "margin": "1rem" }, fontFamily: { "headline-md": ["Nunito Sans"], "label-sm": ["Nunito Sans"], "label-lg": ["Nunito Sans"], "headline-lg": ["Nunito Sans"], "body-md": ["Nunito Sans"], "headline-lg-mobile": ["Nunito Sans"], "body-lg": ["Nunito Sans"], "label-md": ["Nunito Sans"], "body-sm": ["Nunito Sans"], "headline-sm": ["Nunito Sans"], "headline-xl-mobile": ["Nunito Sans"], "headline-xl": ["Nunito Sans"] }, fontSize: { "headline-md": ["22px", { lineHeight: "28px", fontWeight: "700" }], "label-sm": ["12px", { lineHeight: "16px", letterSpacing: "0.02em", fontWeight: "700" }], "label-lg": ["16px", { lineHeight: "20px", fontWeight: "700" }], "headline-lg": ["28px", { lineHeight: "36px", fontWeight: "700" }], "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }], "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "700" }], "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }], "label-md": ["14px", { lineHeight: "18px", fontWeight: "600" }], "body-sm": ["12px", { lineHeight: "16px", fontWeight: "400" }], "headline-sm": ["18px", { lineHeight: "24px", fontWeight: "600" }], "headline-xl-mobile": ["26px", { lineHeight: "34px", fontWeight: "800" }], "headline-xl": ["32px", { lineHeight: "40px", fontWeight: "800" }] } } } };</script><style>@layer base{body{overscroll-behavior-y:none;}.pb-safe{padding-bottom:env(safe-area-inset-bottom,0px);}.pt-safe{padding-top:env(safe-area-inset-top,0px);}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style>
<?php $pageHead = ob_get_clean();
include __DIR__ . '/includes/header.php'; ?>
<header class="fixed top-0 inset-x-0 z-50 bg-surface/80 backdrop-blur-xl pt-safe shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-16 px-gutter flex items-center justify-between"><button aria-label="Fechar confirmação" class="w-11 h-11 -ml-2 rounded-full flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors active:scale-95" onclick="window.location.href='#'" type="button"><span class="material-symbols-outlined text-[24px]">close</span></button><h1 class="font-headline-sm text-headline-sm text-on-surface tracking-tight text-center flex-1 mx-space-sm">Comprovante Enviado</h1><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></header><main class="flex-1 flex flex-col relative w-full pt-16 pb-safe bg-surface"><div class="flex flex-col w-full pb-safe">
<!-- Status Hero / Feedback de Sucesso com Delight -->
<div class="px-gutter pt-space-md pb-space-lg flex flex-col items-center text-center">
<!-- Ícone de Sucesso Iluminado -->
<div class="relative flex items-center justify-center mb-space-md">
<div class="w-20 h-20 rounded-full bg-primary-fixed/40 flex items-center justify-center shadow-lg animate-pulse"></div>
<div class="absolute w-16 h-16 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-md">
<span class="material-symbols-outlined text-[36px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<!-- Mini partição decorativa de celebração -->
<span class="absolute -top-1 -right-1 text-secondary-container material-symbols-outlined text-[20px] animate-bounce">arrow_back_ios_new</span>
</div>
<!-- Badge de Status em Tempo Real -->
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-on-surface mb-space-sm shadow-sm">
<span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
<span class="w-2 h-2 -ml-3.5 rounded-full bg-primary"></span>
<span class="font-label-sm text-label-sm text-primary tracking-wide">Notificação Entregue • 10:47</span>
</div>
<h2 class="font-headline-lg-mobile text-headline-lg-mobile text-on-surface tracking-tight mb-space-xs">
      Dose Registrada e Enviada!
    </h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xs">
      Camila e Carlos já receberam o comprovante e a atualização da Sofia Helena no WhatsApp e no app.
    </p>
</div>
<div class="px-gutter flex flex-col gap-space-lg">
<!-- Card de Entrega e Transparência aos Pais -->
<section class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-md text-label-md text-on-surface flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[20px]" style="font-variation-settings: 'FILL' 1;">forward_to_inbox</span>
          Destinatários Notificados
        </span>
<span class="font-label-sm text-label-sm text-primary font-bold">2 de 2 entregues</span>
</div>
<div class="flex flex-col gap-space-sm">
<!-- Camila (Mãe) -->
<div class="flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-9 h-9 rounded-full bg-surface-container-high flex items-center justify-center text-primary font-bold text-sm shrink-0">
              CH
            </div>
<div class="min-w-0">
<p class="font-label-md text-label-md text-on-surface truncate">Camila Helena (Mãe)</p>
<p class="font-body-sm text-body-sm text-primary-container truncate flex items-center gap-1">
<span class="material-symbols-outlined text-[15px] text-primary-container">done_all</span>
                Visualizado no WhatsApp há 1 min
              </p>
</div>
</div>
<span class="material-symbols-outlined text-primary text-[20px] shrink-0">chat</span>
</div>
<!-- Carlos (Pai) -->
<div class="flex items-center justify-between p-2.5 rounded-lg bg-surface-container-low">
<div class="flex items-center gap-2.5 min-w-0">
<div class="w-9 h-9 rounded-full bg-surface-container-high flex items-center justify-center text-secondary font-bold text-sm shrink-0">
              CE
            </div>
<div class="min-w-0">
<p class="font-label-md text-label-md text-on-surface truncate">Carlos Eduardo (Pai)</p>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate flex items-center gap-1">
<span class="material-symbols-outlined text-[15px] text-outline">done</span>
                Enviado por WhatsApp e Notificação Push
              </p>
</div>
</div>
<span class="material-symbols-outlined text-outline text-[20px] shrink-0">notifications_active</span>
</div>
</div>
<!-- Mensagem Resumida -->
<div class="mt-space-sm p-3 rounded-lg bg-surface-container text-on-surface flex gap-2.5 items-start">
<span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">chat_bubble</span>
<div class="min-w-0 text-on-surface">
<p class="font-label-sm text-label-sm text-on-surface-variant mb-0.5">Mensagem direta enviada:</p>
<p class="font-body-sm text-body-sm text-on-surface italic">
            “Olá Camila e Carlos! A Sofia acabou de tomar a vacina da Gripe (Tetravalente) na UBS Vila Mariana. Tudo correu com tranquilidade! Veja o comprovante anexo.”
          </p>
</div>
</div>
</section>
<!-- Cartão Estilizado do Comprovante Digital Gerado (Ticket Oficial) -->
<section class="relative bg-surface-container-lowest rounded-xl overflow-hidden shadow-md">
<!-- Cabeçalho do Certificado -->
<div class="bg-primary px-space-md py-space-sm flex items-center justify-between text-on-primary">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[22px]">verified</span>
<div>
<p class="font-label-md text-label-md leading-none">Comprovante Oficial de Imunização</p>
<p class="font-body-sm text-body-sm text-primary-fixed opacity-90">PNI / Cuidar+ Registro Válido</p>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-white/20 font-label-sm text-label-sm tracking-wide">OFICIAL</span>
</div>
<!-- Corpo do Ticket -->
<div class="p-space-md flex flex-col gap-space-md">
<!-- Foto Caderneta & Validação OCR -->
<div class="flex items-center gap-3 p-2.5 rounded-lg bg-surface-container-low">
<div class="relative w-16 h-16 rounded-md overflow-hidden bg-surface-container shrink-0 shadow-sm">
<img class="w-full h-full object-cover" data-alt="Close-up photograph of a Brazilian child vaccination card with blue clinic stamps, official nurse signature, and handwritten lot code, clean macro medical lighting in warm domestic ambiance" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAENf8l_H-k4TiSjtddMvjy9hoXLHKYPOx3tnvDXXfCaguVQITnUd50gzRVTxwj7vjwInuyrDMYsb9BJIE3uwD4ucX0fzg38njwJ26nzHsCvhSr_EZX6mtms-yZmO8OZqqIPuJwhzXo9yT5C2gpnzzmETsUcmpS8AXtqFf-2V-xzEbQ4jDSwr4TdBvBUB3LD1GZeyNf0k95qgXAWelkBzsAJ5fJREGCXQGlbqC3E7E"/>
<div class="absolute inset-0 bg-primary/10"></div>
</div>
<div class="min-w-0 flex-1">
<div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-fixed/40 text-on-primary-container font-label-sm text-label-sm mb-1">
<span class="material-symbols-outlined text-[14px]">document_scanner</span>
              Foto Validada por OCR
            </div>
<p class="font-label-md text-label-md text-on-surface truncate">Sofia Helena • 4 anos</p>
<p class="font-body-sm text-body-sm text-on-surface-variant truncate">Campanha Nacional de Vacinação 2024</p>
</div>
</div>
<!-- Dados Sintetizados -->
<div class="grid grid-cols-2 gap-x-space-md gap-y-space-sm text-left">
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant">Vacina Aplicada</p>
<p class="font-label-md text-label-md text-on-surface">Gripe (Influenza Tetravalente)</p>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant">Data &amp; Horário</p>
<p class="font-label-md text-label-md text-on-surface">24/10/2024 às 10:45</p>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant">Lote &amp; Validade</p>
<p class="font-body-md text-body-md text-on-surface">#AB8829 <span class="text-on-surface-variant font-body-sm">(Val: 12/2025)</span></p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sanofi / Butantan</p>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant">Local de Aplicação</p>
<p class="font-body-md text-body-md text-on-surface">UBS Vila Mariana</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Sala de Vacinas 02</p>
</div>
<div class="col-span-2">
<p class="font-label-sm text-label-sm text-on-surface-variant">Profissional Responsável</p>
<p class="font-body-md text-body-md text-on-surface">Enf. Rosana Mendes • <span class="font-body-sm text-on-surface-variant">Coren-SP 452.190</span></p>
</div>
<div class="col-span-2 p-2.5 rounded-lg bg-secondary-fixed/20">
<p class="font-label-sm text-label-sm text-secondary font-bold flex items-center gap-1 mb-0.5">
<span class="material-symbols-outlined text-[16px]">child_care</span>
              Reação imediata relatada pela babá:
            </p>
<p class="font-body-md text-body-md text-on-surface">
              Tranquila • Curativo protetor aplicado no braço esquerdo
            </p>
</div>
</div>
<!-- Linha de Separação de Ticket com Picotes Falsos -->
<div class="relative my-space-xs flex items-center justify-between">
<div class="w-full h-px bg-surface-container-high"></div>
<span class="absolute left-1/2 -translate-x-1/2 bg-surface-container-lowest px-2 font-label-sm text-label-sm text-outline">AUTENTICAÇÃO DIGITAL</span>
</div>
<!-- Autenticidade & QR Code -->
<div class="flex items-center justify-between gap-space-sm pt-space-xs">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Código Verificador:</span>
<span class="font-label-md text-label-md tracking-wider text-primary select-all">AUT-2024-VCN-8829-SF</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">Assinado digitalmente por Cuidar+</span>
</div>
<div class="w-14 h-14 bg-surface-container rounded-lg p-1 flex items-center justify-center shrink-0 shadow-inner">
<!-- Inline SVG mini QR code representativo -->
<svg class="w-full h-full text-on-surface" fill="currentColor" viewbox="0 0 24 24">
<path d="M2 2h8v8H2V2zm2 2v4h4V4H4zm10-2h8v8h-8V2zm2 2v4h4V4h-4zM2 14h8v8H2v-8zm2 2v4h4v-4H4zm12-2h2v2h-2v-2zm-2 2h2v2h-2v-2zm4 0h2v2h-2v-2zm-2 2h2v4h-2v-4zm-2 2h2v2h-2v-2zm4 0h2v2h-2v-2z"></path>
</svg>
</div>
</div>
<!-- Ações do Cartão -->
<div class="grid grid-cols-2 gap-space-sm pt-space-xs">
<button class="h-11 rounded-xl bg-surface-container hover:bg-surface-container-high active:scale-95 text-on-surface font-label-md text-label-md flex items-center justify-center gap-1.5 transition-all" type="button">
<span class="material-symbols-outlined text-[18px] text-primary">picture_as_pdf</span>
            Compartilhar PDF
          </button>
<button class="h-11 rounded-xl bg-surface-container hover:bg-surface-container-high active:scale-95 text-on-surface font-label-md text-label-md flex items-center justify-center gap-1.5 transition-all" type="button">
<span class="material-symbols-outlined text-[18px] text-primary">download</span>
            Baixar Imagem
          </button>
</div>
</div>
</section>
<!-- Próximos Passos & Cuidados Ativos da Babá -->
<section class="bg-surface-container-low rounded-xl p-space-md shadow-sm">
<div class="flex items-center gap-2 mb-space-sm">
<span class="material-symbols-outlined text-secondary text-[22px]">assignment_turned_in</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface">Lembretes para o seu turno hoje:</h3>
</div>
<div class="flex flex-col gap-2.5">
<div class="flex items-start gap-3 p-2.5 bg-surface-container-lowest rounded-lg">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">device_thermostat</span>
<div class="min-w-0">
<p class="font-label-md text-label-md text-on-surface">Aferição de temperatura às 14:00</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Alerta automático programado no Cuidar+ para você.</p>
</div>
</div>
<div class="flex items-start gap-3 p-2.5 bg-surface-container-lowest rounded-lg">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">water_drop</span>
<div class="min-w-0">
<p class="font-label-md text-label-md text-on-surface">Oferecer água fresca e lanche leve às 11:30</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Hidratação e repouso recomendados pós-vacina.</p>
</div>
</div>
<div class="flex items-start gap-3 p-2.5 bg-surface-container-lowest rounded-lg">
<span class="material-symbols-outlined text-tertiary text-[20px] shrink-0 mt-0.5">medical_services</span>
<div class="min-w-0">
<p class="font-label-md text-label-md text-on-surface">Conduta em caso de dor ou febre</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Receita autorizada pelo Dr. Marcelo disponível na aba Saúde.</p>
</div>
</div>
</div>
</section>
<!-- Botões de Ação Final no Rodapé (Touch-Friendly) -->
<div class="flex flex-col gap-space-sm pt-space-xs pb-space-lg">
<button class="w-full h-12 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-2 shadow-md active:scale-[0.98] transition-all" onclick="window.location.href='#'" type="button">
<span class="material-symbols-outlined text-[20px]">calendar_today</span>
        Ir para a Rotina Diária
      </button>
<div class="flex items-center justify-center gap-4 pt-1">
<button class="font-label-md text-label-md text-primary hover:text-on-surface-variant transition-colors flex items-center gap-1 py-2 px-1" onclick="window.location.href='#'" type="button">
<span class="material-symbols-outlined text-[18px]">badge</span>
          Ver Carteirinha da Sofia
        </button>
<span class="text-outline-variant font-bold">•</span>
<button class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors flex items-center gap-1 py-2 px-1" onclick="window.location.href='#'" type="button">
<span class="material-symbols-outlined text-[18px]">history</span>
          Histórico de Envios
        </button>
</div>
</div>
</div>
</div></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
